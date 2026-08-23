<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Leave_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	public function get_leave_types()
	{
		return $this->db->get('leave_types')->result();
	}

	public function get_leave_requests($filters = [])
	{
		$this->db->select('leave_requests.*, leave_types.name as leave_type_name,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name, teachers.employee_id,
			students.first_name as student_first_name, students.last_name as student_last_name, students.admission_no, students.roll_no,
			classes.name as class_name,
			users.name as reviewer_name');
		$this->db->from('leave_requests');
		$this->db->join('leave_types', 'leave_types.id = leave_requests.leave_type_id', 'left');
		$this->db->join('teachers', 'teachers.id = leave_requests.teacher_id', 'left');
		$this->db->join('students', 'students.id = leave_requests.student_id', 'left');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('users', 'users.id = leave_requests.action_by', 'left');

		if (!empty($filters['status'])) {
			$this->db->where('leave_requests.status', $filters['status']);
		}
		if (!empty($filters['user_type'])) {
			$this->db->where('leave_requests.user_type', $filters['user_type']);
		}
		if (!empty($filters['teacher_id'])) {
			$this->db->where('leave_requests.teacher_id', $filters['teacher_id']);
		}
		if (!empty($filters['student_id'])) {
			$this->db->where('leave_requests.student_id', $filters['student_id']);
		}

		$this->db->order_by('leave_requests.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function get_request_by_id($id)
	{
		$this->db->select('leave_requests.*, leave_types.name as leave_type_name,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name,
			students.first_name as student_first_name, students.last_name as student_last_name,
			classes.name as class_name');
		$this->db->from('leave_requests');
		$this->db->join('leave_types', 'leave_types.id = leave_requests.leave_type_id', 'left');
		$this->db->join('teachers', 'teachers.id = leave_requests.teacher_id', 'left');
		$this->db->join('students', 'students.id = leave_requests.student_id', 'left');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->where('leave_requests.id', $id);
		return $this->db->get()->row();
	}

	public function apply_leave($data)
	{
		$this->db->insert('leave_requests', $data);
		return $this->db->insert_id();
	}

	public function action_leave($request_id, $status, $action_by, $remarks = NULL)
	{
		$data = [
			'status'         => $status,
			'action_by'      => $action_by,
			'action_remarks' => $remarks
		];
		$this->db->where('id', $request_id);
		return $this->db->update('leave_requests', $data);
	}

	public function get_leave_stats()
	{
		$pending  = $this->db->where('status', 'pending')->count_all_results('leave_requests');
		$approved = $this->db->where('status', 'approved')->count_all_results('leave_requests');
		$rejected = $this->db->where('status', 'rejected')->count_all_results('leave_requests');

		return (object)[
			'pending'  => $pending,
			'approved' => $approved,
			'rejected' => $rejected,
			'total'    => $pending + $approved + $rejected
		];
	}
}
