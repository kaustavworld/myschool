<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Certificate_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	public function get_certificates($filters = [])
	{
		$this->db->select('certificates.*, 
			students.first_name as student_first_name, students.last_name as student_last_name, 
			students.admission_no, students.roll_no, students.dob, students.gender,
			classes.name as class_name, sections.name as section_name,
			parents.father_name, parents.mother_name');
		$this->db->from('certificates');
		$this->db->join('students', 'students.id = certificates.student_id', 'left');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('parents', 'parents.id = students.parent_id', 'left');

		if (!empty($filters['certificate_type'])) {
			$this->db->where('certificates.certificate_type', $filters['certificate_type']);
		}
		if (!empty($filters['student_id'])) {
			$this->db->where('certificates.student_id', $filters['student_id']);
		}

		$this->db->order_by('certificates.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function get_certificate_by_id($id)
	{
		$this->db->select('certificates.*, 
			students.first_name as student_first_name, students.last_name as student_last_name, 
			students.admission_no, students.roll_no, students.dob, students.gender, students.admission_date,
			classes.name as class_name, sections.name as section_name,
			parents.father_name, parents.mother_name, parents.phone as parent_phone,
			academic_years.name as academic_year_name');
		$this->db->from('certificates');
		$this->db->join('students', 'students.id = certificates.student_id', 'left');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('parents', 'parents.id = students.parent_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = certificates.academic_year_id', 'left');
		$this->db->where('certificates.id', $id);
		return $this->db->get()->row();
	}

	public function generate_certificate($data)
	{
		if (empty($data['certificate_no'])) {
			$data['certificate_no'] = 'CERT-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
		}
		$this->db->insert('certificates', $data);
		return $this->db->insert_id();
	}

	public function delete_certificate($id)
	{
		$this->db->where('id', $id)->delete('certificates');
		return TRUE;
	}

	public function get_student_certificates($student_id)
	{
		return $this->get_certificates(['student_id' => $student_id]);
	}
}
