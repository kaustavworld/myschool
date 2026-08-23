<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	protected $current_user = null;

	public function __construct()
	{
		parent::__construct();

		// Authentication guard for admin pages
		if (!$this->session->userdata('logged_in')) {
			redirect('auth/login');
		}

		$this->current_user = $this->session->userdata('user');
	}

	/**
	 * Render a view inside the master admin template
	 *
	 * @param string $content_view View file to load (e.g., 'dashboard/index')
	 * @param array  $data         Data to pass into views and layout
	 * @param bool   $return       Whether to return output as string
	 * @return mixed
	 */
	public function render($content_view, $data = array(), $return = FALSE)
	{
		$data['content_view'] = $content_view;
		
		if (!isset($data['user_name']) && !empty($this->current_user['name'])) {
			$data['user_name'] = $this->current_user['name'];
		}
		if (!isset($data['user_role']) && !empty($this->current_user['role'])) {
			$data['user_role'] = ucfirst($this->current_user['role']);
		}

		return $this->load->view('layouts/main', $data, $return);
	}
}
