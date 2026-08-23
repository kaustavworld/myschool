<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pages extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function user_profile()
	{
		$data['title'] = 'User Profile';
		$data['active_menu'] = 'pages';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('pages/user_profile', $data);
	}

	public function timeline()
	{
		$data['title'] = 'Timeline';
		$data['active_menu'] = 'pages';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('pages/timeline', $data);
	}

	public function faq()
	{
		$data['title'] = 'FAQ';
		$data['active_menu'] = 'pages';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('pages/faq', $data);
	}

	public function pricing_table()
	{
		$data['title'] = 'Pricing Table';
		$data['active_menu'] = 'pages';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('pages/pricing_table', $data);
	}

}
