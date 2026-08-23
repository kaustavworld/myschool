<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teacher_model extends CI_Model {

	protected $table = 'teachers';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Get teachers with user details and assigned subjects count
	 */
	public function get_teachers($filters = [])
	{
		$this->db->select('teachers.*, 
			schools.name as school_name, 
			users.email as login_email,
			(SELECT COUNT(DISTINCT subject_id) FROM teacher_subjects WHERE teacher_subjects.teacher_id = teachers.id) as total_subjects_assigned,
			(SELECT COUNT(DISTINCT class_id) FROM teacher_subjects WHERE teacher_subjects.teacher_id = teachers.id) as total_classes_assigned');
		$this->db->from($this->table);
		$this->db->join('schools', 'schools.id = teachers.school_id', 'left');
		$this->db->join('users', 'users.id = teachers.user_id', 'left');

		if (!empty($filters['school_id'])) {
			$this->db->where('teachers.school_id', $filters['school_id']);
		}
		if (!empty($filters['status'])) {
			$this->db->where('teachers.status', $filters['status']);
		}
		if (!empty($filters['gender'])) {
			$this->db->where('teachers.gender', $filters['gender']);
		}
		if (!empty($filters['search'])) {
			$search = $filters['search'];
			$this->db->group_start();
			$this->db->like('teachers.first_name', $search);
			$this->db->or_like('teachers.last_name', $search);
			$this->db->or_like('teachers.employee_id', $search);
			$this->db->or_like('teachers.email', $search);
			$this->db->or_like('teachers.phone', $search);
			$this->db->or_like('teachers.designation', $search);
			$this->db->or_like('teachers.specialization', $search);
			$this->db->group_end();
		}

		$this->db->order_by('teachers.id', 'DESC');
		return $this->db->get()->result();
	}

	/**
	 * Get single teacher by ID with full details
	 */
	public function get_by_id($id)
	{
		$this->db->select('teachers.*, schools.name as school_name, schools.code as school_code, users.email as login_email, users.status as user_status');
		$this->db->from($this->table);
		$this->db->join('schools', 'schools.id = teachers.school_id', 'left');
		$this->db->join('users', 'users.id = teachers.user_id', 'left');
		$this->db->where('teachers.id', $id);
		return $this->db->get()->row();
	}

	/**
	 * Get teacher by user_id
	 */
	public function get_by_user_id($user_id)
	{
		$this->db->select('teachers.*, schools.name as school_name');
		$this->db->from($this->table);
		$this->db->join('schools', 'schools.id = teachers.school_id', 'left');
		$this->db->where('teachers.user_id', $user_id);
		return $this->db->get()->row();
	}

	/**
	 * Generate unique employee ID
	 */
	public function generate_employee_id($school_id = 1)
	{
		$year = date('Y');
		$prefix = "TCH-{$year}-";

		$this->db->select('employee_id');
		$this->db->like('employee_id', $prefix, 'after');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$row = $this->db->get($this->table)->row();

		if ($row) {
			$last_num = (int) substr($row->employee_id, strlen($prefix));
			$next_num = $last_num + 1;
		} else {
			$next_num = 1;
		}

		return $prefix . str_pad($next_num, 3, '0', STR_PAD_LEFT);
	}

	public function insert($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update($this->table, $data);
	}

	public function delete($id)
	{
		// Remove teacher allocations as well
		$this->db->where('teacher_id', $id)->delete('teacher_subjects');
		$this->db->where('id', $id);
		return $this->db->delete($this->table);
	}

	public function count_all($school_id = NULL)
	{
		if ($school_id) {
			$this->db->where('school_id', $school_id);
		}
		return $this->db->count_all_results($this->table);
	}

	// ==================== ACADEMIC ALLOCATIONS (teacher_subjects) ====================

	/**
	 * Get all teacher subject allocations with relations
	 */
	public function get_allocations($filters = [])
	{
		$this->db->select('teacher_subjects.*, 
			teachers.first_name, teachers.last_name, teachers.employee_id, teachers.photo as teacher_photo, teachers.designation,
			classes.name as class_name, 
			sections.name as section_name, 
			subjects.name as subject_name, subjects.code as subject_code, subjects.type as subject_type,
			academic_years.year_name');
		$this->db->from('teacher_subjects');
		$this->db->join('teachers', 'teachers.id = teacher_subjects.teacher_id', 'left');
		$this->db->join('classes', 'classes.id = teacher_subjects.class_id', 'left');
		$this->db->join('sections', 'sections.id = teacher_subjects.section_id', 'left');
		$this->db->join('subjects', 'subjects.id = teacher_subjects.subject_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = teacher_subjects.academic_year_id', 'left');

		if (!empty($filters['teacher_id'])) {
			$this->db->where('teacher_subjects.teacher_id', $filters['teacher_id']);
		}
		if (!empty($filters['class_id'])) {
			$this->db->where('teacher_subjects.class_id', $filters['class_id']);
		}
		if (!empty($filters['subject_id'])) {
			$this->db->where('teacher_subjects.subject_id', $filters['subject_id']);
		}
		if (!empty($filters['school_id'])) {
			$this->db->where('teacher_subjects.school_id', $filters['school_id']);
		}

		$this->db->order_by('teachers.first_name', 'ASC');
		$this->db->order_by('classes.numeric_value', 'ASC');
		return $this->db->get()->result();
	}

	/**
	 * Get allocated classes & sections for a teacher
	 */
	public function get_teacher_classes($teacher_id)
	{
		$this->db->select('DISTINCT teacher_subjects.class_id, teacher_subjects.section_id, 
			classes.name as class_name, 
			sections.name as section_name,
			(SELECT COUNT(id) FROM students WHERE students.class_id = teacher_subjects.class_id AND (students.section_id = teacher_subjects.section_id OR teacher_subjects.section_id IS NULL)) as student_count');
		$this->db->from('teacher_subjects');
		$this->db->join('classes', 'classes.id = teacher_subjects.class_id', 'left');
		$this->db->join('sections', 'sections.id = teacher_subjects.section_id', 'left');
		$this->db->where('teacher_subjects.teacher_id', $teacher_id);
		return $this->db->get()->result();
	}

	/**
	 * Get all students enrolled in a teacher's assigned classes
	 */
	public function get_teacher_students($teacher_id)
	{
		$this->db->select('DISTINCT students.*, classes.name as class_name, sections.name as section_name');
		$this->db->from('students');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('teacher_subjects', 'teacher_subjects.class_id = students.class_id AND (teacher_subjects.section_id = students.section_id OR teacher_subjects.section_id IS NULL)');
		$this->db->where('teacher_subjects.teacher_id', $teacher_id);
		$this->db->order_by('classes.numeric_value', 'ASC');
		$this->db->order_by('students.roll_no', 'ASC');
		return $this->db->get()->result();
	}

	/**
	 * Check if allocation already exists
	 */
	public function allocation_exists($teacher_id, $class_id, $section_id, $subject_id)
	{
		$this->db->where('teacher_id', $teacher_id);
		$this->db->where('class_id', $class_id);
		if ($section_id) {
			$this->db->where('section_id', $section_id);
		}
		$this->db->where('subject_id', $subject_id);
		return $this->db->count_all_results('teacher_subjects') > 0;
	}

	public function assign_allocation($data)
	{
		$this->db->insert('teacher_subjects', $data);
		return $this->db->insert_id();
	}

	public function delete_allocation($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('teacher_subjects');
	}
}
