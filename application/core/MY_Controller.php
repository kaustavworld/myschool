<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	protected $current_user = null;

	public function __construct()
	{
		parent::__construct();

		// Authentication guard for protected pages
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->current_user = $this->session->userdata('user');
	}

	/**
	 * Restrict access to specific user roles
	 *
	 * @param array|string $allowed_roles
	 * @return void
	 */
	public function require_role($allowed_roles = [])
	{
		if (is_string($allowed_roles)) {
			$allowed_roles = [$allowed_roles];
		}

		// Super admin always has access
		if (!empty($this->current_user['role']) && $this->current_user['role'] === 'super_admin') {
			return;
		}

		if (!empty($this->current_user['role']) && !in_array($this->current_user['role'], $allowed_roles)) {
			$this->session->set_flashdata('error', 'Access Denied: You do not have permission to access that section.');
			$this->redirect_by_role();
		}
	}

	/**
	 * Redirect user to their appropriate role home dashboard
	 */
	public function redirect_by_role()
	{
		$role = isset($this->current_user['role']) ? $this->current_user['role'] : 'super_admin';

		switch ($role) {
			case 'teacher':
				redirect('teacher/dashboard');
				break;
			case 'student':
				redirect('student/dashboard');
				break;
			case 'parent':
				redirect('parent/dashboard');
				break;
			case 'accountant':
				redirect('accountant/dashboard');
				break;
			case 'school_admin':
			case 'super_admin':
			default:
				redirect('dashboard');
				break;
		}
	}

	/**
	 * Render a view inside the master template
	 *
	 * @param string $content_view View file to load (e.g., 'dashboard/index')
	 * @param array  $data         Data to pass into views and layout
	 * @param bool   $return       Whether to return output as string
	 * @return mixed
	 */
	public function render($content_view, $data = array(), $return = FALSE)
	{
		$data['content_view'] = $content_view;
		$data['current_user'] = $this->current_user;
		
		if (!isset($data['user_name']) && !empty($this->current_user['name'])) {
			$data['user_name'] = $this->current_user['name'];
		}
		if (!isset($data['user_role']) && !empty($this->current_user['role'])) {
			$role_labels = [
				'super_admin'  => 'Super Admin',
				'school_admin' => 'School Admin / Principal',
				'teacher'      => 'Teacher',
				'student'      => 'Student',
				'parent'       => 'Parent / Guardian',
				'accountant'   => 'Accountant',
				'librarian'    => 'Librarian'
			];
			$data['user_role'] = isset($role_labels[$this->current_user['role']]) 
				? $role_labels[$this->current_user['role']] 
				: ucfirst(str_replace('_', ' ', $this->current_user['role']));
			$data['role_slug'] = $this->current_user['role'];
		} else {
			$data['role_slug'] = isset($this->current_user['role']) ? $this->current_user['role'] : 'super_admin';
		}

		if (!isset($data['user_avatar']) && !empty($this->current_user['avatar'])) {
			$data['user_avatar'] = $this->current_user['avatar'];
		}

		return $this->load->view('layouts/main', $data, $return);
	}
}
