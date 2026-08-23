<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student extends MY_Controller {

	protected $student = null;

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['student', 'super_admin', 'school_admin']);

		$this->load->model('Student_model');
		$this->load->model('Academic_model');
		$this->load->model('Teacher_model');

		// Get current student record
		$this->student = $this->Student_model->get_by_user_id($this->current_user['id']);
		// Fallback for super admin demo preview
		if (!$this->student) {
			$students = $this->Student_model->get_students();
			if (!empty($students)) {
				$this->student = $this->Student_model->get_by_id($students[0]->id);
			}
		}
	}

	/**
	 * Student Home Dashboard
	 */
	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Student Portal Dashboard';
		$data['active_menu'] = 'student_dashboard';
		$data['student'] = $this->student;

		$class_id = $this->student ? $this->student->class_id : NULL;
		$data['subjects'] = $class_id ? $this->Academic_model->get_subjects($this->student->school_id) : [];

		$this->render('student/dashboard', $data);
	}

	/**
	 * Student Profile
	 */
	public function profile()
	{
		$data['title'] = 'My Student Profile';
		$data['active_menu'] = 'student_profile';
		$data['student'] = $this->student;

		$this->render('student/profile', $data);
	}

	/**
	 * My Subjects & Teachers
	 */
	public function my_subjects()
	{
		$data['title'] = 'My Subjects & Curriculum';
		$data['active_menu'] = 'student_subjects';
		$data['student'] = $this->student;

		$class_id = $this->student ? $this->student->class_id : NULL;
		$data['subjects'] = $class_id ? $this->Academic_model->get_subjects($this->student->school_id) : [];

		$this->render('student/my_subjects', $data);
	}
}
