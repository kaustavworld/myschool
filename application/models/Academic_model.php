<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Academic_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	// ==================== ACADEMIC YEARS ====================

	public function get_academic_years($school_id = NULL)
	{
		$this->db->select('academic_years.*, schools.name as school_name');
		$this->db->from('academic_years');
		$this->db->join('schools', 'schools.id = academic_years.school_id', 'left');
		if ($school_id) {
			$this->db->where('academic_years.school_id', $school_id);
		}
		$this->db->order_by('academic_years.id', 'DESC');
		return $this->db->get()->result();
	}

	public function get_current_year($school_id = NULL)
	{
		if ($school_id) {
			$this->db->where('school_id', $school_id);
		}
		$this->db->where('is_current', 1);
		return $this->db->get('academic_years')->row();
	}

	public function insert_year($data)
	{
		if (!empty($data['is_current']) && $data['is_current'] == 1) {
			$this->db->update('academic_years', ['is_current' => 0]);
		}
		$this->db->insert('academic_years', $data);
		return $this->db->insert_id();
	}

	public function set_current_year($id)
	{
		$this->db->update('academic_years', ['is_current' => 0]);
		$this->db->where('id', $id);
		return $this->db->update('academic_years', ['is_current' => 1]);
	}

	public function delete_year($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('academic_years');
	}

	// ==================== CLASSES ====================

	public function get_classes($school_id = NULL)
	{
		$this->db->select('classes.*, schools.name as school_name, (SELECT COUNT(id) FROM sections WHERE sections.class_id = classes.id) as total_sections');
		$this->db->from('classes');
		$this->db->join('schools', 'schools.id = classes.school_id', 'left');
		if ($school_id) {
			$this->db->where('classes.school_id', $school_id);
		}
		$this->db->order_by('classes.numeric_value', 'ASC');
		return $this->db->get()->result();
	}

	public function insert_class($data)
	{
		$this->db->insert('classes', $data);
		return $this->db->insert_id();
	}

	public function delete_class($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('classes');
	}

	// ==================== SECTIONS ====================

	public function get_sections($class_id = NULL)
	{
		$this->db->select('sections.*, classes.name as class_name');
		$this->db->from('sections');
		$this->db->join('classes', 'classes.id = sections.class_id', 'left');
		if ($class_id) {
			$this->db->where('sections.class_id', $class_id);
		}
		return $this->db->get()->result();
	}

	public function insert_section($data)
	{
		$this->db->insert('sections', $data);
		return $this->db->insert_id();
	}

	public function delete_section($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('sections');
	}

	// ==================== SUBJECTS ====================

	public function get_subjects($school_id = NULL)
	{
		$this->db->select('subjects.*, classes.name as class_name, schools.name as school_name');
		$this->db->from('subjects');
		$this->db->join('classes', 'classes.id = subjects.class_id', 'left');
		$this->db->join('schools', 'schools.id = subjects.school_id', 'left');
		if ($school_id) {
			$this->db->where('subjects.school_id', $school_id);
		}
		$this->db->order_by('subjects.id', 'DESC');
		return $this->db->get()->result();
	}

	public function insert_subject($data)
	{
		$this->db->insert('subjects', $data);
		return $this->db->insert_id();
	}

	public function delete_subject($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('subjects');
	}

	// Counts
	public function count_classes()
	{
		return $this->db->count_all('classes');
	}

	public function count_subjects()
	{
		return $this->db->count_all('subjects');
	}
}
