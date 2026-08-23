<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hostel extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Hostel_model');
		$this->load->model('Student_model');
	}

	/**
	 * Hostels List
	 */
	public function index()
	{
		$data['title'] = 'Hostels & Student Dormitories';
		$data['active_menu'] = 'hostel_list';

		$type = $this->input->get('type', TRUE);
		$filters = ['type' => $type];

		$data['filters'] = $filters;
		$data['hostels'] = $this->Hostel_model->get_hostels($filters);
		$data['stats']   = $this->Hostel_model->get_hostel_stats();

		$this->render('admin/hostel/index', $data);
	}

	public function store_hostel()
	{
		$this->form_validation->set_rules('name', 'Hostel Name', 'trim|required');
		$this->form_validation->set_rules('warden_name', 'Warden Name', 'trim|required');
		$this->form_validation->set_rules('warden_phone', 'Warden Phone', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'All required hostel fields must be provided.');
			redirect('hostel');
		}

		$data = [
			'school_id'    => 1,
			'name'         => $this->input->post('name', TRUE),
			'type'         => $this->input->post('type', TRUE) ?: 'boys',
			'address'      => $this->input->post('address', TRUE),
			'warden_name'  => $this->input->post('warden_name', TRUE),
			'warden_phone' => $this->input->post('warden_phone', TRUE),
			'capacity'     => $this->input->post('capacity', TRUE) ?: 50
		];

		$this->Hostel_model->insert_hostel($data);
		$this->session->set_flashdata('success', 'Hostel registered successfully!');
		redirect('hostel');
	}

	/**
	 * Rooms in Hostel
	 */
	public function rooms($hostel_id = NULL)
	{
		$data['title'] = 'Hostel Rooms & Bed Capacities';
		$data['active_menu'] = 'hostel_rooms';

		$data['hostel_id'] = $hostel_id;
		$data['rooms']     = $this->Hostel_model->get_rooms($hostel_id);
		$data['hostels']   = $this->Hostel_model->get_hostels();

		$this->render('admin/hostel/rooms', $data);
	}

	public function store_room()
	{
		$this->form_validation->set_rules('hostel_id', 'Hostel', 'trim|required');
		$this->form_validation->set_rules('room_no', 'Room Number', 'trim|required');
		$this->form_validation->set_rules('bed_capacity', 'Bed Capacity', 'trim|required|numeric');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Hostel, Room Number, and Capacity are required.');
			redirect('hostel/rooms');
		}

		$data = [
			'hostel_id'     => $this->input->post('hostel_id', TRUE),
			'room_no'       => $this->input->post('room_no', TRUE),
			'room_type'     => $this->input->post('room_type', TRUE) ?: 'double',
			'bed_capacity'  => $this->input->post('bed_capacity', TRUE) ?: 2,
			'cost_per_bed'  => $this->input->post('cost_per_bed', TRUE) ?: 3500.00,
			'occupied_beds' => 0,
			'description'   => $this->input->post('description', TRUE)
		];

		$this->Hostel_model->insert_room($data);
		$this->session->set_flashdata('success', 'Hostel room added!');
		redirect('hostel/rooms/' . $data['hostel_id']);
	}

	/**
	 * Student Hostel Allocations
	 */
	public function allocations()
	{
		$data['title'] = 'Student Hostel Resident Allocations';
		$data['active_menu'] = 'hostel_allocations';

		$hostel_id = $this->input->get('hostel_id', TRUE);
		$filters = ['hostel_id' => $hostel_id];

		$data['filters']     = $filters;
		$data['allocations'] = $this->Hostel_model->get_allocations($filters);
		$data['hostels']     = $this->Hostel_model->get_hostels();
		$data['rooms']       = $this->Hostel_model->get_rooms();
		$data['students']    = $this->Student_model->get_students(['status' => 'active']);

		$this->render('admin/hostel/allocations', $data);
	}

	public function allocate()
	{
		$this->form_validation->set_rules('student_id', 'Student', 'trim|required');
		$this->form_validation->set_rules('hostel_id', 'Hostel', 'trim|required');
		$this->form_validation->set_rules('room_id', 'Room', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please select student, hostel, and room.');
			redirect('hostel/allocations');
		}

		$student_id = $this->input->post('student_id', TRUE);
		$hostel_id  = $this->input->post('hostel_id', TRUE);
		$room_id    = $this->input->post('room_id', TRUE);
		$bed_no     = $this->input->post('bed_no', TRUE) ?: 'Bed 1';

		$res = $this->Hostel_model->allocate_student($student_id, $hostel_id, $room_id, $bed_no);

		if ($res) {
			$this->session->set_flashdata('success', 'Student allocated to hostel room!');
		} else {
			$this->session->set_flashdata('error', 'Selected room is already at full capacity.');
		}

		redirect('hostel/allocations');
	}

	public function vacate($id)
	{
		$this->Hostel_model->vacate_student($id);
		$this->session->set_flashdata('success', 'Student room vacated and bed released.');
		redirect('hostel/allocations');
	}

	public function delete_hostel($id)
	{
		$this->Hostel_model->delete_hostel($id);
		$this->session->set_flashdata('success', 'Hostel deleted.');
		redirect('hostel');
	}

	public function delete_room($id)
	{
		$this->Hostel_model->delete_room($id);
		$this->session->set_flashdata('success', 'Room deleted.');
		redirect('hostel/rooms');
	}
}
