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
	 * Admin Login
	 */
	public function login()
	{
		// If already logged in, redirect to dashboard
		if ($this->session->userdata('logged_in')) {
			redirect('dashboard');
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
					'avatar'    => $user->avatar,
				];

				$this->session->set_userdata('user', $session_data);
				$this->session->set_userdata('logged_in', TRUE);

				$this->session->set_flashdata('success', 'Welcome back, ' . $user->name . '!');
				redirect('dashboard');
			} else {
				$this->session->set_flashdata('error', $auth['message']);
				redirect('auth/login');
			}
		}

		$data['title'] = 'Admin Login - My School LMS';
		$this->load->view('auth/login', $data);
	}

	/**
	 * Admin Logout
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

	public function basic_signup()
	{
		$data['title'] = 'Sign Up';
		$this->load->view('auth/basic_signup', $data);
	}

	public function basic_forgot_password()
	{
		$data['title'] = 'Forgot Password';
		$this->load->view('auth/basic_forgot_password', $data);
	}

	public function basic_reset_password()
	{
		$data['title'] = 'Reset Password';
		$this->load->view('auth/basic_reset_password', $data);
	}

	public function cover_signup()
	{
		$data['title'] = 'Sign Up Cover';
		$this->load->view('auth/cover_signup', $data);
	}

	public function cover_forgot_password()
	{
		$data['title'] = 'Forgot Password Cover';
		$this->load->view('auth/cover_forgot_password', $data);
	}

	public function cover_reset_password()
	{
		$data['title'] = 'Reset Password Cover';
		$this->load->view('auth/cover_reset_password', $data);
	}

	public function header_footer_signin()
	{
		$data['title'] = 'Sign In Header Footer';
		$this->load->view('auth/header_footer_signin', $data);
	}

	public function header_footer_signup()
	{
		$data['title'] = 'Sign Up Header Footer';
		$this->load->view('auth/header_footer_signup', $data);
	}

	public function header_footer_forgot_password()
	{
		$data['title'] = 'Forgot Password Header Footer';
		$this->load->view('auth/header_footer_forgot_password', $data);
	}

	public function header_footer_reset_password()
	{
		$data['title'] = 'Reset Password Header Footer';
		$this->load->view('auth/header_footer_reset_password', $data);
	}
}
