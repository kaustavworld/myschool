<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->require_role(['super_admin', 'school_admin']);

		$this->load->model('Report_model');
		$this->load->model('Student_model');
		$this->load->model('Fee_model');
		$this->load->model('Attendance_model');
	}

	/**
	 * Executive Analytics & Reports Dashboard
	 */
	public function index()
	{
		$data['title'] = 'Comprehensive Reports & Institutional Analytics';
		$data['active_menu'] = 'reports';

		$data['demographics'] = $this->Report_model->get_student_demographics();
		$data['attendance']   = $this->Report_model->get_attendance_analytics();
		$data['academics']    = $this->Report_model->get_academic_analytics();
		$data['finance']      = $this->Report_model->get_financial_analytics();

		$this->render('admin/reports/index', $data);
	}

	public function students()
	{
		$data['title'] = 'Student Enrollment & Demographic Report';
		$data['active_menu'] = 'reports_students';

		$data['demographics'] = $this->Report_model->get_student_demographics();
		$data['students']     = $this->Student_model->get_students();

		$this->render('admin/reports/students', $data);
	}

	public function finance()
	{
		$data['title'] = 'Institutional Financial Revenue Report';
		$data['active_menu'] = 'reports_finance';

		$data['finance']  = $this->Report_model->get_financial_analytics();
		$data['summary']  = $this->Fee_model->get_financial_summary();
		$data['invoices'] = $this->Fee_model->get_invoices();

		$this->render('admin/reports/finance', $data);
	}
}
