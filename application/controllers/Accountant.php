<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Accountant extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['accountant', 'super_admin', 'school_admin']);

		$this->load->model('Student_model');
		$this->load->model('School_model');
	}

	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Accountant & Finance Portal';
		$data['active_menu'] = 'accountant_dashboard';
		$data['total_students'] = $this->Student_model->count_all();

		$this->render('accountant/dashboard', $data);
	}
}
