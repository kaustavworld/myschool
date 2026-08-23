<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fees extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'accountant']);

		$this->load->model('Fee_model');
		$this->load->model('Academic_model');
		$this->load->model('Student_model');
	}

	/**
	 * Invoices Management Hub
	 */
	public function index()
	{
		$data['title'] = 'Fee Invoices & Collections';
		$data['active_menu'] = 'fee_invoices';

		$class_id = $this->input->get('class_id', TRUE);
		$status   = $this->input->get('status', TRUE);
		$search   = $this->input->get('search', TRUE);

		$filters = [
			'class_id' => $class_id,
			'status'   => $status,
			'search'   => $search
		];

		$data['filters']   = $filters;
		$data['invoices']  = $this->Fee_model->get_invoices($filters);
		$data['classes']   = $this->Academic_model->get_classes();
		$data['summary']   = $this->Fee_model->get_financial_summary();
		$data['fee_types'] = $this->Fee_model->get_fee_types();
		$data['students']  = $this->Student_model->get_students(['status' => 'active']);

		$this->render('admin/fees/index', $data);
	}

	/**
	 * Fee Structures Setup
	 */
	public function structures()
	{
		$data['title'] = 'Fee Structures & Configurations';
		$data['active_menu'] = 'fee_structures';

		$class_id = $this->input->get('class_id', TRUE);

		$data['class_id']   = $class_id;
		$data['structures'] = $this->Fee_model->get_fee_structures($class_id);
		$data['classes']    = $this->Academic_model->get_classes();
		$data['fee_types']  = $this->Fee_model->get_fee_types();

		$this->render('admin/fees/structures', $data);
	}

	public function store_structure()
	{
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');
		$this->form_validation->set_rules('fee_type_id', 'Fee Type', 'trim|required');
		$this->form_validation->set_rules('amount', 'Amount', 'trim|required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'All fee structure fields are required.');
			redirect('fees/structures');
		}

		$data = [
			'school_id'        => 1,
			'academic_year_id' => 1,
			'class_id'         => $this->input->post('class_id', TRUE),
			'fee_type_id'      => $this->input->post('fee_type_id', TRUE),
			'amount'           => $this->input->post('amount', TRUE),
			'frequency'        => $this->input->post('frequency', TRUE) ?: 'monthly'
		];

		$this->Fee_model->insert_fee_structure($data);
		$this->session->set_flashdata('success', 'Fee structure created successfully!');
		redirect('fees/structures');
	}

	/**
	 * Generate New Invoice
	 */
	public function generate()
	{
		$this->form_validation->set_rules('student_id', 'Student', 'trim|required');
		$this->form_validation->set_rules('title', 'Invoice Title', 'trim|required');
		$this->form_validation->set_rules('total_amount', 'Amount', 'trim|required|numeric');
		$this->form_validation->set_rules('due_date', 'Due Date', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please fill all required invoice fields.');
			redirect('fees');
		}

		$student_id = $this->input->post('student_id', TRUE);
		$student    = $this->Student_model->get_by_id($student_id);

		$data = [
			'school_id'        => 1,
			'academic_year_id' => 1,
			'student_id'       => $student_id,
			'class_id'         => $student ? $student->class_id : 1,
			'title'            => $this->input->post('title', TRUE),
			'total_amount'     => $this->input->post('total_amount', TRUE),
			'paid_amount'      => 0.00,
			'discount'         => $this->input->post('discount', TRUE) ?: 0.00,
			'fine'             => $this->input->post('fine', TRUE) ?: 0.00,
			'due_date'         => $this->input->post('due_date', TRUE),
			'status'           => 'unpaid',
			'created_by'       => isset($this->current_user['id']) ? $this->current_user['id'] : 1
		];

		$invoice_id = $this->Fee_model->generate_invoice($data);
		$this->session->set_flashdata('success', 'Invoice generated successfully!');
		redirect('fees');
	}

	/**
	 * Collect Payment
	 */
	public function collect()
	{
		$invoice_id = $this->input->post('invoice_id', TRUE);
		$amount     = $this->input->post('amount', TRUE);
		$method     = $this->input->post('payment_method', TRUE) ?: 'cash';
		$txn_id     = $this->input->post('transaction_id', TRUE);
		$notes      = $this->input->post('notes', TRUE);
		$user_id    = isset($this->current_user['id']) ? $this->current_user['id'] : 1;

		if (!$invoice_id || !$amount || !is_numeric($amount)) {
			$this->session->set_flashdata('error', 'Valid invoice and payment amount are required.');
			redirect('fees');
		}

		$res = $this->Fee_model->record_payment($invoice_id, $amount, $method, $txn_id, $notes, $user_id);
		if ($res) {
			$this->session->set_flashdata('success', 'Payment of ₹' . number_format($amount, 2) . ' recorded! Receipt ' . $res['payment_no'] . ' generated.');
			redirect('fees/receipt/' . $res['payment_id']);
		} else {
			$this->session->set_flashdata('error', 'Payment recording failed.');
			redirect('fees');
		}
	}

	/**
	 * Official Printable Payment Receipt
	 */
	public function receipt($payment_id = 1)
	{
		$data['title'] = 'Fee Payment Receipt';
		$data['active_menu'] = 'fee_invoices';

		$payment = $this->Fee_model->get_payment_by_id($payment_id);
		if (!$payment) {
			$this->session->set_flashdata('error', 'Payment receipt not found.');
			redirect('fees');
		}

		$data['payment'] = $payment;
		$this->render('admin/fees/receipt', $data);
	}

	/**
	 * Defaulters & Outstanding Dues List
	 */
	public function defaulters()
	{
		$data['title'] = 'Fee Defaulters & Outstanding Dues';
		$data['active_menu'] = 'fee_defaulters';

		$class_id = $this->input->get('class_id', TRUE);

		$filters = [
			'class_id' => $class_id,
			'status'   => 'unpaid'
		];

		$data['filters']   = $filters;
		$data['overdues']  = $this->Fee_model->get_invoices(['status' => 'overdue']);
		$data['unpaid']    = $this->Fee_model->get_invoices(['status' => 'unpaid']);
		$data['classes']   = $this->Academic_model->get_classes();
		$data['summary']   = $this->Fee_model->get_financial_summary();

		$this->render('admin/fees/defaulters', $data);
	}

	public function delete_invoice($id)
	{
		$this->Fee_model->delete_invoice($id);
		$this->session->set_flashdata('success', 'Invoice deleted.');
		redirect('fees');
	}
}
