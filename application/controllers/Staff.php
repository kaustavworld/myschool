<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Staff_model');
	}

	/**
	 * Non-Teaching Staff Directory
	 */
	public function index()
	{
		$data['title'] = 'Non-Teaching Staff & HR Directory';
		$data['active_menu'] = 'staff_directory';

		$dept_id = $this->input->get('department_id', TRUE);
		$search  = $this->input->get('search', TRUE);

		$filters = [
			'department_id' => $dept_id,
			'search'        => $search
		];

		$data['filters']      = $filters;
		$data['staff']        = $this->Staff_model->get_staff($filters);
		$data['departments']  = $this->Staff_model->get_departments();
		$data['designations'] = $this->Staff_model->get_designations();
		$data['stats']        = $this->Staff_model->get_staff_stats();

		$this->render('admin/staff/index', $data);
	}

	public function store()
	{
		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
		$this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
		$this->form_validation->set_rules('phone', 'Phone', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please fill all required staff profile fields.');
			redirect('staff');
		}

		$data = [
			'school_id'      => 1,
			'department_id'  => $this->input->post('department_id', TRUE) ?: NULL,
			'designation_id' => $this->input->post('designation_id', TRUE) ?: NULL,
			'first_name'     => $this->input->post('first_name', TRUE),
			'last_name'      => $this->input->post('last_name', TRUE),
			'email'          => $this->input->post('email', TRUE),
			'phone'          => $this->input->post('phone', TRUE),
			'gender'         => $this->input->post('gender', TRUE) ?: 'male',
			'joining_date'   => $this->input->post('joining_date', TRUE) ?: date('Y-m-d'),
			'salary'         => $this->input->post('salary', TRUE) ?: 25000.00,
			'status'         => $this->input->post('status', TRUE) ?: 'active'
		];

		$this->Staff_model->insert_staff($data);
		$this->session->set_flashdata('success', 'Staff member enrolled successfully!');
		redirect('staff');
	}

	/**
	 * Departments & Designations Setup
	 */
	public function departments()
	{
		$data['title'] = 'Departments & Staff Designations';
		$data['active_menu'] = 'staff_departments';

		$data['departments']  = $this->Staff_model->get_departments();
		$data['designations'] = $this->Staff_model->get_designations();

		$this->render('admin/staff/departments', $data);
	}

	public function store_department()
	{
		$name = $this->input->post('name', TRUE);
		if ($name) {
			$this->db->insert('departments', ['school_id' => 1, 'name' => $name]);
			$this->session->set_flashdata('success', 'Department created!');
		}
		redirect('staff/departments');
	}

	public function store_designation()
	{
		$dept_id = $this->input->post('department_id', TRUE);
		$name    = $this->input->post('name', TRUE);
		if ($name) {
			$this->db->insert('designations', ['department_id' => $dept_id ?: NULL, 'name' => $name]);
			$this->session->set_flashdata('success', 'Designation added!');
		}
		redirect('staff/departments');
	}

	public function delete($id)
	{
		$this->Staff_model->delete_staff($id);
		$this->session->set_flashdata('success', 'Staff member profile removed.');
		redirect('staff');
	}
}
