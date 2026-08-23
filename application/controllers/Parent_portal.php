<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parent_portal extends MY_Controller {

	protected $parent_record = null;

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['parent', 'super_admin', 'school_admin']);

		$this->load->model('Parent_model');
		$this->load->model('Student_model');
		$this->load->model('Academic_model');

		$this->parent_record = $this->Parent_model->get_by_user_id($this->current_user['id']);
		// Fallback for super admin demo preview
		if (!$this->parent_record) {
			$parents = $this->Parent_model->get_parents();
			if (!empty($parents)) {
				$this->parent_record = $parents[0];
			}
		}
	}

	public function index()
	{
		$this->dashboard();
	}

	public function dashboard()
	{
		$data['title'] = 'Parent / Guardian Portal';
		$data['active_menu'] = 'parent_dashboard';
		$data['parent'] = $this->parent_record;

		$parent_id = $this->parent_record ? $this->parent_record->id : 1;
		$data['children'] = $this->Parent_model->get_children($parent_id);

		// If no child found in relationship, fallback to demo student
		if (empty($data['children'])) {
			$data['children'] = $this->Student_model->get_students(['limit' => 2]);
		}

		$data['selected_child'] = !empty($data['children']) ? $data['children'][0] : null;

		$this->render('parent/dashboard', $data);
	}

	public function child_profile($student_id)
	{
		$data['title'] = 'Child Profile & Performance';
		$data['active_menu'] = 'parent_children';
		$data['parent'] = $this->parent_record;
		$data['student'] = $this->Student_model->get_by_id($student_id);

		if (!$data['student']) {
			$this->session->set_flashdata('error', 'Student record not found.');
			redirect('parent/dashboard');
		}

		$this->render('parent/child_profile', $data);
	}
}
