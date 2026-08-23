<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Academic extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Academic_model');
		$this->load->model('School_model');
	}

	// ==================== ACADEMIC YEARS ====================

	public function years()
	{
		$this->form_validation->set_rules('year_name', 'Academic Year', 'required|trim');

		if ($this->form_validation->run() === TRUE) {
			$data = [
				'school_id'  => $this->input->post('school_id') ?: NULL,
				'year_name'  => $this->input->post('year_name', TRUE),
				'start_date' => $this->input->post('start_date'),
				'end_date'   => $this->input->post('end_date'),
				'is_current' => $this->input->post('is_current') ? 1 : 0
			];
			$this->Academic_model->insert_year($data);
			$this->session->set_flashdata('success', 'Academic session added successfully.');
			redirect('academic/years');
		}

		$data['title'] = 'Academic Years & Sessions';
		$data['active_menu'] = 'academic';
		$data['years'] = $this->Academic_model->get_academic_years();
		$data['schools'] = $this->School_model->get_active_schools();
		$this->render('superadmin/academic/years', $data);
	}

	public function set_current_year($id)
	{
		$this->Academic_model->set_current_year($id);
		$this->session->set_flashdata('success', 'Active academic year updated.');
		redirect('academic/years');
	}

	public function delete_year($id)
	{
		$this->Academic_model->delete_year($id);
		$this->session->set_flashdata('success', 'Academic year deleted.');
		redirect('academic/years');
	}

	// ==================== CLASSES & SECTIONS ====================

	public function classes()
	{
		$this->form_validation->set_rules('name', 'Class Name', 'required|trim');

		if ($this->form_validation->run() === TRUE) {
			$classData = [
				'school_id'     => $this->input->post('school_id') ?: NULL,
				'name'          => $this->input->post('name', TRUE),
				'numeric_value' => (int)$this->input->post('numeric_value')
			];
			$classId = $this->Academic_model->insert_class($classData);

			// Add default Section A
			$this->Academic_model->insert_section([
				'school_id' => $classData['school_id'],
				'class_id'  => $classId,
				'name'      => 'Section A',
				'capacity'  => 40
			]);

			$this->session->set_flashdata('success', 'Class created successfully with default Section A.');
			redirect('academic/classes');
		}

		$data['title'] = 'Classes & Sections Management';
		$data['active_menu'] = 'academic';
		$data['classes'] = $this->Academic_model->get_classes();
		$data['sections'] = $this->Academic_model->get_sections();
		$data['schools'] = $this->School_model->get_active_schools();
		$this->render('superadmin/academic/classes', $data);
	}

	public function add_section()
	{
		$this->form_validation->set_rules('class_id', 'Class', 'required');
		$this->form_validation->set_rules('name', 'Section Name', 'required|trim');

		if ($this->form_validation->run() === TRUE) {
			$data = [
				'school_id' => $this->input->post('school_id') ?: NULL,
				'class_id'  => $this->input->post('class_id'),
				'name'      => $this->input->post('name', TRUE),
				'capacity'  => (int)$this->input->post('capacity') ?: 40
			];
			$this->Academic_model->insert_section($data);
			$this->session->set_flashdata('success', 'Section added successfully.');
		}
		redirect('academic/classes');
	}

	public function delete_class($id)
	{
		$this->Academic_model->delete_class($id);
		$this->session->set_flashdata('success', 'Class and its sections deleted.');
		redirect('academic/classes');
	}

	public function delete_section($id)
	{
		$this->Academic_model->delete_section($id);
		$this->session->set_flashdata('success', 'Section deleted.');
		redirect('academic/classes');
	}

	// ==================== SUBJECTS ====================

	public function subjects()
	{
		$this->form_validation->set_rules('name', 'Subject Name', 'required|trim');
		$this->form_validation->set_rules('code', 'Subject Code', 'required|trim');

		if ($this->form_validation->run() === TRUE) {
			$data = [
				'school_id' => $this->input->post('school_id') ?: NULL,
				'class_id'  => $this->input->post('class_id') ?: NULL,
				'name'      => $this->input->post('name', TRUE),
				'code'      => strtoupper($this->input->post('code', TRUE)),
				'type'      => $this->input->post('type') ?: 'theory'
			];
			$this->Academic_model->insert_subject($data);
			$this->session->set_flashdata('success', 'Subject created successfully.');
			redirect('academic/subjects');
		}

		$data['title'] = 'Subjects & Curriculum Management';
		$data['active_menu'] = 'academic';
		$data['subjects'] = $this->Academic_model->get_subjects();
		$data['classes'] = $this->Academic_model->get_classes();
		$data['schools'] = $this->School_model->get_active_schools();
		$this->render('superadmin/academic/subjects', $data);
	}

	public function delete_subject($id)
	{
		$this->Academic_model->delete_subject($id);
		$this->session->set_flashdata('success', 'Subject deleted.');
		redirect('academic/subjects');
	}
}
