<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Errors_custom extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function error_404()
	{
		$data['title'] = '404 Not Found';
		$data['active_menu'] = 'errors_custom';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->load->view('errors_custom/error_404', $data);
	}

	public function error_500()
	{
		$data['title'] = '500 Server Error';
		$data['active_menu'] = 'errors_custom';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->load->view('errors_custom/error_500', $data);
	}

	public function coming_soon()
	{
		$data['title'] = 'Coming Soon';
		$data['active_menu'] = 'errors_custom';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->load->view('errors_custom/coming_soon', $data);
	}

	public function blank_page()
	{
		$data['title'] = 'Blank Page';
		$data['active_menu'] = 'errors_custom';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('errors_custom/blank_page', $data);
	}

}
