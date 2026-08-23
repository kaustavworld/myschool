<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Charts extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function apex_chart()
	{
		$data['title'] = 'Apex Charts';
		$data['active_menu'] = 'charts';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/apexcharts-bundle/js/apexcharts.min.js') . '"></script>
		<script src="' . base_url('assets/plugins/apexcharts-bundle/js/apex-custom.js') . '"></script>';
		$this->render('charts/apex_chart', $data);
	}

	public function chartjs()
	{
		$data['title'] = 'Chart.js';
		$data['active_menu'] = 'charts';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/chartjs/js/chart.js') . '"></script>
		<script src="' . base_url('assets/plugins/chartjs/js/chartjs-custom.js') . '"></script>';
		$this->render('charts/chartjs', $data);
	}

	public function highcharts()
	{
		$data['title'] = 'Highcharts';
		$data['active_menu'] = 'charts';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/highcharts/css/highcharts.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/highcharts/js/highcharts.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/highcharts-more.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/variable-pie.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/solid-gauge.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/highcharts-3d.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/cylinder.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/funnel3d.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/exporting.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/export-data.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/accessibility.js') . '"></script>
		<script src="' . base_url('assets/plugins/highcharts/js/highcharts-custom.script.js') . '"></script>';
		$this->render('charts/highcharts', $data);
	}

}
