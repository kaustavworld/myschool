<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Student_model');
		$this->load->model('Academic_model');
		$this->load->model('School_model');
		$this->load->model('User_model');
		$this->load->model('Parent_model');
	}

	/**
	 * Student Directory & Listing
	 */
	public function index()
	{
		$data['title'] = 'Student Directory';
		$data['active_menu'] = 'students';

		$school_id = $this->input->get('school_id', TRUE);
		$class_id  = $this->input->get('class_id', TRUE);
		$section_id = $this->input->get('section_id', TRUE);
		$status    = $this->input->get('status', TRUE);
		$gender    = $this->input->get('gender', TRUE);
		$search    = $this->input->get('search', TRUE);

		$filters = [
			'school_id'  => $school_id,
			'class_id'   => $class_id,
			'section_id' => $section_id,
			'status'     => $status,
			'gender'     => $gender,
			'search'     => $search,
		];

		$data['filters'] = $filters;
		$data['students'] = $this->Student_model->get_students($filters);
		$data['schools'] = $this->School_model->get_all();
		$data['classes'] = $this->Academic_model->get_classes($school_id);
		$data['sections'] = $class_id ? $this->Academic_model->get_sections($class_id) : [];

		// Metric counts
		$data['total_students'] = $this->Student_model->count_all();
		$data['active_students'] = $this->Student_model->count_by_status('active');
		$data['inactive_students'] = $this->Student_model->count_by_status('inactive');

		$this->render('admin/students/index', $data);
	}

	/**
	 * Student Admission Form
	 */
	public function create()
	{
		$data['title'] = 'New Student Admission';
		$data['active_menu'] = 'students';

		$data['schools'] = $this->School_model->get_all();
		$data['classes'] = $this->Academic_model->get_classes();
		$data['academic_years'] = $this->Academic_model->get_academic_years();
		$data['current_year'] = $this->Academic_model->get_current_year();
		$data['suggested_admission_no'] = $this->Student_model->generate_admission_no();

		$this->render('admin/students/create', $data);
	}

	/**
	 * Process Student Admission
	 */
	public function store()
	{
		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
		$this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
		$this->form_validation->set_rules('admission_no', 'Admission Number', 'trim|required|is_unique[students.admission_no]');
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');
		$this->form_validation->set_rules('guardian_name', 'Guardian / Parent Name', 'trim|required');
		$this->form_validation->set_rules('guardian_phone', 'Guardian Phone', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->create();
			return;
		}

		$school_id = $this->input->post('school_id', TRUE) ?: 1;
		$academic_year_id = $this->input->post('academic_year_id', TRUE);
		if (!$academic_year_id) {
			$curr = $this->Academic_model->get_current_year($school_id);
			$academic_year_id = $curr ? $curr->id : NULL;
		}

		// 1. Create or Find Parent Record
		$parent_email = $this->input->post('guardian_email', TRUE);
		$parent_user_id = NULL;

		// Create user login for parent if email provided
		if ($parent_email && $this->input->post('create_parent_account')) {
			$existing_user = $this->User_model->get_by_email($parent_email);
			if (!$existing_user) {
				$parent_user_id = $this->User_model->insert_user([
					'school_id' => $school_id,
					'role_id'   => 5, // Parent
					'name'      => $this->input->post('guardian_name', TRUE),
					'email'     => $parent_email,
					'phone'     => $this->input->post('guardian_phone', TRUE),
					'password'  => '12345678',
					'role'      => 'parent',
					'status'    => 'active',
					'avatar'    => 'assets/images/avatars/avatar-6.png'
				]);
			} else {
				$parent_user_id = $existing_user->id;
			}
		}

		$parent_data = [
			'school_id'         => $school_id,
			'user_id'           => $parent_user_id,
			'father_name'       => $this->input->post('father_name', TRUE) ?: $this->input->post('guardian_name', TRUE),
			'father_phone'      => $this->input->post('father_phone', TRUE) ?: $this->input->post('guardian_phone', TRUE),
			'father_occupation' => $this->input->post('father_occupation', TRUE),
			'mother_name'       => $this->input->post('mother_name', TRUE),
			'mother_phone'      => $this->input->post('mother_phone', TRUE),
			'mother_occupation' => $this->input->post('mother_occupation', TRUE),
			'guardian_name'     => $this->input->post('guardian_name', TRUE),
			'guardian_relation' => $this->input->post('guardian_relation', TRUE) ?: 'Father',
			'guardian_phone'    => $this->input->post('guardian_phone', TRUE),
			'guardian_email'    => $parent_email,
			'guardian_address'  => $this->input->post('address', TRUE),
		];
		$parent_id = $this->Parent_model->insert($parent_data);

		// 2. Create Student User Account if requested
		$student_email = $this->input->post('email', TRUE);
		$student_user_id = NULL;

		if ($student_email && $this->input->post('create_student_account')) {
			$existing_user = $this->User_model->get_by_email($student_email);
			if (!$existing_user) {
				$student_user_id = $this->User_model->insert_user([
					'school_id' => $school_id,
					'role_id'   => 4, // Student
					'name'      => $this->input->post('first_name', TRUE) . ' ' . $this->input->post('last_name', TRUE),
					'email'     => $student_email,
					'phone'     => $this->input->post('phone', TRUE),
					'password'  => '12345678',
					'role'      => 'student',
					'status'    => 'active',
					'avatar'    => 'assets/images/avatars/avatar-4.png'
				]);
			} else {
				$student_user_id = $existing_user->id;
			}
		}

		// Random default avatar based on gender
		$gender = $this->input->post('gender', TRUE) ?: 'male';
		$avatar = ($gender == 'female') ? 'assets/images/avatars/avatar-5.png' : 'assets/images/avatars/avatar-4.png';

		// 3. Create Student Profile Record
		$student_data = [
			'school_id'                  => $school_id,
			'user_id'                    => $student_user_id,
			'parent_id'                  => $parent_id,
			'academic_year_id'           => $academic_year_id,
			'class_id'                   => $this->input->post('class_id', TRUE),
			'section_id'                 => $this->input->post('section_id', TRUE) ?: NULL,
			'admission_no'               => $this->input->post('admission_no', TRUE),
			'roll_no'                    => $this->input->post('roll_no', TRUE),
			'first_name'                 => $this->input->post('first_name', TRUE),
			'last_name'                  => $this->input->post('last_name', TRUE),
			'gender'                     => $gender,
			'dob'                        => $this->input->post('dob', TRUE) ?: NULL,
			'blood_group'                => $this->input->post('blood_group', TRUE),
			'religion'                   => $this->input->post('religion', TRUE),
			'caste'                      => $this->input->post('caste', TRUE),
			'email'                      => $student_email,
			'phone'                      => $this->input->post('phone', TRUE),
			'address'                    => $this->input->post('address', TRUE),
			'city'                       => $this->input->post('city', TRUE),
			'state'                      => $this->input->post('state', TRUE),
			'zip_code'                   => $this->input->post('zip_code', TRUE),
			'admission_date'             => $this->input->post('admission_date', TRUE) ?: date('Y-m-d'),
			'photo'                      => $avatar,
			'emergency_contact_name'     => $this->input->post('emergency_contact_name', TRUE) ?: $this->input->post('guardian_name', TRUE),
			'emergency_contact_phone'    => $this->input->post('emergency_contact_phone', TRUE) ?: $this->input->post('guardian_phone', TRUE),
			'emergency_contact_relation' => $this->input->post('emergency_contact_relation', TRUE) ?: 'Father',
			'previous_school'            => $this->input->post('previous_school', TRUE),
			'status'                     => $this->input->post('status', TRUE) ?: 'active'
		];

		$student_id = $this->Student_model->insert($student_data);

		$this->session->set_flashdata('success', 'Student admitted successfully! Admission No: ' . $student_data['admission_no']);
		redirect('students/profile/' . $student_id);
	}

	/**
	 * Comprehensive Student Profile View
	 */
	public function profile($id)
	{
		$student = $this->Student_model->get_by_id($id);
		if (!$student) {
			$this->session->set_flashdata('error', 'Student not found.');
			redirect('students');
		}

		$data['title'] = 'Student Profile - ' . $student->first_name . ' ' . $student->last_name;
		$data['active_menu'] = 'students';
		$data['student'] = $student;
		$data['subjects'] = $student->class_id ? $this->Academic_model->get_subjects($student->school_id) : [];

		$this->render('admin/students/profile', $data);
	}

	/**
	 * Edit Student Details
	 */
	public function edit($id)
	{
		$student = $this->Student_model->get_by_id($id);
		if (!$student) {
			$this->session->set_flashdata('error', 'Student not found.');
			redirect('students');
		}

		$data['title'] = 'Edit Student - ' . $student->first_name . ' ' . $student->last_name;
		$data['active_menu'] = 'students';
		$data['student'] = $student;
		$data['schools'] = $this->School_model->get_all();
		$data['classes'] = $this->Academic_model->get_classes($student->school_id);
		$data['sections'] = $this->Academic_model->get_sections($student->class_id);
		$data['academic_years'] = $this->Academic_model->get_academic_years($student->school_id);

		$this->render('admin/students/edit', $data);
	}

	/**
	 * Update Student Details
	 */
	public function update($id)
	{
		$student = $this->Student_model->get_by_id($id);
		if (!$student) {
			$this->session->set_flashdata('error', 'Student not found.');
			redirect('students');
		}

		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required');
		$this->form_validation->set_rules('last_name', 'Last Name', 'trim|required');
		$this->form_validation->set_rules('class_id', 'Class', 'trim|required');

		if ($this->form_validation->run() === FALSE) {
			$this->edit($id);
			return;
		}

		$student_data = [
			'class_id'                   => $this->input->post('class_id', TRUE),
			'section_id'                 => $this->input->post('section_id', TRUE) ?: NULL,
			'academic_year_id'           => $this->input->post('academic_year_id', TRUE),
			'roll_no'                    => $this->input->post('roll_no', TRUE),
			'first_name'                 => $this->input->post('first_name', TRUE),
			'last_name'                  => $this->input->post('last_name', TRUE),
			'gender'                     => $this->input->post('gender', TRUE),
			'dob'                        => $this->input->post('dob', TRUE) ?: NULL,
			'blood_group'                => $this->input->post('blood_group', TRUE),
			'religion'                   => $this->input->post('religion', TRUE),
			'caste'                      => $this->input->post('caste', TRUE),
			'email'                      => $this->input->post('email', TRUE),
			'phone'                      => $this->input->post('phone', TRUE),
			'address'                    => $this->input->post('address', TRUE),
			'city'                       => $this->input->post('city', TRUE),
			'state'                      => $this->input->post('state', TRUE),
			'zip_code'                   => $this->input->post('zip_code', TRUE),
			'admission_date'             => $this->input->post('admission_date', TRUE),
			'emergency_contact_name'     => $this->input->post('emergency_contact_name', TRUE),
			'emergency_contact_phone'    => $this->input->post('emergency_contact_phone', TRUE),
			'emergency_contact_relation' => $this->input->post('emergency_contact_relation', TRUE),
			'previous_school'            => $this->input->post('previous_school', TRUE),
			'status'                     => $this->input->post('status', TRUE) ?: 'active'
		];

		$this->Student_model->update($id, $student_data);

		// Update Parent details if parent record exists
		if ($student->parent_id) {
			$parent_data = [
				'father_name'       => $this->input->post('father_name', TRUE),
				'father_phone'      => $this->input->post('father_phone', TRUE),
				'father_occupation' => $this->input->post('father_occupation', TRUE),
				'mother_name'       => $this->input->post('mother_name', TRUE),
				'mother_phone'      => $this->input->post('mother_phone', TRUE),
				'guardian_name'     => $this->input->post('guardian_name', TRUE),
				'guardian_phone'    => $this->input->post('guardian_phone', TRUE),
				'guardian_relation' => $this->input->post('guardian_relation', TRUE),
				'guardian_email'    => $this->input->post('guardian_email', TRUE),
			];
			$this->Parent_model->update($student->parent_id, $parent_data);
		}

		$this->session->set_flashdata('success', 'Student profile updated successfully.');
		redirect('students/profile/' . $id);
	}

	/**
	 * Delete Student
	 */
	public function delete($id)
	{
		$this->Student_model->delete($id);
		$this->session->set_flashdata('success', 'Student record deleted successfully.');
		redirect('students');
	}

	// ==================== ADMISSION APPLICATION WORKFLOW ====================

	/**
	 * Admission Applications List
	 */
	public function applications()
	{
		$data['title'] = 'Admission Applications';
		$data['active_menu'] = 'admissions';

		$status = $this->input->get('status', TRUE);
		$class_id = $this->input->get('class_id', TRUE);
		$search = $this->input->get('search', TRUE);

		$filters = [
			'status'   => $status,
			'class_id' => $class_id,
			'search'   => $search
		];

		$data['filters'] = $filters;
		$data['applications'] = $this->Student_model->get_applications($filters);
		$data['classes'] = $this->Academic_model->get_classes();

		$this->render('admin/students/applications', $data);
	}

	/**
	 * Review Application Modal / Action
	 */
	public function update_application_status($id)
	{
		$status = $this->input->post('status', TRUE);
		$notes  = $this->input->post('notes', TRUE);

		$this->Student_model->update_application($id, [
			'status' => $status,
			'notes'  => $notes
		]);

		$this->session->set_flashdata('success', 'Application status updated to ' . ucfirst(str_replace('_', ' ', $status)));
		redirect('students/applications');
	}

	/**
	 * Convert Approved Application to Enrolled Student
	 */
	public function enroll_applicant($id)
	{
		$app = $this->Student_model->get_application_by_id($id);
		if (!$app) {
			$this->session->set_flashdata('error', 'Application not found.');
			redirect('students/applications');
		}

		$class_id   = $this->input->post('class_id', TRUE) ?: $app->applying_class_id;
		$section_id = $this->input->post('section_id', TRUE) ?: NULL;
		$roll_no    = $this->input->post('roll_no', TRUE) ?: '10' . rand(10, 99);
		$admission_no = $this->Student_model->generate_admission_no($app->school_id ?: 1);

		// 1. Create Parent record
		$parent_id = $this->Parent_model->insert([
			'school_id'         => $app->school_id ?: 1,
			'father_name'       => $app->parent_name,
			'father_phone'      => $app->parent_phone,
			'guardian_name'     => $app->parent_name,
			'guardian_relation' => $app->parent_relation ?: 'Father',
			'guardian_phone'    => $app->parent_phone,
			'guardian_email'    => $app->parent_email,
			'guardian_address'  => $app->address
		]);

		// 2. Create Student record
		$student_id = $this->Student_model->insert([
			'school_id'        => $app->school_id ?: 1,
			'parent_id'        => $parent_id,
			'academic_year_id' => $app->academic_year_id ?: 1,
			'class_id'         => $class_id,
			'section_id'       => $section_id,
			'admission_no'     => $admission_no,
			'roll_no'          => $roll_no,
			'first_name'       => $app->student_first_name,
			'last_name'        => $app->student_last_name,
			'gender'           => $app->gender ?: 'male',
			'dob'              => $app->dob,
			'blood_group'      => $app->blood_group,
			'admission_date'   => date('Y-m-d'),
			'status'           => 'active',
			'photo'            => ($app->gender == 'female') ? 'assets/images/avatars/avatar-5.png' : 'assets/images/avatars/avatar-4.png'
		]);

		// 3. Mark Application as Enrolled
		$this->Student_model->update_application($id, [
			'status' => 'enrolled',
			'notes'  => 'Enrolled successfully with Admission No: ' . $admission_no
		]);

		$this->session->set_flashdata('success', 'Applicant enrolled successfully as Student! Assigned Admission No: ' . $admission_no);
		redirect('students/profile/' . $student_id);
	}

	/**
	 * AJAX helper to get sections by class
	 */
	public function ajax_sections($class_id)
	{
		$sections = $this->Academic_model->get_sections($class_id);
		header('Content-Type: application/json');
		echo json_encode($sections);
	}
}
