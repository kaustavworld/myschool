<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Schools extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('School_model');
	}

	public function index()
	{
		$data['title'] = 'Schools & Branches Management';
		$data['active_menu'] = 'schools';
		$data['schools'] = $this->School_model->get_all();
		$this->render('superadmin/schools/index', $data);
	}

	public function create()
	{
		$this->form_validation->set_rules('name', 'School Name', 'required|trim');
		$this->form_validation->set_rules('code', 'School Code', 'required|trim|is_unique[schools.code]');
		$this->form_validation->set_rules('email', 'Email Address', 'trim|valid_email');

		if ($this->form_validation->run() === TRUE) {
			$insertData = [
				'name'    => $this->input->post('name', TRUE),
				'code'    => strtoupper($this->input->post('code', TRUE)),
				'email'   => $this->input->post('email', TRUE),
				'phone'   => $this->input->post('phone', TRUE),
				'address' => $this->input->post('address', TRUE),
				'status'  => $this->input->post('status') ? 'active' : 'inactive',
			];

			$this->School_model->insert($insertData);
			$this->session->set_flashdata('success', 'School branch added successfully.');
			redirect('schools');
		}

		$data['title'] = 'Add New School / Branch';
		$data['active_menu'] = 'schools';
		$this->render('superadmin/schools/form', $data);
	}

	public function edit($id)
	{
		$school = $this->School_model->get_by_id($id);
		if (!$school) {
			$this->session->set_flashdata('error', 'School branch not found.');
			redirect('schools');
		}

		$this->form_validation->set_rules('name', 'School Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email Address', 'trim|valid_email');

		if ($this->form_validation->run() === TRUE) {
			$updateData = [
				'name'    => $this->input->post('name', TRUE),
				'email'   => $this->input->post('email', TRUE),
				'phone'   => $this->input->post('phone', TRUE),
				'address' => $this->input->post('address', TRUE),
				'status'  => $this->input->post('status') ? 'active' : 'inactive',
			];

			$this->School_model->update($id, $updateData);
			$this->session->set_flashdata('success', 'School branch updated successfully.');
			redirect('schools');
		}

		$data['title'] = 'Edit School Branch';
		$data['active_menu'] = 'schools';
		$data['school'] = $school;
		$this->render('superadmin/schools/form', $data);
	}

	public function delete($id)
	{
		$this->School_model->delete($id);
		$this->session->set_flashdata('success', 'School branch deleted successfully.');
		redirect('schools');
	}
}
