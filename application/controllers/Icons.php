<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Icons extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function line_icons()
	{
		$data['title'] = 'Line Icons';
		$data['active_menu'] = 'icons';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('icons/line_icons', $data);
	}

	public function boxicons()
	{
		$data['title'] = 'Boxicons';
		$data['active_menu'] = 'icons';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('icons/boxicons', $data);
	}

	public function feather_icons()
	{
		$data['title'] = 'Feather Icons';
		$data['active_menu'] = 'icons';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script>
feather.replace()
</script>';
		$this->render('icons/feather_icons', $data);
	}

}
