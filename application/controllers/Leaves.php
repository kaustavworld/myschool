<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Leaves extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'teacher']);

		$this->load->model('Leave_model');
		$this->load->model('Teacher_model');
		$this->load->model('Student_model');
	}

	/**
	 * Leave Requests Management Hub
	 */
	public function index()
	{
		$data['title'] = 'Leave Applications & Approvals';
		$data['active_menu'] = 'leave_requests';

		$status    = $this->input->get('status', TRUE);
		$user_type = $this->input->get('user_type', TRUE);

		$filters = [
			'status'    => $status,
			'user_type' => $user_type
		];

		$data['filters']     = $filters;
		$data['requests']    = $this->Leave_model->get_leave_requests($filters);
		$data['leave_types'] = $this->Leave_model->get_leave_types();
		$data['stats']       = $this->Leave_model->get_leave_stats();

		$this->render('admin/leaves/index', $data);
	}

	/**
	 * Apply for Leave
	 */
	public function apply()
	{
		$data['title'] = 'Apply for Leave';
		$data['active_menu'] = 'leave_requests';

		$data['leave_types'] = $this->Leave_model->get_leave_types();
		$this->render('admin/leaves/apply', $data);
	}

	public function submit_apply()
	{
		$this->form_validation->set_rules('leave_type_id', 'Leave Type', 'trim|required');
		$this->form_validation->set_rules('start_date', 'Start Date', 'trim|required');
		$this->form_validation->set_rules('end_date', 'End Date', 'trim|required');
		$this->form_validation->set_rules('reason', 'Reason', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please fill all required leave application fields.');
			redirect('leaves');
		}

		$start = strtotime($this->input->post('start_date', TRUE));
		$end   = strtotime($this->input->post('end_date', TRUE));
		$days  = max(1, round(($end - $start) / (60 * 60 * 24)) + 1);

		$user_type = ($this->current_user['role_slug'] === 'student') ? 'student' : 'teacher';

		$data = [
			'school_id'     => 1,
			'user_type'     => $user_type,
			'teacher_id'    => ($user_type === 'teacher') ? 1 : NULL,
			'student_id'    => ($user_type === 'student') ? 1 : NULL,
			'leave_type_id' => $this->input->post('leave_type_id', TRUE),
			'start_date'    => $this->input->post('start_date', TRUE),
			'end_date'      => $this->input->post('end_date', TRUE),
			'total_days'    => $days,
			'reason'        => $this->input->post('reason', TRUE),
			'status'        => 'pending'
		];

		$this->Leave_model->apply_leave($data);
		$this->session->set_flashdata('success', 'Leave application submitted for approval.');
		redirect('leaves');
	}

	/**
	 * Approve / Reject Action
	 */
	public function action()
	{
		$request_id = $this->input->post('request_id', TRUE);
		$status     = $this->input->post('status', TRUE);
		$remarks    = $this->input->post('action_remarks', TRUE);
		$user_id    = isset($this->current_user['id']) ? $this->current_user['id'] : 1;

		$this->Leave_model->action_leave($request_id, $status, $user_id, $remarks);
		$this->session->set_flashdata('success', 'Leave request marked as ' . ucfirst($status) . '!');
		redirect('leaves');
	}
}
