<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Components extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function alerts()
	{
		$data['title'] = 'Alerts';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/alerts', $data);
	}

	public function accordions()
	{
		$data['title'] = 'Accordions';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/accordions', $data);
	}

	public function badges()
	{
		$data['title'] = 'Badges';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/badges', $data);
	}

	public function buttons()
	{
		$data['title'] = 'Buttons';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/buttons', $data);
	}

	public function cards()
	{
		$data['title'] = 'Cards';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/cards', $data);
	}

	public function carousels()
	{
		$data['title'] = 'Carousels';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/carousels', $data);
	}

	public function list_groups()
	{
		$data['title'] = 'List Groups';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/list_groups', $data);
	}

	public function media_object()
	{
		$data['title'] = 'Media Objects';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/media_object', $data);
	}

	public function modals()
	{
		$data['title'] = 'Modals';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/modals', $data);
	}

	public function navs_tabs()
	{
		$data['title'] = 'Navs & Tabs';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/navs_tabs', $data);
	}

	public function navbar()
	{
		$data['title'] = 'Navbar';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/navbar', $data);
	}

	public function paginations()
	{
		$data['title'] = 'Paginations';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/paginations', $data);
	}

	public function popovers_tooltips()
	{
		$data['title'] = 'Popovers & Tooltips';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script>
$(function () {
			$(\'[data-bs-toggle="popover"]\').popover();
			$(\'[data-bs-toggle="tooltip"]\').tooltip();
		})
</script>';
		$this->render('components/popovers_tooltips', $data);
	}

	public function progress_bars()
	{
		$data['title'] = 'Progress Bars';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/progress_bars', $data);
	}

	public function spinners()
	{
		$data['title'] = 'Spinners';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/spinners', $data);
	}

	public function notifications()
	{
		$data['title'] = 'Notifications';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/notifications/css/lobibox.min.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/notifications/js/lobibox.min.js') . '"></script>
		<script src="' . base_url('assets/plugins/notifications/js/notifications.min.js') . '"></script>
		<script src="' . base_url('assets/plugins/notifications/js/notification-custom-script.js') . '"></script>';
		$this->render('components/notifications', $data);
	}

	public function avatars_chips()
	{
		$data['title'] = 'Avatars & Chips';
		$data['active_menu'] = 'components';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('components/avatars_chips', $data);
	}

}
