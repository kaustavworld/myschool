<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exams extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'teacher']);

		$this->load->model('Exam_model');
		$this->load->model('Academic_model');
		$this->load->model('Student_model');
		$this->load->model('Attendance_model');
	}

	public function index()
	{
		$data['title'] = 'Examinations & Assessments';
		$data['active_menu'] = 'exams';

		$data['exams']          = $this->Exam_model->get_exams();
		$data['academic_years'] = $this->Academic_model->get_years();

		$this->render('admin/exams/index', $data);
	}

	public function store()
	{
		$this->form_validation->set_rules('name', 'Exam Name', 'trim|required');
		$this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
		$this->form_validation->set_rules('end_date', 'End Date', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Exam Name and Dates are required.');
			redirect('exams');
		}

		$data = [
			'school_id'        => 1,
			'academic_year_id' => $this->input->post('academic_year_id', TRUE) ?: 1,
			'name'             => $this->input->post('name', TRUE),
			'term'             => $this->input->post('term', TRUE) ?: 'Term 1',
			'start_date'       => $this->input->post('start_date', TRUE),
			'end_date'         => $this->input->post('end_date', TRUE),
			'status'           => $this->input->post('status', TRUE) ?: 'published'
		];

		$this->Exam_model->insert_exam($data);
		$this->session->set_flashdata('success', 'Examination scheduled successfully!');
		redirect('exams');
	}

	/**
	 * Teacher Marks Entry Sheet
	 */
	public function marks()
	{
		$data['title'] = 'Enter Subject Exam Marks';
		$data['active_menu'] = 'exam_marks';

		$exam_id    = $this->input->get('exam_id', TRUE) ?: 1;
		$class_id   = $this->input->get('class_id', TRUE) ?: 1;
		$section_id = $this->input->get('section_id', TRUE);
		$subject_id = $this->input->get('subject_id', TRUE) ?: 1;

		$data['exam_id']    = $exam_id;
		$data['class_id']   = $class_id;
		$data['section_id'] = $section_id;
		$data['subject_id'] = $subject_id;

		$data['exams']    = $this->Exam_model->get_exams();
		$data['classes']  = $this->Academic_model->get_classes();
		$data['sections'] = $class_id ? $this->Academic_model->get_sections($class_id) : [];
		$data['subjects'] = $this->Academic_model->get_subjects();

		$data['students'] = $this->Exam_model->get_class_exam_marks_sheet($exam_id, $class_id, $section_id, $subject_id);

		$this->render('admin/exams/marks', $data);
	}

	/**
	 * Save Marks Batch
	 */
	public function save_marks()
	{
		$exam_id    = $this->input->post('exam_id', TRUE);
		$class_id   = $this->input->post('class_id', TRUE);
		$section_id = $this->input->post('section_id', TRUE) ?: NULL;
		$subject_id = $this->input->post('subject_id', TRUE);
		$marks_data = $this->input->post('marks', TRUE);

		if (empty($marks_data)) {
			$this->session->set_flashdata('error', 'No marks data submitted.');
			redirect('exams/marks?exam_id=' . $exam_id . '&class_id=' . $class_id . '&section_id=' . $section_id . '&subject_id=' . $subject_id);
		}

		$user_id = isset($this->current_user['id']) ? $this->current_user['id'] : 1;
		$this->Exam_model->save_batch_marks($exam_id, $class_id, $section_id, $subject_id, $marks_data, $user_id);

		$this->session->set_flashdata('success', 'Exam marks saved and performance grades computed!');
		redirect('exams/marks?exam_id=' . $exam_id . '&class_id=' . $class_id . '&section_id=' . $section_id . '&subject_id=' . $subject_id);
	}

	/**
	 * Professional Student Report Card View
	 */
	public function report_card($exam_id = 1, $student_id = 1)
	{
		$data['title'] = 'Student Academic Progress Report Card';
		$data['active_menu'] = 'exams';

		$report = $this->Exam_model->get_student_report_card($exam_id, $student_id);
		if (!$report) {
			$this->session->set_flashdata('error', 'Report card data could not be found.');
			redirect('exams');
		}

		$data['report'] = $report;
		$data['attendance'] = $this->Attendance_model->get_student_monthly_report($student_id);

		$this->render('admin/exams/report_card', $data);
	}
}
