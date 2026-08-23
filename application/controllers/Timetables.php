<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Timetables extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'teacher']);

		$this->load->model('Timetable_model');
		$this->load->model('Academic_model');
		$this->load->model('Teacher_model');
	}

	/**
	 * Class Weekly Timetable View
	 */
	public function index()
	{
		$data['title'] = 'Class Timetable Management';
		$data['active_menu'] = 'timetable';

		$class_id   = $this->input->get('class_id', TRUE) ?: 1;
		$section_id = $this->input->get('section_id', TRUE);

		$data['class_id']   = $class_id;
		$data['section_id'] = $section_id;

		$data['classes']  = $this->Academic_model->get_classes();
		$data['sections'] = $class_id ? $this->Academic_model->get_sections($class_id) : [];
		$data['subjects'] = $this->Academic_model->get_subjects();
		$data['teachers'] = $this->Teacher_model->get_teachers(['status' => 'active']);

		$data['timetable'] = $this->Timetable_model->get_class_timetable($class_id, $section_id);

		$this->render('admin/timetable/index', $data);
	}

	/**
	 * Store Timetable Schedule Slot
	 */
	public function store()
	{
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');
		$this->form_validation->set_rules('subject_id', 'Subject', 'trim|required');
		$this->form_validation->set_rules('teacher_id', 'Teacher', 'trim|required');
		$this->form_validation->set_rules('day', 'Day', 'trim|required');
		$this->form_validation->set_rules('start_time', 'Start Time', 'trim|required');
		$this->form_validation->set_rules('end_time', 'End Time', 'trim|required');

		$class_id   = $this->input->post('class_id', TRUE);
		$section_id = $this->input->post('section_id', TRUE) ?: NULL;

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'All schedule fields are required.');
			redirect('timetables?class_id=' . $class_id . '&section_id=' . $section_id);
		}

		$data = [
			'school_id'        => 1,
			'academic_year_id' => 1,
			'class_id'         => $class_id,
			'section_id'       => $section_id,
			'subject_id'       => $this->input->post('subject_id', TRUE),
			'teacher_id'       => $this->input->post('teacher_id', TRUE),
			'day'              => strtolower($this->input->post('day', TRUE)),
			'start_time'       => $this->input->post('start_time', TRUE),
			'end_time'         => $this->input->post('end_time', TRUE),
			'room_no'          => $this->input->post('room_no', TRUE) ?: 'Room 101'
		];

		$this->Timetable_model->insert_entry($data);
		$this->session->set_flashdata('success', 'Timetable slot added successfully!');
		redirect('timetables?class_id=' . $class_id . '&section_id=' . $section_id);
	}

	/**
	 * Delete Timetable Slot
	 */
	public function delete($id)
	{
		$class_id   = $this->input->get('class_id', TRUE) ?: 1;
		$section_id = $this->input->get('section_id', TRUE);

		$this->Timetable_model->delete_entry($id);
		$this->session->set_flashdata('success', 'Period removed from timetable.');
		redirect('timetables?class_id=' . $class_id . '&section_id=' . $section_id);
	}
}
