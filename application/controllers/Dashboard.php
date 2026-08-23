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
		$this->load->model('Student_model');
		$this->load->model('Teacher_model');
		$this->load->model('Attendance_model');
		$this->load->model('Notice_model');
	}

	public function index()
	{
		$data['title'] = 'School Operations Dashboard';
		$data['active_menu'] = 'dashboard';

		// Real counts from models
		$data['total_schools']  = $this->School_model->count_all();
		$data['total_students'] = $this->Student_model->count_all();
		$data['total_teachers'] = $this->Teacher_model->count_all();
		$data['total_parents']  = $this->User_model->count_by_role('parent');
		$data['total_classes']  = $this->Academic_model->count_classes();
		$data['total_subjects'] = $this->Academic_model->count_subjects();
		$data['current_year']   = $this->Academic_model->get_current_year();

		// Real-time daily attendance & notices
		$data['today_attendance']    = $this->Attendance_model->get_today_summary();
		$data['recent_notices']      = $this->Notice_model->get_notices();

		// Recent students and applications
		$data['recent_students']     = $this->Student_model->get_students(['limit' => 5]);
		$data['recent_applications'] = $this->Student_model->get_applications(['limit' => 5]);
		$data['recent_schools']      = $this->School_model->get_all(5);
		$data['recent_users']        = $this->User_model->get_users(['limit' => 5]);

		$this->render('superadmin/dashboard', $data);
	}
}
