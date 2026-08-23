<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tables extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function basic_table()
	{
		$data['title'] = 'Basic Table';
		$data['active_menu'] = 'tables';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('tables/basic_table', $data);
	}

	public function datatable()
	{
		$data['title'] = 'Data Table';
		$data['active_menu'] = 'tables';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/datatable/js/jquery.dataTables.min.js') . '"></script>
		<script src="' . base_url('assets/plugins/datatable/js/dataTables.bootstrap5.min.js') . '"></script>
		<script>
$(document).ready(function() {
			$(\'#example\').DataTable();
		  } );
</script>
		<script>
$(document).ready(function() {
			var table = $(\'#example2\').DataTable( {
				lengthChange: false,
				buttons: [ \'copy\', \'excel\', \'pdf\', \'print\']
			} );
		 
			table.buttons().container()
				.appendTo( \'#example2_wrapper .col-md-6:eq(0)\' );
		} );
</script>';
		$this->render('tables/datatable', $data);
	}

}
