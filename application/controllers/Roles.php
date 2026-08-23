<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Roles extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	public function index()
	{
		$data['title'] = 'Roles & Permissions Matrix';
		$data['active_menu'] = 'roles';
		$data['roles'] = $this->User_model->get_roles();
		$this->render('superadmin/roles/index', $data);
	}
}
