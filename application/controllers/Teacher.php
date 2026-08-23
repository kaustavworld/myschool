<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher extends MY_Controller {

	protected $teacher = null;

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['teacher', 'super_admin', 'school_admin']);

		$this->load->model('Teacher_model');
		$this->load->model('Student_model');
		$this->load->model('Academic_model');

		// Get current teacher record
		$this->teacher = $this->Teacher_model->get_by_user_id($this->current_user['id']);
		// Fallback for super admin demo preview
		if (!$this->teacher) {
			$teachers = $this->Teacher_model->get_teachers();
			if (!empty($teachers)) {
				$this->teacher = $teachers[0];
			}
		}
	}

	/**
	 * Teacher Home Dashboard
	 */
	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Teacher Workspace Dashboard';
		$data['active_menu'] = 'teacher_dashboard';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;

		$data['allocations'] = $this->Teacher_model->get_allocations(['teacher_id' => $teacher_id]);
		$data['classes']     = $this->Teacher_model->get_teacher_classes($teacher_id);
		$data['students']    = $this->Teacher_model->get_teacher_students($teacher_id);

		$data['total_classes']  = count($data['classes']);
		$data['total_subjects'] = count($data['allocations']);
		$data['total_students'] = count($data['students']);

		$this->render('teacher/dashboard', $data);
	}

	/**
	 * Teacher's Allocated Classes & Sections
	 */
	public function my_classes()
	{
		$data['title'] = 'My Assigned Classes & Sections';
		$data['active_menu'] = 'teacher_classes';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['classes'] = $this->Teacher_model->get_teacher_classes($teacher_id);
		$data['allocations'] = $this->Teacher_model->get_allocations(['teacher_id' => $teacher_id]);

		$this->render('teacher/my_classes', $data);
	}

	/**
	 * Students Enrolled in Teacher's Classes
	 */
	public function my_students()
	{
		$data['title'] = 'My Students';
		$data['active_menu'] = 'teacher_students';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['students'] = $this->Teacher_model->get_teacher_students($teacher_id);

		$this->render('teacher/my_students', $data);
	}
}
