<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Certificates extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Certificate_model');
		$this->load->model('Student_model');
	}

	public function index()
	{
		$data['title'] = 'Student Certificates & TC Generator';
		$data['active_menu'] = 'certificates';

		$type = $this->input->get('type', TRUE);
		$filters = ['certificate_type' => $type];

		$data['filters']      = $filters;
		$data['certificates'] = $this->Certificate_model->get_certificates($filters);
		$data['students']     = $this->Student_model->get_students(['status' => 'active']);

		$this->render('admin/certificates/index', $data);
	}

	public function generate()
	{
		$this->form_validation->set_rules('student_id', 'Student', 'trim|required');
		$this->form_validation->set_rules('certificate_type', 'Certificate Type', 'trim|required');
		$this->form_validation->set_rules('reason', 'Reason / Purpose', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Student, Certificate Type, and Purpose are required.');
			redirect('certificates');
		}

		$data = [
			'school_id'        => 1,
			'student_id'       => $this->input->post('student_id', TRUE),
			'certificate_type' => $this->input->post('certificate_type', TRUE),
			'academic_year_id' => 1,
			'issue_date'       => $this->input->post('issue_date', TRUE) ?: date('Y-m-d'),
			'reason'           => $this->input->post('reason', TRUE),
			'remarks'          => $this->input->post('remarks', TRUE),
			'issued_by'        => $this->session->userdata('user_id') ?: 1
		];

		$cert_id = $this->Certificate_model->generate_certificate($data);
		$this->session->set_flashdata('success', 'Certificate generated successfully!');
		redirect('certificates/view_certificate/' . $cert_id);
	}

	public function view_certificate($id)
	{
		$cert = $this->Certificate_model->get_certificate_by_id($id);
		if (!$cert) {
			$this->session->set_flashdata('error', 'Certificate record not found.');
			redirect('certificates');
		}

		$data['title'] = 'Print Certificate: ' . $cert->certificate_no;
		$data['active_menu'] = 'certificates';
		$data['cert'] = $cert;

		$this->render('admin/certificates/print', $data);
	}

	public function delete($id)
	{
		$this->Certificate_model->delete_certificate($id);
		$this->session->set_flashdata('success', 'Certificate record deleted.');
		redirect('certificates');
	}
}
