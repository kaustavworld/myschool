<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Content extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function grid_system()
	{
		$data['title'] = 'Grid System';
		$data['active_menu'] = 'content';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('content/grid_system', $data);
	}

	public function typography()
	{
		$data['title'] = 'Typography';
		$data['active_menu'] = 'content';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('content/typography', $data);
	}

	public function text_utilities()
	{
		$data['title'] = 'Text Utilities';
		$data['active_menu'] = 'content';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('content/text_utilities', $data);
	}

}
