<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parent_model extends CI_Model {

	protected $table = 'parents';

	public function __construct()
	{
		parent::__construct();
	}

	public function get_parents($filters = [])
	{
		$this->db->select('parents.*, schools.name as school_name, users.email as login_email,
			(SELECT COUNT(id) FROM students WHERE students.parent_id = parents.id) as children_count');
		$this->db->from($this->table);
		$this->db->join('schools', 'schools.id = parents.school_id', 'left');
		$this->db->join('users', 'users.id = parents.user_id', 'left');

		if (!empty($filters['school_id'])) {
			$this->db->where('parents.school_id', $filters['school_id']);
		}
		if (!empty($filters['search'])) {
			$search = $filters['search'];
			$this->db->group_start();
			$this->db->like('parents.father_name', $search);
			$this->db->or_like('parents.mother_name', $search);
			$this->db->or_like('parents.guardian_name', $search);
			$this->db->or_like('parents.guardian_phone', $search);
			$this->db->or_like('parents.guardian_email', $search);
			$this->db->group_end();
		}

		$this->db->order_by('parents.id', 'DESC');
		return $this->db->get()->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('parents.*, schools.name as school_name, users.email as login_email');
		$this->db->from($this->table);
		$this->db->join('schools', 'schools.id = parents.school_id', 'left');
		$this->db->join('users', 'users.id = parents.user_id', 'left');
		$this->db->where('parents.id', $id);
		return $this->db->get()->row();
	}

	public function get_by_user_id($user_id)
	{
		$this->db->select('parents.*, schools.name as school_name');
		$this->db->from($this->table);
		$this->db->join('schools', 'schools.id = parents.school_id', 'left');
		$this->db->where('parents.user_id', $user_id);
		return $this->db->get()->row();
	}

	public function get_children($parent_id)
	{
		$this->db->select('students.*, classes.name as class_name, sections.name as section_name, academic_years.year_name');
		$this->db->from('students');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = students.academic_year_id', 'left');
		$this->db->where('students.parent_id', $parent_id);
		return $this->db->get()->result();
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
}
