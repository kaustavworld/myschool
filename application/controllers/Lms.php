<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lms extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin', 'teacher']);

		$this->load->model('Lms_model');
		$this->load->model('Academic_model');
		$this->load->model('Teacher_model');
	}

	// ==================== STUDY MATERIALS ====================

	public function materials()
	{
		$data['title'] = 'LMS Study Materials & Curriculum Notes';
		$data['active_menu'] = 'lms_materials';

		$class_id      = $this->input->get('class_id', TRUE);
		$subject_id    = $this->input->get('subject_id', TRUE);
		$material_type = $this->input->get('material_type', TRUE);
		$search        = $this->input->get('search', TRUE);

		$filters = [
			'class_id'      => $class_id,
			'subject_id'    => $subject_id,
			'material_type' => $material_type,
			'search'        => $search
		];

		$data['filters']   = $filters;
		$data['materials'] = $this->Lms_model->get_materials($filters);
		$data['classes']   = $this->Academic_model->get_classes();
		$data['subjects']  = $this->Academic_model->get_subjects();

		$this->render('admin/lms/materials', $data);
	}

	public function upload_material()
	{
		$this->form_validation->set_rules('title', 'Title', 'trim|required');
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');
		$this->form_validation->set_rules('subject_id', 'Subject', 'trim|required');
		$this->form_validation->set_rules('material_type', 'Material Type', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please fill all required material fields.');
			redirect('lms/materials');
		}

		$file_path = NULL;
		// Handle File Upload if present
		if (!empty($_FILES['material_file']['name'])) {
			$upload_dir = './uploads/materials/';
			if (!is_dir($upload_dir)) {
				mkdir($upload_dir, 0777, TRUE);
			}

			$config['upload_path']   = $upload_dir;
			$config['allowed_types'] = 'pdf|doc|docx|ppt|pptx|zip|jpg|jpeg|png';
			$config['max_size']      = 20480; // 20MB
			$config['encrypt_name']  = TRUE;

			$this->load->library('upload', $config);
			if ($this->upload->do_upload('material_file')) {
				$upload_data = $this->upload->data();
				$file_path = 'uploads/materials/' . $upload_data['file_name'];
			}
		}

		$data = [
			'school_id'     => 1,
			'class_id'      => $this->input->post('class_id', TRUE),
			'subject_id'    => $this->input->post('subject_id', TRUE),
			'title'         => $this->input->post('title', TRUE),
			'material_type' => $this->input->post('material_type', TRUE),
			'file_path'     => $file_path,
			'video_url'     => $this->input->post('video_url', TRUE) ?: NULL,
			'description'   => $this->input->post('description', TRUE),
			'uploaded_by'   => isset($this->current_user['id']) ? $this->current_user['id'] : 1
		];

		$this->Lms_model->insert_material($data);
		$this->session->set_flashdata('success', 'Study material uploaded and published to students!');
		redirect('lms/materials');
	}

	public function delete_material($id)
	{
		$this->Lms_model->delete_material($id);
		$this->session->set_flashdata('success', 'Material removed.');
		redirect('lms/materials');
	}

	// ==================== ASSIGNMENTS ====================

	public function assignments()
	{
		$data['title'] = 'Assignments & Homework Hub';
		$data['active_menu'] = 'lms_assignments';

		$class_id   = $this->input->get('class_id', TRUE);
		$subject_id = $this->input->get('subject_id', TRUE);
		$status     = $this->input->get('status', TRUE);

		$filters = [
			'class_id'   => $class_id,
			'subject_id' => $subject_id,
			'status'     => $status
		];

		$data['filters']     = $filters;
		$data['assignments'] = $this->Lms_model->get_assignments($filters);
		$data['classes']     = $this->Academic_model->get_classes();
		$data['subjects']    = $this->Academic_model->get_subjects();
		$data['teachers']    = $this->Teacher_model->get_teachers(['status' => 'active']);

		$this->render('admin/lms/assignments', $data);
	}

	public function store_assignment()
	{
		$this->form_validation->set_rules('title', 'Assignment Title', 'trim|required');
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');
		$this->form_validation->set_rules('subject_id', 'Subject', 'trim|required');
		$this->form_validation->set_rules('due_date', 'Due Date', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'All required assignment fields must be filled.');
			redirect('lms/assignments');
		}

		$data = [
			'school_id'   => 1,
			'class_id'    => $this->input->post('class_id', TRUE),
			'section_id'  => $this->input->post('section_id', TRUE) ?: NULL,
			'subject_id'  => $this->input->post('subject_id', TRUE),
			'teacher_id'  => $this->input->post('teacher_id', TRUE) ?: 1,
			'title'       => $this->input->post('title', TRUE),
			'description' => $this->input->post('description', TRUE),
			'due_date'    => $this->input->post('due_date', TRUE),
			'max_marks'   => $this->input->post('max_marks', TRUE) ?: 20,
			'status'      => 'published'
		];

		$this->Lms_model->insert_assignment($data);
		$this->session->set_flashdata('success', 'Assignment published successfully!');
		redirect('lms/assignments');
	}

	public function delete_assignment($id)
	{
		$this->Lms_model->delete_assignment($id);
		$this->session->set_flashdata('success', 'Assignment deleted.');
		redirect('lms/assignments');
	}

	// ==================== SUBMISSIONS & GRADING ====================

	public function submissions($assignment_id)
	{
		$data['title'] = 'Student Assignment Submissions & Grading';
		$data['active_menu'] = 'lms_assignments';

		$data['assignment'] = $this->Lms_model->get_assignment_by_id($assignment_id);
		if (!$data['assignment']) {
			$this->session->set_flashdata('error', 'Assignment not found.');
			redirect('lms/assignments');
		}

		$data['submissions'] = $this->Lms_model->get_submissions($assignment_id);

		$this->render('admin/lms/submissions', $data);
	}

	public function grade_submission()
	{
		$submission_id = $this->input->post('submission_id', TRUE);
		$assignment_id = $this->input->post('assignment_id', TRUE);
		$marks         = $this->input->post('marks_obtained', TRUE);
		$feedback      = $this->input->post('teacher_feedback', TRUE);
		$user_id       = isset($this->current_user['id']) ? $this->current_user['id'] : 1;

		$this->Lms_model->grade_submission($submission_id, $marks, $feedback, $user_id);
		$this->session->set_flashdata('success', 'Submission graded and marks awarded!');
		redirect('lms/submissions/' . $assignment_id);
	}
}
