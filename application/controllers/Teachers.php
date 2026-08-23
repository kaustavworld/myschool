<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teachers extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Teacher_model');
		$this->load->model('Academic_model');
		$this->load->model('School_model');
		$this->load->model('User_model');
	}

	/**
	 * Teacher Directory & Listing
	 */
	public function index()
	{
		$data['title'] = 'Teacher Directory';
		$data['active_menu'] = 'teachers';

		$school_id = $this->input->get('school_id', TRUE);
		$status    = $this->input->get('status', TRUE);
		$gender    = $this->input->get('gender', TRUE);
		$search    = $this->input->get('search', TRUE);

		$filters = [
			'school_id' => $school_id,
			'status'    => $status,
			'gender'    => $gender,
			'search'    => $search,
		];

		$data['filters'] = $filters;
		$data['teachers'] = $this->Teacher_model->get_teachers($filters);
		$data['schools'] = $this->School_model->get_all();

		// Metric counts
		$data['total_teachers'] = $this->Teacher_model->count_all();

		$this->render('admin/teachers/index', $data);
	}

	/**
	 * Add Teacher Form
	 */
	public function create()
	{
		$data['title'] = 'Add New Teacher';
		$data['active_menu'] = 'teachers';

		$data['schools'] = $this->School_model->get_all();
		$data['suggested_employee_id'] = $this->Teacher_model->generate_employee_id();

		$this->render('admin/teachers/create', $data);
	}

	/**
	 * Save New Teacher
	 */
	public function store()
	{
		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
		$this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
		$this->form_validation->set_rules('employee_id', 'Employee ID', 'trim|required|is_unique[teachers.employee_id]');
		$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|is_unique[users.email]');

		if ($this->form_validation->run() === FALSE) {
			$this->create();
			return;
		}

		$school_id = $this->input->post('school_id', TRUE) ?: 1;
		$email     = $this->input->post('email', TRUE);
		$gender    = $this->input->post('gender', TRUE) ?: 'male';
		$avatar    = ($gender == 'female') ? 'assets/images/avatars/avatar-3.png' : 'assets/images/avatars/avatar-2.png';

		// 1. Create User Login Account
		$user_id = $this->User_model->insert_user([
			'school_id' => $school_id,
			'role_id'   => 3, // Teacher
			'name'      => $this->input->post('first_name', TRUE) . ' ' . $this->input->post('last_name', TRUE),
			'email'     => $email,
			'phone'     => $this->input->post('phone', TRUE),
			'password'  => '12345678',
			'role'      => 'teacher',
			'status'    => 'active',
			'avatar'    => $avatar,
			'gender'    => $gender,
			'dob'       => $this->input->post('dob', TRUE) ?: NULL,
			'address'   => $this->input->post('address', TRUE),
		]);

		// 2. Create Teacher Profile
		$teacher_data = [
			'user_id'           => $user_id,
			'school_id'         => $school_id,
			'employee_id'       => $this->input->post('employee_id', TRUE),
			'first_name'        => $this->input->post('first_name', TRUE),
			'last_name'         => $this->input->post('last_name', TRUE),
			'designation'       => $this->input->post('designation', TRUE) ?: 'Teacher',
			'qualification'     => $this->input->post('qualification', TRUE),
			'experience_years'  => $this->input->post('experience_years', TRUE),
			'specialization'    => $this->input->post('specialization', TRUE),
			'joining_date'      => $this->input->post('joining_date', TRUE) ?: date('Y-m-d'),
			'gender'            => $gender,
			'dob'               => $this->input->post('dob', TRUE) ?: NULL,
			'blood_group'       => $this->input->post('blood_group', TRUE),
			'email'             => $email,
			'phone'             => $this->input->post('phone', TRUE),
			'address'           => $this->input->post('address', TRUE),
			'emergency_contact' => $this->input->post('emergency_contact', TRUE),
			'salary'            => $this->input->post('salary', TRUE) ?: 0.00,
			'photo'             => $avatar,
			'status'            => $this->input->post('status', TRUE) ?: 'active'
		];

		$teacher_id = $this->Teacher_model->insert($teacher_data);

		$this->session->set_flashdata('success', 'Teacher profile created successfully! Employee ID: ' . $teacher_data['employee_id']);
		redirect('teachers/profile/' . $teacher_id);
	}

	/**
	 * Comprehensive Teacher Profile View
	 */
	public function profile($id)
	{
		$teacher = $this->Teacher_model->get_by_id($id);
		if (!$teacher) {
			$this->session->set_flashdata('error', 'Teacher not found.');
			redirect('teachers');
		}

		$data['title'] = 'Teacher Profile - ' . $teacher->first_name . ' ' . $teacher->last_name;
		$data['active_menu'] = 'teachers';
		$data['teacher'] = $teacher;
		$data['allocations'] = $this->Teacher_model->get_allocations(['teacher_id' => $id]);
		$data['classes'] = $this->Teacher_model->get_teacher_classes($id);

		$this->render('admin/teachers/profile', $data);
	}

	/**
	 * Edit Teacher Details
	 */
	public function edit($id)
	{
		$teacher = $this->Teacher_model->get_by_id($id);
		if (!$teacher) {
			$this->session->set_flashdata('error', 'Teacher not found.');
			redirect('teachers');
		}

		$data['title'] = 'Edit Teacher - ' . $teacher->first_name . ' ' . $teacher->last_name;
		$data['active_menu'] = 'teachers';
		$data['teacher'] = $teacher;
		$data['schools'] = $this->School_model->get_all();

		$this->render('admin/teachers/edit', $data);
	}

	/**
	 * Update Teacher Details
	 */
	public function update($id)
	{
		$teacher = $this->Teacher_model->get_by_id($id);
		if (!$teacher) {
			$this->session->set_flashdata('error', 'Teacher not found.');
			redirect('teachers');
		}

		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
		$this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->edit($id);
			return;
		}

		$teacher_data = [
			'first_name'        => $this->input->post('first_name', TRUE),
			'last_name'         => $this->input->post('last_name', TRUE),
			'designation'       => $this->input->post('designation', TRUE),
			'qualification'     => $this->input->post('qualification', TRUE),
			'experience_years'  => $this->input->post('experience_years', TRUE),
			'specialization'    => $this->input->post('specialization', TRUE),
			'joining_date'      => $this->input->post('joining_date', TRUE),
			'gender'            => $this->input->post('gender', TRUE),
			'dob'               => $this->input->post('dob', TRUE) ?: NULL,
			'blood_group'       => $this->input->post('blood_group', TRUE),
			'phone'             => $this->input->post('phone', TRUE),
			'address'           => $this->input->post('address', TRUE),
			'emergency_contact' => $this->input->post('emergency_contact', TRUE),
			'salary'            => $this->input->post('salary', TRUE) ?: 0.00,
			'status'            => $this->input->post('status', TRUE) ?: 'active'
		];

		$this->Teacher_model->update($id, $teacher_data);

		// Update linked User name if exists
		if ($teacher->user_id) {
			$this->User_model->update_user($teacher->user_id, [
				'name'  => $teacher_data['first_name'] . ' ' . $teacher_data['last_name'],
				'phone' => $teacher_data['phone']
			]);
		}

		$this->session->set_flashdata('success', 'Teacher details updated successfully.');
		redirect('teachers/profile/' . $id);
	}

	/**
	 * Delete Teacher
	 */
	public function delete($id)
	{
		$this->Teacher_model->delete($id);
		$this->session->set_flashdata('success', 'Teacher profile deleted successfully.');
		redirect('teachers');
	}

	// ==================== ACADEMIC ALLOCATIONS (teacher_subjects) ====================

	/**
	 * Manage Academic Allocations (Teacher -> Class -> Section -> Subject)
	 */
	public function allocations()
	{
		$data['title'] = 'Academic Allocations (Teacher & Subject Mapping)';
		$data['active_menu'] = 'allocations';

		$teacher_id = $this->input->get('teacher_id', TRUE);
		$class_id   = $this->input->get('class_id', TRUE);
		$subject_id = $this->input->get('subject_id', TRUE);

		$filters = [
			'teacher_id' => $teacher_id,
			'class_id'   => $class_id,
			'subject_id' => $subject_id,
		];

		$data['filters'] = $filters;
		$data['allocations'] = $this->Teacher_model->get_allocations($filters);
		$data['teachers'] = $this->Teacher_model->get_teachers(['status' => 'active']);
		$data['classes'] = $this->Academic_model->get_classes();
		$data['subjects'] = $this->Academic_model->get_subjects();
		$data['academic_years'] = $this->Academic_model->get_academic_years();

		$this->render('admin/teachers/allocations', $data);
	}

	/**
	 * Assign Subject to Teacher
	 */
	public function assign_allocation()
	{
		$this->form_validation->set_rules('teacher_id', 'Teacher', 'trim|required');
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');
		$this->form_validation->set_rules('subject_id', 'Subject', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('error', 'Please select Teacher, Class, and Subject.');
			redirect('teachers/allocations');
		}

		$teacher_id = $this->input->post('teacher_id', TRUE);
		$class_id   = $this->input->post('class_id', TRUE);
		$section_id = $this->input->post('section_id', TRUE) ?: NULL;
		$subject_id = $this->input->post('subject_id', TRUE);
		$academic_year_id = $this->input->post('academic_year_id', TRUE) ?: 1;

		if ($this->Teacher_model->allocation_exists($teacher_id, $class_id, $section_id, $subject_id)) {
			$this->session->set_flashdata('error', 'This allocation already exists.');
			redirect('teachers/allocations');
		}

		$this->Teacher_model->assign_allocation([
			'school_id'        => 1,
			'teacher_id'       => $teacher_id,
			'class_id'         => $class_id,
			'section_id'       => $section_id,
			'subject_id'       => $subject_id,
			'academic_year_id' => $academic_year_id
		]);

		$this->session->set_flashdata('success', 'Subject allocated to Teacher successfully!');
		redirect('teachers/allocations');
	}

	/**
	 * Delete Allocation
	 */
	public function delete_allocation($id)
	{
		$this->Teacher_model->delete_allocation($id);
		$this->session->set_flashdata('success', 'Allocation removed successfully.');
		redirect('teachers/allocations');
	}
}
