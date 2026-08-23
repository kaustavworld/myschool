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
		$this->load->model('Attendance_model');
		$this->load->model('Timetable_model');
		$this->load->model('Notice_model');

		$this->student = $this->Student_model->get_by_user_id($this->current_user['id']);
		if (!$this->student) {
			$students = $this->Student_model->get_students();
			if (!empty($students)) {
				$this->student = $this->Student_model->get_by_id($students[0]->id);
			}
		}
	}

	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Student Portal Dashboard';
		$data['active_menu'] = 'student_dashboard';
		$data['student'] = $this->student;

		$student_id = $this->student ? $this->student->id : 1;
		$class_id   = $this->student ? $this->student->class_id : 1;

		$data['subjects'] = $class_id ? $this->Academic_model->get_subjects($this->student->school_id) : [];
		$data['attendance_report'] = $this->Attendance_model->get_student_monthly_report($student_id);
		$data['notices'] = $this->Notice_model->get_active_notices_for_role('student', $class_id, 4);

		$this->render('student/dashboard', $data);
	}

	public function profile()
	{
		$data['title'] = 'My Student Profile';
		$data['active_menu'] = 'student_profile';
		$data['student'] = $this->student;

		$this->render('student/profile', $data);
	}

	public function my_subjects()
	{
		$data['title'] = 'My Subjects & Curriculum';
		$data['active_menu'] = 'student_subjects';
		$data['student'] = $this->student;

		$class_id = $this->student ? $this->student->class_id : NULL;
		$data['subjects'] = $class_id ? $this->Academic_model->get_subjects($this->student->school_id) : [];

		$this->render('student/my_subjects', $data);
	}

	/**
	 * Student Attendance History
	 */
	public function attendance()
	{
		$data['title'] = 'My Attendance Register';
		$data['active_menu'] = 'student_attendance';
		$data['student'] = $this->student;

		$student_id = $this->student ? $this->student->id : 1;
		$data['monthly_report'] = $this->Attendance_model->get_student_monthly_report($student_id);
		$data['records'] = $this->Attendance_model->get_student_attendance_records($student_id, 30);

		$this->render('student/attendance', $data);
	}

	/**
	 * Student Class Routine / Timetable
	 */
	public function timetable()
	{
		$data['title'] = 'My Class Timetable';
		$data['active_menu'] = 'student_timetable';
		$data['student'] = $this->student;

		$class_id   = $this->student ? $this->student->class_id : 1;
		$section_id = $this->student ? $this->student->section_id : 1;

		$data['timetable'] = $this->Timetable_model->get_class_timetable($class_id, $section_id);

		$this->render('student/timetable', $data);
	}

	/**
	 * Student Notice Board
	 */
	public function notices()
	{
		$data['title'] = 'School Announcements & Notices';
		$data['active_menu'] = 'student_notices';
		$data['student'] = $this->student;

		$class_id = $this->student ? $this->student->class_id : 1;
		$data['notices'] = $this->Notice_model->get_active_notices_for_role('student', $class_id, 20);

		$this->render('student/notices', $data);
	}
}
