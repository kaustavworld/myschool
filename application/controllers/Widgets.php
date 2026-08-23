<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Widgets extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$data['title'] = 'Widgets';
		$data['active_menu'] = 'widgets';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/apexcharts-bundle/js/apexcharts.min.js') . '"></script>
		<script src="' . base_url('assets/js/widgets.js') . '"></script>';
		$this->render('widgets/index', $data);
	}

}
