<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('School_model');
		$this->load->model('Academic_model');
		$this->load->model('User_model');
		$this->load->model('Setting_model');
	}

	public function index()
	{
		$data['title'] = 'Super Admin Dashboard';
		$data['active_menu'] = 'dashboard';

		// Statistics
		$data['total_schools']  = $this->School_model->count_all();
		$data['total_students'] = $this->User_model->count_by_role('student');
		$data['total_teachers'] = $this->User_model->count_by_role('teacher');
		$data['total_parents']  = $this->User_model->count_by_role('parent');
		$data['total_classes']  = $this->Academic_model->count_classes();
		$data['total_subjects'] = $this->Academic_model->count_subjects();
		$data['current_year']   = $this->Academic_model->get_current_year();

		// Recent items
		$data['recent_schools'] = $this->School_model->get_all(5);
		$data['recent_users']   = $this->User_model->get_users(['limit' => 5]);

		$this->render('superadmin/dashboard', $data);
	}
}
