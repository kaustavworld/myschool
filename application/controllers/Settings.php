<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Setting_model');
	}

	public function index()
	{
		if ($this->input->method() === 'post') {
			$postData = [
				'system_name'     => $this->input->post('system_name', TRUE),
				'system_title'    => $this->input->post('system_title', TRUE),
				'system_email'    => $this->input->post('system_email', TRUE),
				'phone'           => $this->input->post('phone', TRUE),
				'address'         => $this->input->post('address', TRUE),
				'currency_symbol' => $this->input->post('currency_symbol', TRUE),
				'currency_code'   => $this->input->post('currency_code', TRUE),
				'timezone'        => $this->input->post('timezone', TRUE),
				'language'        => $this->input->post('language', TRUE)
			];

			$this->Setting_model->update_settings($postData);
			$this->session->set_flashdata('success', 'Global system settings updated successfully.');
			redirect('settings');
		}

		$data['title'] = 'Global System Settings';
		$data['active_menu'] = 'settings';
		$data['settings'] = $this->Setting_model->get_all();
		$this->render('superadmin/settings/index', $data);
	}
}
