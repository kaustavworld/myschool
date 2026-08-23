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
		$this->load->model('Attendance_model');
		$this->load->model('Timetable_model');
		$this->load->model('Notice_model');
		$this->load->model('Lms_model');
		$this->load->model('Quiz_model');
		$this->load->model('Exam_model');

		// Get current teacher record
		$this->teacher = $this->Teacher_model->get_by_user_id($this->current_user['id']);
		if (!$this->teacher) {
			$teachers = $this->Teacher_model->get_teachers();
			if (!empty($teachers)) {
				$this->teacher = $teachers[0];
			}
		}
	}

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

		// Today's attendance overview & notices
		$data['today_attendance'] = $this->Attendance_model->get_today_summary();
		$data['notices']          = $this->Notice_model->get_active_notices_for_role('teacher', null, 4);
		$data['assignments']      = $this->Lms_model->get_assignments(['teacher_id' => $teacher_id]);
		$data['quizzes']          = $this->Quiz_model->get_quizzes(['teacher_id' => $teacher_id]);

		$this->render('teacher/dashboard', $data);
	}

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

	public function my_students()
	{
		$data['title'] = 'My Students';
		$data['active_menu'] = 'teacher_students';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['students'] = $this->Teacher_model->get_teacher_students($teacher_id);

		$this->render('teacher/my_students', $data);
	}

	/**
	 * Take Daily Roll-Call Attendance
	 */
	public function attendance()
	{
		$data['title'] = 'Take Class Attendance';
		$data['active_menu'] = 'teacher_attendance';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['classes'] = $this->Teacher_model->get_teacher_classes($teacher_id);

		$class_id   = $this->input->get('class_id', TRUE);
		if (!$class_id && !empty($data['classes'])) {
			$class_id = $data['classes'][0]->class_id;
		}
		$section_id = $this->input->get('section_id', TRUE);
		if (!$section_id && !empty($data['classes'])) {
			$section_id = $data['classes'][0]->section_id;
		}
		$date = $this->input->get('date', TRUE) ?: date('Y-m-d');

		$data['class_id']   = $class_id;
		$data['section_id'] = $section_id;
		$data['date']       = $date;

		$data['students'] = $class_id ? $this->Attendance_model->get_class_attendance_sheet($class_id, $section_id, $date) : [];

		$this->render('teacher/attendance', $data);
	}

	public function save_attendance()
	{
		$class_id   = $this->input->post('class_id', TRUE);
		$section_id = $this->input->post('section_id', TRUE) ?: NULL;
		$date       = $this->input->post('date', TRUE) ?: date('Y-m-d');
		$attendance_data = $this->input->post('attendance', TRUE);

		if (empty($attendance_data)) {
			$this->session->set_flashdata('error', 'No student records were submitted.');
			redirect('teacher/attendance?class_id=' . $class_id . '&section_id=' . $section_id . '&date=' . $date);
		}

		$user_id = isset($this->current_user['id']) ? $this->current_user['id'] : 1;
		$this->Attendance_model->save_batch_attendance($class_id, $section_id, $date, $attendance_data, $user_id);

		$this->session->set_flashdata('success', 'Attendance for ' . date('d M Y', strtotime($date)) . ' submitted successfully!');
		redirect('teacher/attendance?class_id=' . $class_id . '&section_id=' . $section_id . '&date=' . $date);
	}

	/**
	 * Teacher Personal Timetable
	 */
	public function timetable()
	{
		$data['title'] = 'My Teaching Timetable Schedule';
		$data['active_menu'] = 'teacher_timetable';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['timetable'] = $this->Timetable_model->get_teacher_timetable($teacher_id);

		$this->render('teacher/timetable', $data);
	}

	/**
	 * Teacher Notice Board
	 */
	public function notices()
	{
		$data['title'] = 'Notice Board & Announcements';
		$data['active_menu'] = 'teacher_notices';
		$data['teacher'] = $this->teacher;
		$data['notices'] = $this->Notice_model->get_active_notices_for_role('teacher', null, 20);

		$this->render('teacher/notices', $data);
	}

	// ==================== PHASE 3 LMS FEATURES ====================

	public function materials()
	{
		$data['title'] = 'Upload Study Materials & Notes';
		$data['active_menu'] = 'teacher_materials';
		$data['teacher'] = $this->teacher;

		$data['materials'] = $this->Lms_model->get_materials();
		$data['classes']   = $this->Academic_model->get_classes();
		$data['subjects']  = $this->Academic_model->get_subjects();

		$this->render('admin/lms/materials', $data);
	}

	public function assignments()
	{
		$data['title'] = 'Create & Grade Assignments';
		$data['active_menu'] = 'teacher_assignments';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['assignments'] = $this->Lms_model->get_assignments(['teacher_id' => $teacher_id]);
		$data['classes']     = $this->Academic_model->get_classes();
		$data['subjects']    = $this->Academic_model->get_subjects();
		$data['teachers']    = [$this->teacher];

		$this->render('admin/lms/assignments', $data);
	}

	public function quizzes()
	{
		$data['title'] = 'Create Quizzes & Tests';
		$data['active_menu'] = 'teacher_quizzes';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['quizzes']  = $this->Quiz_model->get_quizzes(['teacher_id' => $teacher_id]);
		$data['classes']  = $this->Academic_model->get_classes();
		$data['subjects'] = $this->Academic_model->get_subjects();
		$data['teachers'] = [$this->teacher];

		$this->render('admin/quizzes/index', $data);
	}

	public function enter_marks()
	{
		redirect('exams/marks');
	}

	// ==================== PHASE 4 LEAVES & LIBRARY ====================

	public function leaves()
	{
		$this->load->model('Leave_model');
		$data['title'] = 'My Leave Requests & Balance';
		$data['active_menu'] = 'teacher_leaves';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['requests']    = $this->Leave_model->get_leave_requests(['teacher_id' => $teacher_id]);
		$data['leave_types'] = $this->Leave_model->get_leave_types();

		$this->render('teacher/leaves', $data);
	}

	public function library()
	{
		$this->load->model('Library_model');
		$data['title'] = 'Faculty Library & Borrowed Books';
		$data['active_menu'] = 'teacher_library';
		$data['teacher'] = $this->teacher;

		$teacher_id = $this->teacher ? $this->teacher->id : 1;
		$data['issues'] = $this->Library_model->get_issues(['teacher_id' => $teacher_id]);
		$data['books']  = $this->Library_model->get_books();

		$this->render('teacher/library', $data);
	}
}
