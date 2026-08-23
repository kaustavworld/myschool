<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transport extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Transport_model');
		$this->load->model('Student_model');
	}

	/**
	 * Vehicles Fleet Directory
	 */
	public function index()
	{
		$data['title'] = 'Transport Fleet & Vehicles';
		$data['active_menu'] = 'transport_vehicles';

		$data['vehicles'] = $this->Transport_model->get_vehicles();
		$data['stats']    = $this->Transport_model->get_transport_stats();

		$this->render('admin/transport/vehicles', $data);
	}

	public function store_vehicle()
	{
		$this->form_validation->set_rules('vehicle_no', 'Vehicle Number', 'trim|required');
		$this->form_validation->set_rules('vehicle_model', 'Vehicle Model', 'trim|required');
		$this->form_validation->set_rules('driver_name', 'Driver Name', 'trim|required');
		$this->form_validation->set_rules('driver_phone', 'Driver Phone', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please fill all required vehicle and driver fields.');
			redirect('transport');
		}

		$data = [
			'school_id'        => 1,
			'vehicle_no'       => $this->input->post('vehicle_no', TRUE),
			'vehicle_model'    => $this->input->post('vehicle_model', TRUE),
			'driver_name'      => $this->input->post('driver_name', TRUE),
			'driver_phone'     => $this->input->post('driver_phone', TRUE),
			'driver_license'   => $this->input->post('driver_license', TRUE),
			'seating_capacity' => $this->input->post('seating_capacity', TRUE) ?: 30,
			'status'           => $this->input->post('status', TRUE) ?: 'active'
		];

		$this->Transport_model->insert_vehicle($data);
		$this->session->set_flashdata('success', 'Vehicle added to school fleet!');
		redirect('transport');
	}

	/**
	 * Routes Management
	 */
	public function routes()
	{
		$data['title'] = 'Transport Routes & Schedules';
		$data['active_menu'] = 'transport_routes';

		$data['routes']   = $this->Transport_model->get_routes();
		$data['vehicles'] = $this->Transport_model->get_vehicles(['status' => 'active']);
		$data['stats']    = $this->Transport_model->get_transport_stats();

		$this->render('admin/transport/routes', $data);
	}

	public function store_route()
	{
		$this->form_validation->set_rules('route_title', 'Route Title', 'trim|required');
		$this->form_validation->set_rules('start_point', 'Start Point', 'trim|required');
		$this->form_validation->set_rules('end_point', 'End Point', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Route title and endpoints are required.');
			redirect('transport/routes');
		}

		$data = [
			'school_id'   => 1,
			'route_title' => $this->input->post('route_title', TRUE),
			'vehicle_id'  => $this->input->post('vehicle_id', TRUE) ?: NULL,
			'start_point' => $this->input->post('start_point', TRUE),
			'end_point'   => $this->input->post('end_point', TRUE),
			'stops_list'  => $this->input->post('stops_list', TRUE),
			'pickup_time' => $this->input->post('pickup_time', TRUE) ?: '07:15 AM',
			'drop_time'   => $this->input->post('drop_time', TRUE) ?: '03:45 PM',
			'fare_amount' => $this->input->post('fare_amount', TRUE) ?: 1200.00
		];

		$this->Transport_model->insert_route($data);
		$this->session->set_flashdata('success', 'Transport route created successfully!');
		redirect('transport/routes');
	}

	/**
	 * Student Allocations
	 */
	public function allocations()
	{
		$data['title'] = 'Student Transport Allocations';
		$data['active_menu'] = 'transport_allocations';

		$route_id = $this->input->get('route_id', TRUE);
		$filters = ['route_id' => $route_id];

		$data['filters']     = $filters;
		$data['allocations'] = $this->Transport_model->get_allocations($filters);
		$data['routes']      = $this->Transport_model->get_routes();
		$data['students']    = $this->Student_model->get_students(['status' => 'active']);

		$this->render('admin/transport/allocations', $data);
	}

	public function allocate()
	{
		$this->form_validation->set_rules('student_id', 'Student', 'trim|required');
		$this->form_validation->set_rules('route_id', 'Route', 'trim|required');
		$this->form_validation->set_rules('pickup_stop', 'Pickup Stop', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please select student, route, and designated pickup stop.');
			redirect('transport/allocations');
		}

		$student_id  = $this->input->post('student_id', TRUE);
		$route_id    = $this->input->post('route_id', TRUE);
		$pickup_stop = $this->input->post('pickup_stop', TRUE);

		$this->Transport_model->allocate_student($student_id, $route_id, $pickup_stop);
		$this->session->set_flashdata('success', 'Student assigned to transport route!');
		redirect('transport/allocations');
	}

	public function deallocate($id)
	{
		$this->Transport_model->deallocate_student($id);
		$this->session->set_flashdata('success', 'Student transport allocation removed.');
		redirect('transport/allocations');
	}

	public function delete_vehicle($id)
	{
		$this->Transport_model->delete_vehicle($id);
		$this->session->set_flashdata('success', 'Vehicle removed.');
		redirect('transport');
	}

	public function delete_route($id)
	{
		$this->Transport_model->delete_route($id);
		$this->session->set_flashdata('success', 'Route removed.');
		redirect('transport/routes');
	}
}
