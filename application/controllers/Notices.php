<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notices extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Notice_model');
		$this->load->model('Academic_model');
	}

	public function index()
	{
		$data['title'] = 'School Notice Board';
		$data['active_menu'] = 'notices';

		$target_audience = $this->input->get('target_audience', TRUE);
		$search = $this->input->get('search', TRUE);

		$filters = [
			'target_audience' => $target_audience,
			'search'          => $search,
		];

		$data['filters'] = $filters;
		$data['notices'] = $this->Notice_model->get_notices($filters);
		$data['classes'] = $this->Academic_model->get_classes();

		$this->render('admin/notices/index', $data);
	}

	public function store()
	{
		$this->form_validation->set_rules('title', 'Notice Title', 'trim|required');
		$this->form_validation->set_rules('content', 'Notice Content', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Notice Title and Content are required.');
			redirect('notices');
		}

		$data = [
			'school_id'        => 1,
			'title'            => $this->input->post('title', TRUE),
			'content'          => $this->input->post('content', TRUE),
			'target_audience'  => $this->input->post('target_audience', TRUE) ?: 'everyone',
			'target_class_id'  => $this->input->post('target_class_id', TRUE) ?: NULL,
			'publish_date'     => $this->input->post('publish_date', TRUE) ?: date('Y-m-d'),
			'is_pinned'        => $this->input->post('is_pinned', TRUE) ? 1 : 0,
			'created_by'       => isset($this->current_user['id']) ? $this->current_user['id'] : 1
		];

		$this->Notice_model->insert($data);
		$this->session->set_flashdata('success', 'Announcement published on the notice board!');
		redirect('notices');
	}

	public function delete($id)
	{
		$this->Notice_model->delete($id);
		$this->session->set_flashdata('success', 'Notice deleted.');
		redirect('notices');
	}
}
