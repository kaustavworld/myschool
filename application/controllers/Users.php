<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->model('School_model');
	}

	public function index()
	{
		$role = $this->input->get('role', TRUE);
		$school_id = $this->input->get('school_id', TRUE);
		$status = $this->input->get('status', TRUE);

		$filters = [];
		if ($role) $filters['role'] = $role;
		if ($school_id) $filters['school_id'] = $school_id;
		if ($status) $filters['status'] = $status;

		$data['title'] = 'User & Staff Management';
		$data['active_menu'] = 'users';
		$data['selected_role'] = $role;
		$data['selected_school'] = $school_id;
		$data['selected_status'] = $status;

		$data['users'] = $this->User_model->get_users($filters);
		$data['roles'] = $this->User_model->get_roles();
		$data['schools'] = $this->School_model->get_active_schools();

		$this->render('superadmin/users/index', $data);
	}

	public function create()
	{
		$this->form_validation->set_rules('name', 'Full Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email Address', 'required|trim|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
		$this->form_validation->set_rules('role_id', 'User Role', 'required');

		if ($this->form_validation->run() === TRUE) {
			$role_id = (int)$this->input->post('role_id');
			$roles = $this->User_model->get_roles();
			$roleSlug = 'student';
			foreach ($roles as $r) {
				if ($r->id == $role_id) {
					$roleSlug = $r->slug;
					break;
				}
			}

			$userData = [
				'school_id' => $this->input->post('school_id') ?: NULL,
				'role_id'   => $role_id,
				'role'      => $roleSlug,
				'name'      => $this->input->post('name', TRUE),
				'email'     => $this->input->post('email', TRUE),
				'phone'     => $this->input->post('phone', TRUE),
				'password'  => $this->input->post('password'),
				'gender'    => $this->input->post('gender') ?: 'male',
				'address'   => $this->input->post('address', TRUE),
				'status'    => $this->input->post('status') ? 'active' : 'inactive'
			];

			$this->User_model->insert_user($userData);
			$this->session->set_flashdata('success', 'User account created successfully.');
			redirect('users');
		}

		$data['title'] = 'Add New User Account';
		$data['active_menu'] = 'users';
		$data['roles'] = $this->User_model->get_roles();
		$data['schools'] = $this->School_model->get_active_schools();
		$this->render('superadmin/users/form', $data);
	}

	public function edit($id)
	{
		$user = $this->User_model->get_by_id($id);
		if (!$user) {
			$this->session->set_flashdata('error', 'User not found.');
			redirect('users');
		}

		$this->form_validation->set_rules('name', 'Full Name', 'required|trim');
		$this->form_validation->set_rules('role_id', 'User Role', 'required');

		if ($this->form_validation->run() === TRUE) {
			$role_id = (int)$this->input->post('role_id');
			$roles = $this->User_model->get_roles();
			$roleSlug = $user->role;
			foreach ($roles as $r) {
				if ($r->id == $role_id) {
					$roleSlug = $r->slug;
					break;
				}
			}

			$updateData = [
				'school_id' => $this->input->post('school_id') ?: NULL,
				'role_id'   => $role_id,
				'role'      => $roleSlug,
				'name'      => $this->input->post('name', TRUE),
				'phone'     => $this->input->post('phone', TRUE),
				'gender'    => $this->input->post('gender') ?: 'male',
				'address'   => $this->input->post('address', TRUE),
				'status'    => $this->input->post('status') ? 'active' : 'inactive'
			];

			if ($this->input->post('password')) {
				$updateData['password'] = $this->input->post('password');
			}

			$this->User_model->update_user($id, $updateData);
			$this->session->set_flashdata('success', 'User profile updated successfully.');
			redirect('users');
		}

		$data['title'] = 'Edit User Profile';
		$data['active_menu'] = 'users';
		$data['user_data'] = $user;
		$data['roles'] = $this->User_model->get_roles();
		$data['schools'] = $this->School_model->get_active_schools();
		$this->render('superadmin/users/form', $data);
	}

	public function delete($id)
	{
		$this->User_model->delete_user($id);
		$this->session->set_flashdata('success', 'User removed successfully.');
		redirect('users');
	}
}
