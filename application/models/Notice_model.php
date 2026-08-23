<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notice_model extends CI_Model {

	protected $table = 'notices';

	public function __construct()
	{
		parent::__construct();
	}

	public function get_notices($filters = [])
	{
		$this->db->select('notices.*, classes.name as class_name, users.name as creator_name');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = notices.target_class_id', 'left');
		$this->db->join('users', 'users.id = notices.created_by', 'left');

		if (!empty($filters['target_audience'])) {
			$this->db->where('notices.target_audience', $filters['target_audience']);
		}
		if (!empty($filters['search'])) {
			$this->db->like('notices.title', $filters['search']);
			$this->db->or_like('notices.content', $filters['search']);
		}

		$this->db->order_by('notices.is_pinned', 'DESC');
		$this->db->order_by('notices.publish_date', 'DESC');
		return $this->db->get()->result();
	}

	public function get_active_notices_for_role($role, $class_id = NULL, $limit = 5)
	{
		$this->db->select('notices.*, users.name as creator_name');
		$this->db->from($this->table);
		$this->db->join('users', 'users.id = notices.created_by', 'left');

		$this->db->group_start();
		$this->db->where('notices.target_audience', 'everyone');
		if ($role === 'teacher') {
			$this->db->or_where('notices.target_audience', 'teachers');
		} elseif ($role === 'student') {
			$this->db->or_where('notices.target_audience', 'students');
			if ($class_id) {
				$this->db->or_where('notices.target_class_id', $class_id);
			}
		} elseif ($role === 'parent') {
			$this->db->or_where('notices.target_audience', 'parents');
			$this->db->or_where('notices.target_audience', 'students');
		}
		$this->db->group_end();

		$this->db->order_by('notices.is_pinned', 'DESC');
		$this->db->order_by('notices.publish_date', 'DESC');
		$this->db->limit($limit);
		return $this->db->get()->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('notices.*, classes.name as class_name, users.name as creator_name');
		$this->db->from($this->table);
		$this->db->join('classes', 'classes.id = notices.target_class_id', 'left');
		$this->db->join('users', 'users.id = notices.created_by', 'left');
		$this->db->where('notices.id', $id);
		return $this->db->get()->row();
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
