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
		$this->load->model('Lms_model');
		$this->load->model('Quiz_model');
		$this->load->model('Exam_model');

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

		$data['subjects']          = $class_id ? $this->Academic_model->get_subjects($this->student->school_id) : [];
		$data['attendance_report'] = $this->Attendance_model->get_student_monthly_report($student_id);
		$data['notices']           = $this->Notice_model->get_active_notices_for_role('student', $class_id, 4);
		$data['active_assignments']= $this->Lms_model->get_assignments(['class_id' => $class_id, 'status' => 'published']);
		$data['active_quizzes']    = $this->Quiz_model->get_quizzes(['class_id' => $class_id]);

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

	public function notices()
	{
		$data['title'] = 'School Announcements & Notices';
		$data['active_menu'] = 'student_notices';
		$data['student'] = $this->student;

		$class_id = $this->student ? $this->student->class_id : 1;
		$data['notices'] = $this->Notice_model->get_active_notices_for_role('student', $class_id, 20);

		$this->render('student/notices', $data);
	}

	// ==================== PHASE 3 LMS WORKSPACE ====================

	/**
	 * Study Materials Library
	 */
	public function materials()
	{
		$data['title'] = 'Study Materials & Video Lectures';
		$data['active_menu'] = 'student_materials';
		$data['student'] = $this->student;

		$class_id = $this->student ? $this->student->class_id : 1;
		$data['materials'] = $this->Lms_model->get_materials(['class_id' => $class_id]);

		$this->render('student/materials', $data);
	}

	/**
	 * Student Assignments & Homework
	 */
	public function assignments()
	{
		$data['title'] = 'My Assignments & Homework';
		$data['active_menu'] = 'student_assignments';
		$data['student'] = $this->student;

		$class_id   = $this->student ? $this->student->class_id : 1;
		$student_id = $this->student ? $this->student->id : 1;

		$assignments = $this->Lms_model->get_assignments(['class_id' => $class_id]);
		foreach ($assignments as $a) {
			$a->submission = $this->Lms_model->get_student_submission($a->id, $student_id);
		}

		$data['assignments'] = $assignments;

		$this->render('student/assignments', $data);
	}

	public function submit_assignment()
	{
		$assignment_id = $this->input->post('assignment_id', TRUE);
		$student_id    = $this->student ? $this->student->id : 1;
		$submission_text = $this->input->post('submission_text', TRUE);

		$file_path = NULL;
		if (!empty($_FILES['submission_file']['name'])) {
			$upload_dir = './uploads/submissions/';
			if (!is_dir($upload_dir)) {
				mkdir($upload_dir, 0777, TRUE);
			}

			$config['upload_path']   = $upload_dir;
			$config['allowed_types'] = 'pdf|doc|docx|zip|jpg|png';
			$config['max_size']      = 10240;
			$config['encrypt_name']  = TRUE;

			$this->load->library('upload', $config);
			if ($this->upload->do_upload('submission_file')) {
				$upload_data = $this->upload->data();
				$file_path = 'uploads/submissions/' . $upload_data['file_name'];
			}
		}

		$data = [
			'assignment_id'   => $assignment_id,
			'student_id'      => $student_id,
			'submission_date' => date('Y-m-d H:i:s'),
			'submission_text' => $submission_text,
			'file_path'       => $file_path,
			'status'          => 'submitted'
		];

		$this->Lms_model->submit_assignment($data);
		$this->session->set_flashdata('success', 'Assignment submitted successfully to your teacher!');
		redirect('student/assignments');
	}

	/**
	 * Student Online Quizzes
	 */
	public function quizzes()
	{
		$data['title'] = 'Online Quizzes & Assessments';
		$data['active_menu'] = 'student_quizzes';
		$data['student'] = $this->student;

		$class_id   = $this->student ? $this->student->class_id : 1;
		$student_id = $this->student ? $this->student->id : 1;

		$data['quizzes'] = $this->Quiz_model->get_quizzes(['class_id' => $class_id]);
		$data['attempts'] = $this->Quiz_model->get_student_attempts($student_id);

		$this->render('student/quizzes', $data);
	}

	public function take_quiz($quiz_id)
	{
		$data['title'] = 'Take Online Quiz';
		$data['active_menu'] = 'student_quizzes';
		$data['student'] = $this->student;

		$data['quiz'] = $this->Quiz_model->get_quiz_by_id($quiz_id);
		if (!$data['quiz']) {
			$this->session->set_flashdata('error', 'Quiz not found.');
			redirect('student/quizzes');
		}

		$data['questions'] = $this->Quiz_model->get_quiz_questions($quiz_id);

		$this->render('student/take_quiz', $data);
	}

	public function submit_quiz($quiz_id)
	{
		$student_id   = $this->student ? $this->student->id : 1;
		$user_answers = $this->input->post('answers', TRUE) ?: [];

		$result = $this->Quiz_model->submit_attempt($quiz_id, $student_id, $user_answers);

		$msg = 'Quiz submitted! Your Score: ' . $result['score'] . ' / ' . $result['total'] . ' (' . strtoupper($result['status']) . ')';
		if ($result['status'] === 'passed') {
			$this->session->set_flashdata('success', '🎉 ' . $msg);
		} else {
			$this->session->set_flashdata('error', '⚠️ ' . $msg);
		}

		redirect('student/quizzes');
	}

	/**
	 * Student Examination Results & Report Card
	 */
	public function results()
	{
		$data['title'] = 'My Examination Results & Report Card';
		$data['active_menu'] = 'student_results';
		$data['student'] = $this->student;

		$student_id = $this->student ? $this->student->id : 1;
		$exam_id = $this->input->get('exam_id', TRUE) ?: 1;

		$data['exams'] = $this->Exam_model->get_exams(['status' => 'published']);
		$data['report'] = $this->Exam_model->get_student_report_card($exam_id, $student_id);
		$data['attendance'] = $this->Attendance_model->get_student_monthly_report($student_id);

		$this->render('student/results', $data);
	}

	// ==================== PHASE 4 FEES, LIBRARY & LEAVES ====================

	public function fees()
	{
		$this->load->model('Fee_model');
		$data['title'] = 'My Fee Invoices & Payment Receipts';
		$data['active_menu'] = 'student_fees';
		$data['student'] = $this->student;

		$student_id = $this->student ? $this->student->id : 1;
		$data['invoices'] = $this->Fee_model->get_student_invoices($student_id);
		$data['payments'] = $this->Fee_model->get_payments();

		$this->render('student/fees', $data);
	}

	public function library()
	{
		$this->load->model('Library_model');
		$data['title'] = 'My Borrowed Library Books';
		$data['active_menu'] = 'student_library';
		$data['student'] = $this->student;

		$student_id = $this->student ? $this->student->id : 1;
		$data['issues'] = $this->Library_model->get_issues(['student_id' => $student_id]);
		$data['books']  = $this->Library_model->get_books();

		$this->render('student/library', $data);
	}

	public function leaves()
	{
		$this->load->model('Leave_model');
		$data['title'] = 'My Leave Applications';
		$data['active_menu'] = 'student_leaves';
		$data['student'] = $this->student;

		$student_id = $this->student ? $this->student->id : 1;
		$data['requests']    = $this->Leave_model->get_leave_requests(['student_id' => $student_id]);
		$data['leave_types'] = $this->Leave_model->get_leave_types();

		$this->render('student/leaves', $data);
	}

	public function apply_leave()
	{
		$this->load->model('Leave_model');
		$student_id = $this->student ? $this->student->id : 1;

		$start = strtotime($this->input->post('start_date', TRUE));
		$end   = strtotime($this->input->post('end_date', TRUE));
		$days  = max(1, round(($end - $start) / (60 * 60 * 24)) + 1);

		$data = [
			'school_id'     => 1,
			'user_type'     => 'student',
			'student_id'    => $student_id,
			'leave_type_id' => $this->input->post('leave_type_id', TRUE),
			'start_date'    => $this->input->post('start_date', TRUE),
			'end_date'      => $this->input->post('end_date', TRUE),
			'total_days'    => $days,
			'reason'        => $this->input->post('reason', TRUE),
			'status'        => 'pending'
		];

		$this->Leave_model->apply_leave($data);
		$this->session->set_flashdata('success', 'Leave application submitted to the school administration!');
		redirect('student/leaves');
	}
}
