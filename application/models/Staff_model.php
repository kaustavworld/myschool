<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	public function get_departments()
	{
		return $this->db->order_by('name', 'ASC')->get('departments')->result();
	}

	public function get_designations($department_id = NULL)
	{
		$this->db->select('designations.*, departments.name as department_name');
		$this->db->from('designations');
		$this->db->join('departments', 'departments.id = designations.department_id', 'left');

		if ($department_id) {
			$this->db->where('designations.department_id', $department_id);
		}

		$this->db->order_by('designations.name', 'ASC');
		return $this->db->get()->result();
	}

	public function get_staff($filters = [])
	{
		$this->db->select('staff.*, departments.name as department_name, designations.name as designation_name');
		$this->db->from('staff');
		$this->db->join('departments', 'departments.id = staff.department_id', 'left');
		$this->db->join('designations', 'designations.id = staff.designation_id', 'left');

		if (!empty($filters['department_id'])) {
			$this->db->where('staff.department_id', $filters['department_id']);
		}
		if (!empty($filters['status'])) {
			$this->db->where('staff.status', $filters['status']);
		}
		if (!empty($filters['search'])) {
			$this->db->group_start();
			$this->db->like('staff.first_name', $filters['search']);
			$this->db->or_like('staff.last_name', $filters['search']);
			$this->db->or_like('staff.staff_id', $filters['search']);
			$this->db->or_like('staff.email', $filters['search']);
			$this->db->group_end();
		}

		$this->db->order_by('staff.first_name', 'ASC');
		return $this->db->get()->result();
	}

	public function get_staff_by_id($id)
	{
		$this->db->select('staff.*, departments.name as department_name, designations.name as designation_name');
		$this->db->from('staff');
		$this->db->join('departments', 'departments.id = staff.department_id', 'left');
		$this->db->join('designations', 'designations.id = staff.designation_id', 'left');
		$this->db->where('staff.id', $id);
		return $this->db->get()->row();
	}

	public function insert_staff($data)
	{
		if (empty($data['staff_id'])) {
			$data['staff_id'] = 'STF-' . date('Y') . '-' . str_pad(rand(10, 999), 3, '0', STR_PAD_LEFT);
		}
		$this->db->insert('staff', $data);
		return $this->db->insert_id();
	}

	public function update_staff($id, $data)
	{
		$this->db->where('id', $id);
		return $this->db->update('staff', $data);
	}

	public function delete_staff($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('staff');
	}

	public function get_staff_stats()
	{
		$total_staff = $this->db->count_all('staff');
		$active_staff = $this->db->where('status', 'active')->count_all_results('staff');
		$departments_count = $this->db->count_all('departments');

		return (object)[
			'total_staff'       => $total_staff,
			'active_staff'      => $active_staff,
			'departments_count' => $departments_count
		];
	}
}
