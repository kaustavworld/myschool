<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifications extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Notification_model');
	}

	public function index()
	{
		$role = $this->session->userdata('role_slug') ?: 'super_admin';
		$user_id = $this->session->userdata('user_id');

		$data['title'] = 'Notification Center & Announcements';
		$data['active_menu'] = 'notifications';

		$data['notifications'] = $this->Notification_model->get_notifications_for_role($role, $user_id, 30);
		$data['unread_count']  = $this->Notification_model->get_unread_count($role, $user_id);

		$this->render('admin/notifications/index', $data);
	}

	public function send()
	{
		$this->require_role(['super_admin', 'school_admin']);

		$this->form_validation->set_rules('title', 'Notification Title', 'trim|required');
		$this->form_validation->set_rules('message', 'Message Content', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Title and message are required.');
			redirect('notifications');
		}

		$data = [
			'school_id'   => 1,
			'title'       => $this->input->post('title', TRUE),
			'message'     => $this->input->post('message', TRUE),
			'type'        => $this->input->post('type', TRUE) ?: 'info',
			'target_role' => $this->input->post('target_role', TRUE) ?: 'all',
			'is_read'     => 0
		];

		$this->Notification_model->send_notification($data);
		$this->session->set_flashdata('success', 'Notification broadcasted successfully!');
		redirect('notifications');
	}

	public function mark_read($id)
	{
		$this->Notification_model->mark_as_read($id);
		$this->session->set_flashdata('success', 'Notification marked as read.');
		redirect('notifications');
	}

	public function mark_all_read()
	{
		$role = $this->session->userdata('role_slug') ?: 'super_admin';
		$this->Notification_model->mark_all_as_read($role);
		$this->session->set_flashdata('success', 'All notifications marked as read.');
		redirect('notifications');
	}
}
