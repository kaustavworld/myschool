<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class School_model extends CI_Model {

	protected $table = 'schools';

	public function __construct()
	{
		parent::__construct();
	}

	public function get_all($limit = NULL, $offset = NULL)
	{
		$this->db->order_by('id', 'DESC');
		if ($limit) {
			$this->db->limit($limit, $offset);
		}
		return $this->db->get($this->table)->result();
	}

	public function get_active_schools()
	{
		return $this->db->get_where($this->table, ['status' => 'active'])->result();
	}

	public function get_by_id($id)
	{
		return $this->db->get_where($this->table, ['id' => $id])->row();
	}

	public function count_all()
	{
		return $this->db->count_all($this->table);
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
