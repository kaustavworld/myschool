<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Timetable_model extends CI_Model {

	protected $table = 'timetables';

	public function __construct()
	{
		parent::__construct();
	}

	/**
	 * Get class weekly timetable grid
	 */
	public function get_class_timetable($class_id, $section_id = NULL)
	{
		$this->db->select('timetables.*, 
			classes.name as class_name, 
			sections.name as section_name, 
			subjects.name as subject_name, subjects.code as subject_code,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name, teachers.employee_id');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = timetables.class_id', 'left');
		$this->db->join('sections', 'sections.id = timetables.section_id', 'left');
		$this->db->join('subjects', 'subjects.id = timetables.subject_id', 'left');
		$this->db->join('teachers', 'teachers.id = timetables.teacher_id', 'left');
		$this->db->where('timetables.class_id', $class_id);
		if ($section_id) {
			$this->db->where('timetables.section_id', $section_id);
		}
		$this->db->order_by('timetables.start_time', 'ASC');
		$results = $this->db->get()->result();

		$grid = [
			'monday'    => [],
			'tuesday'   => [],
			'wednesday' => [],
			'thursday'  => [],
			'friday'    => [],
			'saturday'  => []
		];

		foreach ($results as $r) {
			$day = strtolower($r->day);
			if (isset($grid[$day])) {
				$grid[$day][] = $r;
			}
		}

		return [
			'raw'  => $results,
			'grid' => $grid
		];
	}

	/**
	 * Get teacher personal weekly schedule ("My Timetable")
	 */
	public function get_teacher_timetable($teacher_id)
	{
		$this->db->select('timetables.*, 
			classes.name as class_name, 
			sections.name as section_name, 
			subjects.name as subject_name, subjects.code as subject_code');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = timetables.class_id', 'left');
		$this->db->join('sections', 'sections.id = timetables.section_id', 'left');
		$this->db->join('subjects', 'subjects.id = timetables.subject_id', 'left');
		$this->db->where('timetables.teacher_id', $teacher_id);
		$this->db->order_by('timetables.start_time', 'ASC');
		$results = $this->db->get()->result();

		$grid = [
			'monday'    => [],
			'tuesday'   => [],
			'wednesday' => [],
			'thursday'  => [],
			'friday'    => [],
			'saturday'  => []
		];

		foreach ($results as $r) {
			$day = strtolower($r->day);
			if (isset($grid[$day])) {
				$grid[$day][] = $r;
			}
		}

		return [
			'raw'  => $results,
			'grid' => $grid
		];
	}

	public function get_all_entries($filters = [])
	{
		$this->db->select('timetables.*, 
			classes.name as class_name, 
			sections.name as section_name, 
			subjects.name as subject_name, subjects.code as subject_code,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = timetables.class_id', 'left');
		$this->db->join('sections', 'sections.id = timetables.section_id', 'left');
		$this->db->join('subjects', 'subjects.id = timetables.subject_id', 'left');
		$this->db->join('teachers', 'teachers.id = timetables.teacher_id', 'left');

		if (!empty($filters['class_id'])) {
			$this->db->where('timetables.class_id', $filters['class_id']);
		}
		if (!empty($filters['teacher_id'])) {
			$this->db->where('timetables.teacher_id', $filters['teacher_id']);
		}
		if (!empty($filters['day'])) {
			$this->db->where('timetables.day', $filters['day']);
		}

		$this->db->order_by('timetables.start_time', 'ASC');
		return $this->db->get()->result();
	}

	public function insert_entry($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update_entry($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update($this->table, $data);
	}

	public function delete_entry($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete($this->table);
	}
}
