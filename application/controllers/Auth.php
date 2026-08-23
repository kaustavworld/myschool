<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	public function index()
	{
		redirect('auth/login');
	}

	/**
	 * Multi-Role Login Handler
	 */
	public function login()
	{
		// If already logged in, redirect to respective role dashboard
		if ($this->session->userdata('logged_in')) {
			$user = $this->session->userdata('user');
			$this->_redirect_user($user['role']);
			return;
		}

		// Form validation rules
		$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

		if ($this->form_validation->run() === TRUE) {
			$email = $this->input->post('email', TRUE);
			$password = $this->input->post('password');

			$auth = $this->User_model->verify_login($email, $password);

			if ($auth['status'] === TRUE) {
				$user = $auth['user'];

				// Store user session data
				$session_data = [
					'id'        => $user->id,
					'name'      => $user->name,
					'email'     => $user->email,
					'role'      => $user->role,
					'role_id'   => $user->role_id,
					'school_id' => $user->school_id,
					'avatar'    => !empty($user->avatar) ? $user->avatar : 'assets/images/avatars/avatar-2.png',
				];

				$this->session->set_userdata('user', $session_data);
				$this->session->set_userdata('logged_in', TRUE);

				$this->session->set_flashdata('success', 'Welcome back, ' . $user->name . '!');
				$this->_redirect_user($user->role);
				return;
			} else {
				$this->session->set_flashdata('error', $auth['message']);
				redirect('auth/login');
			}
		}

		$data['title'] = 'Portal Login - My School Management & LMS';
		$this->load->view('auth/login', $data);
	}

	/**
	 * Demo quick switch helper (for super admin / testing convenience)
	 */
	public function switch_role($role = 'super_admin')
	{
		$valid_roles = [
			'super_admin'  => ['email' => 'admin@myschool.com', 'name' => 'Super Administrator'],
			'school_admin' => ['email' => 'principal@myschool.com', 'name' => 'Dr. Robert Jenkins'],
			'teacher'      => ['email' => 'teacher@myschool.com', 'name' => 'Amit Roy'],
			'student'      => ['email' => 'student@myschool.com', 'name' => 'Rahul Roy'],
			'parent'       => ['email' => 'parent@myschool.com', 'name' => 'Subhash Roy'],
			'accountant'   => ['email' => 'accountant@myschool.com', 'name' => 'Rajesh Verma']
		];

		if (array_key_exists($role, $valid_roles)) {
			$user = $this->User_model->get_by_email($valid_roles[$role]['email']);
			if ($user) {
				$session_data = [
					'id'        => $user->id,
					'name'      => $user->name,
					'email'     => $user->email,
					'role'      => $user->role,
					'role_id'   => $user->role_id,
					'school_id' => $user->school_id,
					'avatar'    => !empty($user->avatar) ? $user->avatar : 'assets/images/avatars/avatar-2.png',
				];
				$this->session->set_userdata('user', $session_data);
				$this->session->set_userdata('logged_in', TRUE);
				$this->session->set_flashdata('success', 'Switched portal to ' . ucwords(str_replace('_', ' ', $role)) . ' (' . $user->name . ')');
				$this->_redirect_user($role);
				return;
			}
		}

		redirect('dashboard');
	}

	/**
	 * Route user to their role homepage
	 */
	private function _redirect_user($role)
	{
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
	 * Admin / User Logout
	 */
	public function logout()
	{
		$this->session->unset_userdata('user');
		$this->session->unset_userdata('logged_in');
		$this->session->sess_destroy();

		$this->session->set_flashdata('success', 'You have been logged out successfully.');
		redirect('auth/login');
	}

	// Template Preview Aliases
	public function cover_signin()
	{
		$this->login();
	}

	public function basic_signin()
	{
		$data['title'] = 'Sign In';
		$this->load->view('auth/basic_signin', $data);
	}
}
