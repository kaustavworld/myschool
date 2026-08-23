<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quiz_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	public function get_quizzes($filters = [])
	{
		$this->db->select('quizzes.*, classes.name as class_name, subjects.name as subject_name, subjects.code as subject_code,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name,
			(SELECT COUNT(id) FROM quiz_questions WHERE quiz_id = quizzes.id) as total_questions,
			(SELECT COUNT(id) FROM quiz_attempts WHERE quiz_id = quizzes.id) as total_attempts');
		$this->db->from('quizzes');
		$this->db->join('classes', 'classes.id = quizzes.class_id', 'left');
		$this->db->join('subjects', 'subjects.id = quizzes.subject_id', 'left');
		$this->db->join('teachers', 'teachers.id = quizzes.teacher_id', 'left');

		if (!empty($filters['class_id'])) {
			$this->db->where('quizzes.class_id', $filters['class_id']);
		}
		if (!empty($filters['subject_id'])) {
			$this->db->where('quizzes.subject_id', $filters['subject_id']);
		}
		if (!empty($filters['teacher_id'])) {
			$this->db->where('quizzes.teacher_id', $filters['teacher_id']);
		}

		$this->db->order_by('quizzes.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function get_quiz_by_id($id)
	{
		$this->db->select('quizzes.*, classes.name as class_name, subjects.name as subject_name, subjects.code as subject_code,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name');
		$this->db->from('quizzes');
		$this->db->join('classes', 'classes.id = quizzes.class_id', 'left');
		$this->db->join('subjects', 'subjects.id = quizzes.subject_id', 'left');
		$this->db->join('teachers', 'teachers.id = quizzes.teacher_id', 'left');
		$this->db->where('quizzes.id', $id);
		return $this->db->get()->row();
	}

	public function insert_quiz($data)
	{
		$this->db->insert('quizzes', $data);
		return $this->db->insert_id();
	}

	public function delete_quiz($id)
	{
		$this->db->where('quiz_id', $id)->delete('quiz_questions');
		$this->db->where('quiz_id', $id)->delete('quiz_attempts');
		$this->db->where('id', $id)->delete('quizzes');
		return TRUE;
	}

	// ==================== QUESTIONS ====================

	public function get_quiz_questions($quiz_id)
	{
		$this->db->from('quiz_questions');
		$this->db->where('quiz_id', $quiz_id);
		$this->db->order_by('id', 'ASC');
		return $this->db->get()->result();
	}

	public function insert_question($data)
	{
		$this->db->insert('quiz_questions', $data);
		return $this->db->insert_id();
	}

	public function delete_question($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('quiz_questions');
	}

	// ==================== ATTEMPTS & EVALUATION ====================

	public function submit_attempt($quiz_id, $student_id, $user_answers)
	{
		$quiz = $this->get_quiz_by_id($quiz_id);
		$questions = $this->get_quiz_questions($quiz_id);

		$score = 0;
		$total_possible = 0;

		foreach ($questions as $q) {
			$total_possible += $q->marks;
			$ans = isset($user_answers[$q->id]) ? strtolower($user_answers[$q->id]) : '';
			if ($ans === strtolower($q->correct_option)) {
				$score += $q->marks;
			}
		}

		$status = ($score >= $quiz->pass_marks) ? 'passed' : 'failed';

		$data = [
			'quiz_id'      => $quiz_id,
			'student_id'   => $student_id,
			'score'        => $score,
			'total_marks'  => $total_possible ?: $quiz->total_marks,
			'status'       => $status,
			'attempted_at' => date('Y-m-d H:i:s'),
			'user_answers' => json_encode($user_answers)
		];

		$this->db->insert('quiz_attempts', $data);
		$attempt_id = $this->db->insert_id();

		return [
			'attempt_id' => $attempt_id,
			'score'      => $score,
			'total'      => $total_possible ?: $quiz->total_marks,
			'status'     => $status,
			'pass_marks' => $quiz->pass_marks
		];
	}

	public function get_student_attempts($student_id, $quiz_id = NULL)
	{
		$this->db->select('quiz_attempts.*, quizzes.title as quiz_title, quizzes.pass_marks, subjects.name as subject_name');
		$this->db->from('quiz_attempts');
		$this->db->join('quizzes', 'quizzes.id = quiz_attempts.quiz_id', 'left');
		$this->db->join('subjects', 'subjects.id = quizzes.subject_id', 'left');
		$this->db->where('quiz_attempts.student_id', $student_id);
		if ($quiz_id) {
			$this->db->where('quiz_attempts.quiz_id', $quiz_id);
		}
		$this->db->order_by('quiz_attempts.attempted_at', 'DESC');
		return $this->db->get()->result();
	}
}
