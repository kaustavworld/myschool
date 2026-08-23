<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maps extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function google_maps()
	{
		$data['title'] = 'Google Maps';
		$data['active_menu'] = 'maps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/gmaps/map-custom-script.js') . '"></script>';
		$this->render('maps/google_maps', $data);
	}

	public function vector_maps()
	{
		$data['title'] = 'Vector Maps';
		$data['active_menu'] = 'maps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js') . '"></script>
		<script src="' . base_url('assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js') . '"></script>
		<script src="' . base_url('assets/plugins/vectormap/jquery-jvectormap-in-mill.js') . '"></script>
		<script src="' . base_url('assets/plugins/vectormap/jquery-jvectormap-us-aea-en.js') . '"></script>
		<script src="' . base_url('assets/plugins/vectormap/jquery-jvectormap-uk-mill-en.js') . '"></script>
		<script src="' . base_url('assets/plugins/vectormap/jquery-jvectormap-au-mill.js') . '"></script>
		<script src="' . base_url('assets/plugins/vectormap/jvectormap.custom.js') . '"></script>';
		$this->render('maps/vector_maps', $data);
	}

}
