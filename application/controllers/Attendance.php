<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attendance extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'teacher']);

		$this->load->model('Attendance_model');
		$this->load->model('Academic_model');
		$this->load->model('Student_model');
	}

	/**
	 * Daily Attendance Roll-Call Register
	 */
	public function index()
	{
		$data['title'] = 'Daily Attendance Register';
		$data['active_menu'] = 'attendance';

		$class_id   = $this->input->get('class_id', TRUE) ?: 1;
		$section_id = $this->input->get('section_id', TRUE);
		$date       = $this->input->get('date', TRUE) ?: date('Y-m-d');

		$data['class_id']   = $class_id;
		$data['section_id'] = $section_id;
		$data['date']       = $date;

		$data['classes']  = $this->Academic_model->get_classes();
		$data['sections'] = $class_id ? $this->Academic_model->get_sections($class_id) : [];
		
		// Load student attendance roll-call sheet
		$data['students'] = $this->Attendance_model->get_class_attendance_sheet($class_id, $section_id, $date);
		$data['today_summary'] = $this->Attendance_model->get_today_summary($date);

		$this->render('admin/attendance/index', $data);
	}

	/**
	 * Save Daily Attendance Batch
	 */
	public function save()
	{
		$class_id   = $this->input->post('class_id', TRUE);
		$section_id = $this->input->post('section_id', TRUE) ?: NULL;
		$date       = $this->input->post('date', TRUE) ?: date('Y-m-d');
		$attendance_data = $this->input->post('attendance', TRUE);

		if (empty($attendance_data)) {
			$this->session->set_flashdata('error', 'No student records were submitted.');
			redirect('attendance?class_id=' . $class_id . '&section_id=' . $section_id . '&date=' . $date);
		}

		$user_id = isset($this->current_user['id']) ? $this->current_user['id'] : 1;
		$this->Attendance_model->save_batch_attendance($class_id, $section_id, $date, $attendance_data, $user_id);

		$this->session->set_flashdata('success', 'Attendance for ' . date('d M Y', strtotime($date)) . ' saved successfully!');
		redirect('attendance?class_id=' . $class_id . '&section_id=' . $section_id . '&date=' . $date);
	}

	/**
	 * Monthly Class Attendance Matrix Report
	 */
	public function report()
	{
		$data['title'] = 'Monthly Attendance Report';
		$data['active_menu'] = 'attendance_report';

		$class_id   = $this->input->get('class_id', TRUE) ?: 1;
		$section_id = $this->input->get('section_id', TRUE);
		$month      = $this->input->get('month', TRUE) ?: date('m');
		$year       = $this->input->get('year', TRUE) ?: date('Y');

		$data['class_id']   = $class_id;
		$data['section_id'] = $section_id;
		$data['month']      = $month;
		$data['year']       = $year;

		$data['classes']  = $this->Academic_model->get_classes();
		$data['sections'] = $class_id ? $this->Academic_model->get_sections($class_id) : [];

		$data['report'] = $this->Attendance_model->get_class_monthly_matrix($class_id, $section_id, $month, $year);

		$this->render('admin/attendance/report', $data);
	}

	/**
	 * Single Student Attendance History
	 */
	public function student($student_id)
	{
		$data['title'] = 'Student Attendance History';
		$data['active_menu'] = 'attendance';

		$data['student'] = $this->Student_model->get_by_id($student_id);
		if (!$data['student']) {
			$this->session->set_flashdata('error', 'Student not found.');
			redirect('students');
		}

		$data['monthly_report'] = $this->Attendance_model->get_student_monthly_report($student_id);
		$data['records'] = $this->Attendance_model->get_student_attendance_records($student_id, 30);

		$this->render('admin/attendance/student', $data);
	}
}
