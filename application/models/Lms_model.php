<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lms_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	// ==================== CHAPTERS & SYLLABUS ====================

	public function get_chapters($subject_id, $class_id)
	{
		$this->db->from('chapters');
		$this->db->where('subject_id', $subject_id);
		$this->db->where('class_id', $class_id);
		$this->db->order_by('chapter_no', 'ASC');
		return $this->db->get()->result();
	}

	public function insert_chapter($data)
	{
		$this->db->insert('chapters', $data);
		return $this->db->insert_id();
	}

	// ==================== STUDY MATERIALS ====================

	public function get_materials($filters = [])
	{
		$this->db->select('study_materials.*, subjects.name as subject_name, subjects.code as subject_code, 
			classes.name as class_name, chapters.title as chapter_title, users.name as uploader_name');
		$this->db->from('study_materials');
		$this->db->join('subjects', 'subjects.id = study_materials.subject_id', 'left');
		$this->db->join('classes', 'classes.id = study_materials.class_id', 'left');
		$this->db->join('chapters', 'chapters.id = study_materials.chapter_id', 'left');
		$this->db->join('users', 'users.id = study_materials.uploaded_by', 'left');

		if (!empty($filters['class_id'])) {
			$this->db->where('study_materials.class_id', $filters['class_id']);
		}
		if (!empty($filters['subject_id'])) {
			$this->db->where('study_materials.subject_id', $filters['subject_id']);
		}
		if (!empty($filters['material_type'])) {
			$this->db->where('study_materials.material_type', $filters['material_type']);
		}
		if (!empty($filters['search'])) {
			$this->db->like('study_materials.title', $filters['search']);
		}

		$this->db->order_by('study_materials.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function get_material_by_id($id)
	{
		$this->db->select('study_materials.*, subjects.name as subject_name, classes.name as class_name, chapters.title as chapter_title');
		$this->db->from('study_materials');
		$this->db->join('subjects', 'subjects.id = study_materials.subject_id', 'left');
		$this->db->join('classes', 'classes.id = study_materials.class_id', 'left');
		$this->db->join('chapters', 'chapters.id = study_materials.chapter_id', 'left');
		$this->db->where('study_materials.id', $id);
		return $this->db->get()->row();
	}

	public function insert_material($data)
	{
		$this->db->insert('study_materials', $data);
		return $this->db->insert_id();
	}

	public function delete_material($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('study_materials');
	}

	// ==================== ASSIGNMENTS ====================

	public function get_assignments($filters = [])
	{
		$this->db->select('assignments.*, classes.name as class_name, sections.name as section_name, 
			subjects.name as subject_name, subjects.code as subject_code,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name,
			(SELECT COUNT(id) FROM assignment_submissions WHERE assignment_id = assignments.id) as total_submissions');
		$this->db->from('assignments');
		$this->db->join('classes', 'classes.id = assignments.class_id', 'left');
		$this->db->join('sections', 'sections.id = assignments.section_id', 'left');
		$this->db->join('subjects', 'subjects.id = assignments.subject_id', 'left');
		$this->db->join('teachers', 'teachers.id = assignments.teacher_id', 'left');

		if (!empty($filters['class_id'])) {
			$this->db->where('assignments.class_id', $filters['class_id']);
		}
		if (!empty($filters['subject_id'])) {
			$this->db->where('assignments.subject_id', $filters['subject_id']);
		}
		if (!empty($filters['teacher_id'])) {
			$this->db->where('assignments.teacher_id', $filters['teacher_id']);
		}
		if (!empty($filters['status'])) {
			$this->db->where('assignments.status', $filters['status']);
		}

		$this->db->order_by('assignments.due_date', 'DESC');
		return $this->db->get()->result();
	}

	public function get_assignment_by_id($id)
	{
		$this->db->select('assignments.*, classes.name as class_name, sections.name as section_name, 
			subjects.name as subject_name, subjects.code as subject_code,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name');
		$this->db->from('assignments');
		$this->db->join('classes', 'classes.id = assignments.class_id', 'left');
		$this->db->join('sections', 'sections.id = assignments.section_id', 'left');
		$this->db->join('subjects', 'subjects.id = assignments.subject_id', 'left');
		$this->db->join('teachers', 'teachers.id = assignments.teacher_id', 'left');
		$this->db->where('assignments.id', $id);
		return $this->db->get()->row();
	}

	public function insert_assignment($data)
	{
		$this->db->insert('assignments', $data);
		return $this->db->insert_id();
	}

	public function delete_assignment($id)
	{
		$this->db->where('assignment_id', $id)->delete('assignment_submissions');
		$this->db->where('id', $id)->delete('assignments');
		return TRUE;
	}

	// ==================== ASSIGNMENT SUBMISSIONS ====================

	public function get_submissions($assignment_id)
	{
		$this->db->select('assignment_submissions.*, 
			students.first_name as student_first_name, students.last_name as student_last_name, 
			students.roll_no, students.admission_no, students.photo as student_photo');
		$this->db->from('assignment_submissions');
		$this->db->join('students', 'students.id = assignment_submissions.student_id', 'left');
		$this->db->where('assignment_submissions.assignment_id', $assignment_id);
		$this->db->order_by('assignment_submissions.submission_date', 'DESC');
		return $this->db->get()->result();
	}

	public function get_student_submission($assignment_id, $student_id)
	{
		$this->db->from('assignment_submissions');
		$this->db->where('assignment_id', $assignment_id);
		$this->db->where('student_id', $student_id);
		return $this->db->get()->row();
	}

	public function submit_assignment($data)
	{
		// Check existing
		$existing = $this->get_student_submission($data['assignment_id'], $data['student_id']);
		if ($existing) {
			$this->db->where('id', $existing->id);
			return $this->db->update('assignment_submissions', $data);
		} else {
			return $this->db->insert('assignment_submissions', $data);
		}
	}

	public function grade_submission($submission_id, $marks, $feedback, $evaluated_by)
	{
		$data = [
			'marks_obtained'   => $marks,
			'teacher_feedback' => $feedback,
			'evaluated_by'     => $evaluated_by,
			'evaluated_at'     => date('Y-m-d H:i:s'),
			'status'           => 'evaluated'
		];
		$this->db->where('id', $submission_id);
		return $this->db->update('assignment_submissions', $data);
	}
}
