<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transport_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	// ==================== VEHICLES ====================

	public function get_vehicles($filters = [])
	{
		$this->db->from('vehicles');
		if (!empty($filters['status'])) {
			$this->db->where('status', $filters['status']);
		}
		$this->db->order_by('vehicle_no', 'ASC');
		return $this->db->get()->result();
	}

	public function get_vehicle_by_id($id)
	{
		return $this->db->where('id', $id)->get('vehicles')->row();
	}

	public function insert_vehicle($data)
	{
		$this->db->insert('vehicles', $data);
		return $this->db->insert_id();
	}

	public function delete_vehicle($id)
	{
		$this->db->where('id', $id)->delete('vehicles');
		return TRUE;
	}

	// ==================== ROUTES ====================

	public function get_routes($filters = [])
	{
		$this->db->select('transport_routes.*, vehicles.vehicle_no, vehicles.vehicle_model, vehicles.driver_name, vehicles.driver_phone,
			(SELECT COUNT(id) FROM transport_allocations WHERE route_id = transport_routes.id AND status = "active") as assigned_students');
		$this->db->from('transport_routes');
		$this->db->join('vehicles', 'vehicles.id = transport_routes.vehicle_id', 'left');

		$this->db->order_by('transport_routes.route_title', 'ASC');
		return $this->db->get()->result();
	}

	public function get_route_by_id($id)
	{
		$this->db->select('transport_routes.*, vehicles.vehicle_no, vehicles.vehicle_model, vehicles.driver_name, vehicles.driver_phone');
		$this->db->from('transport_routes');
		$this->db->join('vehicles', 'vehicles.id = transport_routes.vehicle_id', 'left');
		$this->db->where('transport_routes.id', $id);
		return $this->db->get()->row();
	}

	public function insert_route($data)
	{
		$this->db->insert('transport_routes', $data);
		return $this->db->insert_id();
	}

	public function delete_route($id)
	{
		$this->db->where('route_id', $id)->delete('transport_allocations');
		$this->db->where('id', $id)->delete('transport_routes');
		return TRUE;
	}

	// ==================== ALLOCATIONS ====================

	public function get_allocations($filters = [])
	{
		$this->db->select('transport_allocations.*, 
			students.first_name as student_first_name, students.last_name as student_last_name, students.admission_no, students.roll_no,
			classes.name as class_name,
			transport_routes.route_title, transport_routes.fare_amount,
			vehicles.vehicle_no, vehicles.driver_name, vehicles.driver_phone');
		$this->db->from('transport_allocations');
		$this->db->join('students', 'students.id = transport_allocations.student_id', 'left');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('transport_routes', 'transport_routes.id = transport_allocations.route_id', 'left');
		$this->db->join('vehicles', 'vehicles.id = transport_routes.vehicle_id', 'left');

		if (!empty($filters['route_id'])) {
			$this->db->where('transport_allocations.route_id', $filters['route_id']);
		}
		if (!empty($filters['student_id'])) {
			$this->db->where('transport_allocations.student_id', $filters['student_id']);
		}

		$this->db->order_by('transport_allocations.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function allocate_student($student_id, $route_id, $pickup_stop)
	{
		$data = [
			'school_id'   => 1,
			'student_id'  => $student_id,
			'route_id'    => $route_id,
			'pickup_stop' => $pickup_stop,
			'status'      => 'active'
		];

		// Check existing
		$existing = $this->db->where('student_id', $student_id)->get('transport_allocations')->row();
		if ($existing) {
			$this->db->where('id', $existing->id);
			return $this->db->update('transport_allocations', $data);
		} else {
			return $this->db->insert('transport_allocations', $data);
		}
	}

	public function deallocate_student($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('transport_allocations');
	}

	public function get_student_transport($student_id)
	{
		$allocs = $this->get_allocations(['student_id' => $student_id]);
		return !empty($allocs) ? $allocs[0] : NULL;
	}

	public function get_transport_stats()
	{
		$total_vehicles = $this->db->count_all('vehicles');
		$active_vehicles = $this->db->where('status', 'active')->count_all_results('vehicles');
		$total_routes = $this->db->count_all('transport_routes');
		$assigned_students = $this->db->where('status', 'active')->count_all_results('transport_allocations');

		return (object)[
			'total_vehicles'    => $total_vehicles,
			'active_vehicles'   => $active_vehicles,
			'total_routes'      => $total_routes,
			'assigned_students' => $assigned_students
		];
	}
}
