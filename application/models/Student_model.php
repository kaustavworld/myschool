<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model {

	protected $table = 'students';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Get students with joined information and flexible filters
	 */
	public function get_students($filters = [])
	{
		$this->db->select('students.*, 
			classes.name as class_name, 
			sections.name as section_name, 
			academic_years.year_name, 
			schools.name as school_name,
			parents.father_name, parents.mother_name, parents.guardian_name, parents.guardian_phone');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = students.academic_year_id', 'left');
		$this->db->join('schools', 'schools.id = students.school_id', 'left');
		$this->db->join('parents', 'parents.id = students.parent_id', 'left');

		if (!empty($filters['school_id'])) {
			$this->db->where('students.school_id', $filters['school_id']);
		}
		if (!empty($filters['class_id'])) {
			$this->db->where('students.class_id', $filters['class_id']);
		}
		if (!empty($filters['section_id'])) {
			$this->db->where('students.section_id', $filters['section_id']);
		}
		if (!empty($filters['academic_year_id'])) {
			$this->db->where('students.academic_year_id', $filters['academic_year_id']);
		}
		if (!empty($filters['status'])) {
			$this->db->where('students.status', $filters['status']);
		}
		if (!empty($filters['gender'])) {
			$this->db->where('students.gender', $filters['gender']);
		}
		if (!empty($filters['search'])) {
			$search = $filters['search'];
			$this->db->group_start();
			$this->db->like('students.first_name', $search);
			$this->db->or_like('students.last_name', $search);
			$this->db->or_like('students.admission_no', $search);
			$this->db->or_like('students.roll_no', $search);
			$this->db->or_like('students.email', $search);
			$this->db->or_like('students.phone', $search);
			$this->db->group_end();
		}

		if (!empty($filters['limit'])) {
			$this->db->limit($filters['limit'], isset($filters['offset']) ? $filters['offset'] : 0);
		}

		$this->db->order_by('students.id', 'DESC');
		return $this->db->get()->result();
	}

	/**
	 * Get single student by ID with complete details
	 */
	public function get_by_id($id)
	{
		$this->db->select('students.*, 
			classes.name as class_name, 
			sections.name as section_name, 
			academic_years.year_name, 
			schools.name as school_name,
			schools.code as school_code,
			parents.father_name, parents.father_phone, parents.father_occupation,
			parents.mother_name, parents.mother_phone, parents.mother_occupation,
			parents.guardian_name, parents.guardian_relation, parents.guardian_phone, 
			parents.guardian_email, parents.guardian_address,
			users.email as login_email, users.status as user_status');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = students.academic_year_id', 'left');
		$this->db->join('schools', 'schools.id = students.school_id', 'left');
		$this->db->join('parents', 'parents.id = students.parent_id', 'left');
		$this->db->join('users', 'users.id = students.user_id', 'left');
		$this->db->where('students.id', $id);
		return $this->db->get()->row();
	}

	/**
	 * Get student by linked user_id
	 */
	public function get_by_user_id($user_id)
	{
		$this->db->select('students.*, 
			classes.name as class_name, 
			sections.name as section_name, 
			academic_years.year_name, 
			schools.name as school_name');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = students.academic_year_id', 'left');
		$this->db->join('schools', 'schools.id = students.school_id', 'left');
		$this->db->where('students.user_id', $user_id);
		return $this->db->get()->row();
	}

	/**
	 * Get students for a specific parent
	 */
	public function get_by_parent_id($parent_id)
	{
		$this->db->select('students.*, 
			classes.name as class_name, 
			sections.name as section_name, 
			academic_years.year_name, 
			schools.name as school_name');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = students.academic_year_id', 'left');
		$this->db->join('schools', 'schools.id = students.school_id', 'left');
		$this->db->where('students.parent_id', $parent_id);
		return $this->db->get()->result();
	}

	/**
	 * Generate unique admission number
	 */
	public function generate_admission_no($school_id = 1)
	{
		$year = date('Y');
		$prefix = "ADM-{$year}-";
		
		$this->db->select('admission_no');
		$this->db->like('admission_no', $prefix, 'after');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$row = $this->db->get($this->table)->row();

		if ($row) {
			$last_num = (int) substr($row->admission_no, strlen($prefix));
			$next_num = $last_num + 1;
		} else {
			$next_num = 101;
		}

		return $prefix . str_pad($next_num, 4, '0', STR_PAD_LEFT);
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

	public function count_by_status($status, $school_id = NULL)
	{
		$this->db->where('status', $status);
		if ($school_id) {
			$this->db->where('school_id', $school_id);
		}
		return $this->db->count_all_results($this->table);
	}

	// ==================== ADMISSION APPLICATIONS WORKFLOW ====================

	public function get_applications($filters = [])
	{
		$this->db->select('admission_applications.*, classes.name as class_name, academic_years.year_name, schools.name as school_name');
		$this->db->from('admission_applications');
		$this->db->join('classes', 'classes.id = admission_applications.applying_class_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = admission_applications.academic_year_id', 'left');
		$this->db->join('schools', 'schools.id = admission_applications.school_id', 'left');

		if (!empty($filters['status'])) {
			$this->db->where('admission_applications.status', $filters['status']);
		}
		if (!empty($filters['class_id'])) {
			$this->db->where('admission_applications.applying_class_id', $filters['class_id']);
		}
		if (!empty($filters['search'])) {
			$search = $filters['search'];
			$this->db->group_start();
			$this->db->like('admission_applications.student_first_name', $search);
			$this->db->or_like('admission_applications.student_last_name', $search);
			$this->db->or_like('admission_applications.application_no', $search);
			$this->db->or_like('admission_applications.parent_name', $search);
			$this->db->or_like('admission_applications.parent_phone', $search);
			$this->db->group_end();
		}

		$this->db->order_by('admission_applications.id', 'DESC');
		return $this->db->get()->result();
	}

	public function get_application_by_id($id)
	{
		$this->db->select('admission_applications.*, classes.name as class_name, academic_years.year_name');
		$this->db->from('admission_applications');
		$this->db->join('classes', 'classes.id = admission_applications.applying_class_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = admission_applications.academic_year_id', 'left');
		$this->db->where('admission_applications.id', $id);
		return $this->db->get()->row();
	}

	public function generate_application_no()
	{
		$year = date('Y');
		$prefix = "APP-{$year}-";
		
		$this->db->select('application_no');
		$this->db->like('application_no', $prefix, 'after');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$row = $this->db->get('admission_applications')->row();

		if ($row) {
			$last_num = (int) substr($row->application_no, strlen($prefix));
			$next_num = $last_num + 1;
		} else {
			$next_num = 201;
		}

		return $prefix . str_pad($next_num, 4, '0', STR_PAD_LEFT);
	}

	public function insert_application($data)
	{
		$this->db->insert('admission_applications', $data);
		return $this->db->insert_id();
	}

	public function update_application($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('admission_applications', $data);
	}
}
