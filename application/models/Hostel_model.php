<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hostel_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	// ==================== HOSTELS ====================

	public function get_hostels($filters = [])
	{
		$this->db->select('hostels.*, 
			(SELECT COUNT(id) FROM hostel_rooms WHERE hostel_id = hostels.id) as total_rooms,
			(SELECT SUM(bed_capacity) FROM hostel_rooms WHERE hostel_id = hostels.id) as total_beds,
			(SELECT SUM(occupied_beds) FROM hostel_rooms WHERE hostel_id = hostels.id) as occupied_beds');
		$this->db->from('hostels');

		if (!empty($filters['type'])) {
			$this->db->where('type', $filters['type']);
		}

		$this->db->order_by('name', 'ASC');
		return $this->db->get()->result();
	}

	public function get_hostel_by_id($id)
	{
		return $this->db->where('id', $id)->get('hostels')->row();
	}

	public function insert_hostel($data)
	{
		$this->db->insert('hostels', $data);
		return $this->db->insert_id();
	}

	public function delete_hostel($id)
	{
		$this->db->where('hostel_id', $id)->delete('hostel_allocations');
		$this->db->where('hostel_id', $id)->delete('hostel_rooms');
		$this->db->where('id', $id)->delete('hostels');
		return TRUE;
	}

	// ==================== ROOMS ====================

	public function get_rooms($hostel_id = NULL)
	{
		$this->db->select('hostel_rooms.*, hostels.name as hostel_name, hostels.type as hostel_type');
		$this->db->from('hostel_rooms');
		$this->db->join('hostels', 'hostels.id = hostel_rooms.hostel_id', 'left');

		if ($hostel_id) {
			$this->db->where('hostel_rooms.hostel_id', $hostel_id);
		}

		$this->db->order_by('hostel_rooms.room_no', 'ASC');
		return $this->db->get()->result();
	}

	public function get_room_by_id($id)
	{
		return $this->db->where('id', $id)->get('hostel_rooms')->row();
	}

	public function insert_room($data)
	{
		$this->db->insert('hostel_rooms', $data);
		return $this->db->insert_id();
	}

	public function delete_room($id)
	{
		$this->db->where('room_id', $id)->delete('hostel_allocations');
		$this->db->where('id', $id)->delete('hostel_rooms');
		return TRUE;
	}

	// ==================== ALLOCATIONS ====================

	public function get_allocations($filters = [])
	{
		$this->db->select('hostel_allocations.*, 
			students.first_name as student_first_name, students.last_name as student_last_name, students.admission_no, students.roll_no,
			classes.name as class_name,
			hostels.name as hostel_name, hostels.type as hostel_type, hostels.warden_name, hostels.warden_phone,
			hostel_rooms.room_no, hostel_rooms.cost_per_bed');
		$this->db->from('hostel_allocations');
		$this->db->join('students', 'students.id = hostel_allocations.student_id', 'left');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('hostels', 'hostels.id = hostel_allocations.hostel_id', 'left');
		$this->db->join('hostel_rooms', 'hostel_rooms.id = hostel_allocations.room_id', 'left');

		if (!empty($filters['hostel_id'])) {
			$this->db->where('hostel_allocations.hostel_id', $filters['hostel_id']);
		}
		if (!empty($filters['student_id'])) {
			$this->db->where('hostel_allocations.student_id', $filters['student_id']);
		}

		$this->db->order_by('hostel_allocations.allocated_date', 'DESC');
		return $this->db->get()->result();
	}

	public function allocate_student($student_id, $hostel_id, $room_id, $bed_no)
	{
		$room = $this->get_room_by_id($room_id);
		if (!$room || $room->occupied_beds >= $room->bed_capacity) {
			return FALSE;
		}

		$this->db->trans_start();

		$data = [
			'school_id'      => 1,
			'student_id'     => $student_id,
			'hostel_id'      => $hostel_id,
			'room_id'        => $room_id,
			'bed_no'         => $bed_no ?: 'Bed 1',
			'allocated_date' => date('Y-m-d'),
			'status'         => 'active'
		];

		$this->db->insert('hostel_allocations', $data);
		$alloc_id = $this->db->insert_id();

		// Increment occupied beds
		$this->db->where('id', $room_id)->set('occupied_beds', 'occupied_beds + 1', FALSE)->update('hostel_rooms');

		$this->db->trans_complete();
		return $alloc_id;
	}

	public function vacate_student($alloc_id)
	{
		$alloc = $this->db->where('id', $alloc_id)->get('hostel_allocations')->row();
		if (!$alloc) return FALSE;

		$this->db->trans_start();

		$this->db->where('id', $alloc_id)->update('hostel_allocations', ['status' => 'vacated']);
		$this->db->where('id', $alloc->room_id)->set('occupied_beds', 'GREATEST(0, occupied_beds - 1)', FALSE)->update('hostel_rooms');

		$this->db->trans_complete();
		return TRUE;
	}

	public function get_student_hostel($student_id)
	{
		$allocs = $this->get_allocations(['student_id' => $student_id]);
		return !empty($allocs) ? $allocs[0] : NULL;
	}

	public function get_hostel_stats()
	{
		$total_hostels = $this->db->count_all('hostels');
		$total_rooms   = $this->db->count_all('hostel_rooms');
		$allocated     = $this->db->where('status', 'active')->count_all_results('hostel_allocations');

		return (object)[
			'total_hostels' => $total_hostels,
			'total_rooms'   => $total_rooms,
			'allocated'     => $allocated
		];
	}
}
