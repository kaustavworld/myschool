<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	protected $table = 'users';

	public function __construct()
	{
		parent::__construct();
	}

	public function get_by_email($email)
	{
		return $this->db->get_where($this->table, ['email' => $email])->row();
	}

	public function get_by_id($id)
	{
		$this->db->select('users.*, roles.name as role_name, schools.name as school_name');
		$this->db->from($this->table);
		$this->db->join('roles', 'roles.id = users.role_id', 'left');
		$this->db->join('schools', 'schools.id = users.school_id', 'left');
		$this->db->where('users.id', $id);
		return $this->db->get()->row();
	}

	public function verify_login($email, $password)
	{
		$user = $this->get_by_email($email);

		if (!$user) {
			return [
				'status' => false,
				'message' => 'Invalid email address or user does not exist.'
			];
		}

		if ($user->status !== 'active') {
			return [
				'status' => false,
				'message' => 'Your account is currently ' . $user->status . '. Please contact support.'
			];
		}

		if (!password_verify($password, $user->password)) {
			return [
				'status' => false,
				'message' => 'Invalid password. Please try again.'
			];
		}

		return [
			'status' => true,
			'message' => 'Login successful.',
			'user' => $user
		];
	}

	public function get_users($filters = [])
	{
		$this->db->select('users.*, roles.name as role_name, schools.name as school_name');
		$this->db->from($this->table);
		$this->db->join('roles', 'roles.id = users.role_id', 'left');
		$this->db->join('schools', 'schools.id = users.school_id', 'left');

		if (!empty($filters['role'])) {
			$this->db->where('users.role', $filters['role']);
		}
		if (!empty($filters['school_id'])) {
			$this->db->where('users.school_id', $filters['school_id']);
		}
		if (!empty($filters['status'])) {
			$this->db->where('users.status', $filters['status']);
		}

		$this->db->order_by('users.id', 'DESC');
		return $this->db->get()->result();
	}

	public function get_roles()
	{
		return $this->db->get('roles')->result();
	}

	public function count_by_role($role)
	{
		return $this->db->where('role', $role)->count_all_results($this->table);
	}

	public function count_all()
	{
		return $this->db->count_all($this->table);
	}

	public function insert_user($data)
	{
		if (isset($data['password'])) {
			$data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
		}
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update_user($id, $data)
	{
		if (isset($data['password'])) {
			if (!empty($data['password'])) {
				$data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
			} else {
				unset($data['password']);
			}
		}
		$this->db->where('id', $id);
		return $this->db->update($this->table, $data);
	}

	public function delete_user($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete($this->table);
	}
}
