<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quizzes extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'teacher']);

		$this->load->model('Quiz_model');
		$this->load->model('Academic_model');
		$this->load->model('Teacher_model');
	}

	public function index()
	{
		$data['title'] = 'Online Quiz & Assessment Engine';
		$data['active_menu'] = 'quizzes';

		$class_id   = $this->input->get('class_id', TRUE);
		$subject_id = $this->input->get('subject_id', TRUE);

		$filters = [
			'class_id'   => $class_id,
			'subject_id' => $subject_id
		];

		$data['filters']  = $filters;
		$data['quizzes']  = $this->Quiz_model->get_quizzes($filters);
		$data['classes']  = $this->Academic_model->get_classes();
		$data['subjects'] = $this->Academic_model->get_subjects();
		$data['teachers'] = $this->Teacher_model->get_teachers(['status' => 'active']);

		$this->render('admin/quizzes/index', $data);
	}

	public function store()
	{
		$this->form_validation->set_rules('title', 'Quiz Title', 'trim|required');
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');
		$this->form_validation->set_rules('subject_id', 'Subject', 'trim|required');
		$this->form_validation->set_rules('duration_minutes', 'Duration', 'trim|required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please fill all required quiz fields.');
			redirect('quizzes');
		}

		$data = [
			'school_id'        => 1,
			'class_id'         => $this->input->post('class_id', TRUE),
			'subject_id'       => $this->input->post('subject_id', TRUE),
			'teacher_id'       => $this->input->post('teacher_id', TRUE) ?: 1,
			'title'            => $this->input->post('title', TRUE),
			'description'      => $this->input->post('description', TRUE),
			'duration_minutes' => $this->input->post('duration_minutes', TRUE) ?: 15,
			'total_marks'      => $this->input->post('total_marks', TRUE) ?: 10,
			'pass_marks'       => $this->input->post('pass_marks', TRUE) ?: 4,
			'is_published'     => 1
		];

		$quiz_id = $this->Quiz_model->insert_quiz($data);
		$this->session->set_flashdata('success', 'Quiz created! Now add multiple-choice questions to the question bank.');
		redirect('quizzes/questions/' . $quiz_id);
	}

	public function questions($quiz_id)
	{
		$data['title'] = 'Manage Quiz Questions';
		$data['active_menu'] = 'quizzes';

		$data['quiz'] = $this->Quiz_model->get_quiz_by_id($quiz_id);
		if (!$data['quiz']) {
			$this->session->set_flashdata('error', 'Quiz not found.');
			redirect('quizzes');
		}

		$data['questions'] = $this->Quiz_model->get_quiz_questions($quiz_id);

		$this->render('admin/quizzes/questions', $data);
	}

	public function store_question($quiz_id)
	{
		$this->form_validation->set_rules('question_text', 'Question Text', 'trim|required');
		$this->form_validation->set_rules('option_a', 'Option A', 'trim|required');
		$this->form_validation->set_rules('option_b', 'Option B', 'trim|required');
		$this->form_validation->set_rules('option_c', 'Option C', 'trim|required');
		$this->form_validation->set_rules('option_d', 'Option D', 'trim|required');
		$this->form_validation->set_rules('correct_option', 'Correct Option', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'All options and the correct answer must be provided.');
			redirect('quizzes/questions/' . $quiz_id);
		}

		$data = [
			'quiz_id'        => $quiz_id,
			'question_text'  => $this->input->post('question_text', TRUE),
			'option_a'       => $this->input->post('option_a', TRUE),
			'option_b'       => $this->input->post('option_b', TRUE),
			'option_c'       => $this->input->post('option_c', TRUE),
			'option_d'       => $this->input->post('option_d', TRUE),
			'correct_option' => strtolower($this->input->post('correct_option', TRUE)),
			'marks'          => $this->input->post('marks', TRUE) ?: 1,
			'explanation'    => $this->input->post('explanation', TRUE)
		];

		$this->Quiz_model->insert_question($data);
		$this->session->set_flashdata('success', 'Question added to quiz bank!');
		redirect('quizzes/questions/' . $quiz_id);
	}

	public function delete_question($id, $quiz_id)
	{
		$this->Quiz_model->delete_question($id);
		$this->session->set_flashdata('success', 'Question removed.');
		redirect('quizzes/questions/' . $quiz_id);
	}

	public function delete($id)
	{
		$this->Quiz_model->delete_quiz($id);
		$this->session->set_flashdata('success', 'Quiz deleted.');
		redirect('quizzes');
	}
}
