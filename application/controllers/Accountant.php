<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accountant extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['accountant', 'super_admin', 'school_admin']);

		$this->load->model('Fee_model');
		$this->load->model('Student_model');
		$this->load->model('Academic_model');
	}

	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Financial Operations & Fee Collection Desk';
		$data['active_menu'] = 'accountant_dashboard';

		$data['total_students'] = $this->Student_model->count_all();
		$data['summary']        = $this->Fee_model->get_financial_summary();
		$data['invoices']       = $this->Fee_model->get_invoices(['limit' => 10]);
		$data['recent_payments']= $this->Fee_model->get_payments();
		$data['overdue_list']   = $this->Fee_model->get_invoices(['status' => 'overdue']);
		$data['classes']        = $this->Academic_model->get_classes();
		$data['fee_types']      = $this->Fee_model->get_fee_types();
		$data['students']       = $this->Student_model->get_students(['status' => 'active']);

		$this->render('accountant/dashboard', $data);
	}
}
