<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Library extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'teacher']);

		$this->load->model('Library_model');
		$this->load->model('Student_model');
		$this->load->model('Teacher_model');
	}

	/**
	 * Books Catalog & Inventory
	 */
	public function index()
	{
		$data['title'] = 'Library Books & Catalog';
		$data['active_menu'] = 'library_books';

		$category_id = $this->input->get('category_id', TRUE);
		$search      = $this->input->get('search', TRUE);

		$filters = [
			'category_id' => $category_id,
			'search'      => $search
		];

		$data['filters']    = $filters;
		$data['books']      = $this->Library_model->get_books($filters);
		$data['categories'] = $this->Library_model->get_categories();
		$data['stats']      = $this->Library_model->get_library_stats();

		$this->render('admin/library/index', $data);
	}

	public function store_book()
	{
		$this->form_validation->set_rules('title', 'Book Title', 'trim|required');
		$this->form_validation->set_rules('author', 'Author', 'trim|required');
		$this->form_validation->set_rules('category_id', 'Category', 'trim|required');
		$this->form_validation->set_rules('quantity', 'Quantity', 'trim|required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'All required book details must be filled.');
			redirect('library');
		}

		$qty = $this->input->post('quantity', TRUE);
		$data = [
			'school_id'        => 1,
			'category_id'      => $this->input->post('category_id', TRUE),
			'title'            => $this->input->post('title', TRUE),
			'author'           => $this->input->post('author', TRUE),
			'isbn'             => $this->input->post('isbn', TRUE),
			'publisher'        => $this->input->post('publisher', TRUE),
			'edition'          => $this->input->post('edition', TRUE),
			'rack_no'          => $this->input->post('rack_no', TRUE),
			'quantity'         => $qty,
			'available_copies' => $qty,
			'price'            => $this->input->post('price', TRUE) ?: 0.00
		];

		$this->Library_model->insert_book($data);
		$this->session->set_flashdata('success', 'Book added to library inventory!');
		redirect('library');
	}

	/**
	 * Book Issue & Return Registry
	 */
	public function issues()
	{
		$data['title'] = 'Library Book Issue & Return Registry';
		$data['active_menu'] = 'library_issues';

		$status    = $this->input->get('status', TRUE);
		$user_type = $this->input->get('user_type', TRUE);

		$filters = [
			'status'    => $status,
			'user_type' => $user_type
		];

		$data['filters']    = $filters;
		$data['issues']     = $this->Library_model->get_issues($filters);
		$data['books']      = $this->Library_model->get_books();
		$data['students']   = $this->Student_model->get_students(['status' => 'active']);
		$data['teachers']   = $this->Teacher_model->get_teachers(['status' => 'active']);
		$data['stats']      = $this->Library_model->get_library_stats();

		$this->render('admin/library/issues', $data);
	}

	public function issue_book()
	{
		$this->form_validation->set_rules('book_id', 'Book', 'trim|required');
		$this->form_validation->set_rules('user_type', 'User Type', 'trim|required');
		$this->form_validation->set_rules('due_date', 'Due Date', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please select a book, member, and return due date.');
			redirect('library/issues');
		}

		$book_id   = $this->input->post('book_id', TRUE);
		$user_type = $this->input->post('user_type', TRUE);
		$user_id   = ($user_type === 'student') ? $this->input->post('student_id', TRUE) : $this->input->post('teacher_id', TRUE);
		$due_date  = $this->input->post('due_date', TRUE);
		$remarks   = $this->input->post('remarks', TRUE);
		$user_auth = isset($this->current_user['id']) ? $this->current_user['id'] : 1;

		if (!$user_id) {
			$this->session->set_flashdata('error', 'Member must be selected.');
			redirect('library/issues');
		}

		$issue_id = $this->Library_model->issue_book($book_id, $user_type, $user_id, $due_date, $user_auth, $remarks);

		if ($issue_id) {
			$this->session->set_flashdata('success', 'Book issued successfully! Return due date: ' . date('d M Y', strtotime($due_date)));
		} else {
			$this->session->set_flashdata('error', 'Unable to issue book. No available copies in stock.');
		}

		redirect('library/issues');
	}

	public function return_book()
	{
		$issue_id    = $this->input->post('issue_id', TRUE);
		$fine_amount = $this->input->post('fine_amount', TRUE) ?: 0.00;
		$remarks     = $this->input->post('remarks', TRUE);

		$res = $this->Library_model->return_book($issue_id, $fine_amount, $remarks);
		if ($res) {
			$this->session->set_flashdata('success', 'Book returned and inventory copy restocked!');
		} else {
			$this->session->set_flashdata('error', 'Return processing failed.');
		}

		redirect('library/issues');
	}

	public function delete_book($id)
	{
		$this->Library_model->delete_book($id);
		$this->session->set_flashdata('success', 'Book removed from library.');
		redirect('library');
	}
}
