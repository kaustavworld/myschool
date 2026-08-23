<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parent_portal extends MY_Controller {

	protected $parent = null;
	protected $children = [];

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['parent', 'super_admin', 'school_admin']);

		$this->load->model('Parent_model');
		$this->load->model('Student_model');
		$this->load->model('Attendance_model');
		$this->load->model('Timetable_model');
		$this->load->model('Notice_model');
		$this->load->model('Lms_model');
		$this->load->model('Exam_model');

		$this->parent = $this->Parent_model->get_by_user_id($this->current_user['id']);
		if (!$this->parent) {
			$parents = $this->Parent_model->get_parents();
			if (!empty($parents)) {
				$this->parent = $parents[0];
			}
		}

		if ($this->parent) {
			$this->children = $this->Parent_model->get_children($this->parent->id);
		}
	}

	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Parent Monitoring Dashboard';
		$data['active_menu'] = 'parent_dashboard';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;

		$selected_child_id = $this->input->get('child_id', TRUE);
		$selected_child = null;

		if ($selected_child_id) {
			$selected_child = $this->Student_model->get_by_id($selected_child_id);
		} elseif (!empty($this->children)) {
			$selected_child = $this->children[0];
		} else {
			$students = $this->Student_model->get_students();
			if (!empty($students)) {
				$selected_child = $students[0];
			}
		}

		$data['selected_child'] = $selected_child;

		$child_id = $selected_child ? $selected_child->id : 1;
		$data['attendance_report'] = $this->Attendance_model->get_student_monthly_report($child_id);
		$data['notices'] = $this->Notice_model->get_active_notices_for_role('parent', null, 4);

		$this->render('parent/dashboard', $data);
	}

	public function child($child_id)
	{
		$data['title'] = 'Child Profile & Overview';
		$data['active_menu'] = 'parent_child';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;
		$data['student'] = $this->Student_model->get_by_id($child_id);

		$this->render('parent/child_profile', $data);
	}

	public function attendance($child_id = NULL)
	{
		$data['title'] = 'Child Attendance Record';
		$data['active_menu'] = 'parent_attendance';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;

		if (!$child_id && !empty($this->children)) {
			$child_id = $this->children[0]->id;
		} elseif (!$child_id) {
			$child_id = 1;
		}

		$data['student'] = $this->Student_model->get_by_id($child_id);
		$data['monthly_report'] = $this->Attendance_model->get_student_monthly_report($child_id);
		$data['records'] = $this->Attendance_model->get_student_attendance_records($child_id, 30);

		$this->render('parent/attendance', $data);
	}

	public function timetable($child_id = NULL)
	{
		$data['title'] = 'Child Class Timetable Routine';
		$data['active_menu'] = 'parent_timetable';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;

		if (!$child_id && !empty($this->children)) {
			$child_id = $this->children[0]->id;
		} elseif (!$child_id) {
			$child_id = 1;
		}

		$data['student'] = $this->Student_model->get_by_id($child_id);
		$class_id   = $data['student'] ? $data['student']->class_id : 1;
		$section_id = $data['student'] ? $data['student']->section_id : 1;

		$data['timetable'] = $this->Timetable_model->get_class_timetable($class_id, $section_id);

		$this->render('parent/timetable', $data);
	}

	public function notices()
	{
		$data['title'] = 'School Announcements for Parents';
		$data['active_menu'] = 'parent_notices';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;
		$data['notices'] = $this->Notice_model->get_active_notices_for_role('parent', null, 20);

		$this->render('parent/notices', $data);
	}

	// ==================== PHASE 3 PARENT FEATURES ====================

	/**
	 * Child Assignments & Homework
	 */
	public function assignments($child_id = NULL)
	{
		$data['title'] = 'Child Homework & Assignments';
		$data['active_menu'] = 'parent_assignments';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;

		if (!$child_id && !empty($this->children)) {
			$child_id = $this->children[0]->id;
		} elseif (!$child_id) {
			$child_id = 1;
		}

		$data['student'] = $this->Student_model->get_by_id($child_id);
		$class_id = $data['student'] ? $data['student']->class_id : 1;

		$assignments = $this->Lms_model->get_assignments(['class_id' => $class_id]);
		foreach ($assignments as $a) {
			$a->submission = $this->Lms_model->get_student_submission($a->id, $child_id);
		}

		$data['assignments'] = $assignments;

		$this->render('parent/assignments', $data);
	}

	/**
	 * Child Examination Results & Report Card
	 */
	public function results($child_id = NULL)
	{
		$data['title'] = 'Child Examination Report Card';
		$data['active_menu'] = 'parent_results';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;

		if (!$child_id && !empty($this->children)) {
			$child_id = $this->children[0]->id;
		} elseif (!$child_id) {
			$child_id = 1;
		}

		$data['student'] = $this->Student_model->get_by_id($child_id);
		$exam_id = $this->input->get('exam_id', TRUE) ?: 1;

		$data['exams'] = $this->Exam_model->get_exams(['status' => 'published']);
		$data['report'] = $this->Exam_model->get_student_report_card($exam_id, $child_id);
		$data['attendance'] = $this->Attendance_model->get_student_monthly_report($child_id);

		$this->render('parent/results', $data);
	}

	// ==================== PHASE 4 FEES & LEAVES ====================

	public function fees($child_id = NULL)
	{
		$this->load->model('Fee_model');
		$data['title'] = 'Child Fee Invoices & Payment Receipts';
		$data['active_menu'] = 'parent_fees';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;

		if (!$child_id && !empty($this->children)) {
			$child_id = $this->children[0]->id;
		} elseif (!$child_id) {
			$child_id = 1;
		}

		$data['student']  = $this->Student_model->get_by_id($child_id);
		$data['invoices'] = $this->Fee_model->get_student_invoices($child_id);
		$data['payments'] = $this->Fee_model->get_payments();

		$this->render('parent/fees', $data);
	}

	public function leaves($child_id = NULL)
	{
		$this->load->model('Leave_model');
		$data['title'] = 'Child Leave Applications';
		$data['active_menu'] = 'parent_leaves';
		$data['parent'] = $this->parent;
		$data['children'] = $this->children;

		if (!$child_id && !empty($this->children)) {
			$child_id = $this->children[0]->id;
		} elseif (!$child_id) {
			$child_id = 1;
		}

		$data['student']     = $this->Student_model->get_by_id($child_id);
		$data['requests']    = $this->Leave_model->get_leave_requests(['student_id' => $child_id]);
		$data['leave_types'] = $this->Leave_model->get_leave_types();

		$this->render('parent/leaves', $data);
	}

	public function apply_leave($child_id = NULL)
	{
		$this->load->model('Leave_model');
		if (!$child_id && !empty($this->children)) {
			$child_id = $this->children[0]->id;
		} elseif (!$child_id) {
			$child_id = 1;
		}

		$start = strtotime($this->input->post('start_date', TRUE));
		$end   = strtotime($this->input->post('end_date', TRUE));
		$days  = max(1, round(($end - $start) / (60 * 60 * 24)) + 1);

		$data = [
			'school_id'     => 1,
			'user_type'     => 'student',
			'student_id'    => $child_id,
			'leave_type_id' => $this->input->post('leave_type_id', TRUE),
			'start_date'    => $this->input->post('start_date', TRUE),
			'end_date'      => $this->input->post('end_date', TRUE),
			'total_days'    => $days,
			'reason'        => $this->input->post('reason', TRUE),
			'status'        => 'pending'
		];

		$this->Leave_model->apply_leave($data);
		$this->session->set_flashdata('success', 'Leave application submitted on behalf of your child!');
		redirect('parent/leaves/' . $child_id);
	}
}
