<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fee_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	// ==================== FEE TYPES & STRUCTURES ====================

	public function get_fee_types()
	{
		return $this->db->order_by('name', 'ASC')->get('fee_types')->result();
	}

	public function insert_fee_type($data)
	{
		$this->db->insert('fee_types', $data);
		return $this->db->insert_id();
	}

	public function get_fee_structures($class_id = NULL)
	{
		$this->db->select('fee_structures.*, classes.name as class_name, fee_types.name as fee_type_name, fee_types.code as fee_type_code');
		$this->db->from('fee_structures');
		$this->db->join('classes', 'classes.id = fee_structures.class_id', 'left');
		$this->db->join('fee_types', 'fee_types.id = fee_structures.fee_type_id', 'left');

		if ($class_id) {
			$this->db->where('fee_structures.class_id', $class_id);
		}

		$this->db->order_by('classes.name', 'ASC');
		return $this->db->get()->result();
	}

	public function insert_fee_structure($data)
	{
		$this->db->insert('fee_structures', $data);
		return $this->db->insert_id();
	}

	public function delete_fee_structure($id)
	{
		$this->db->where('id', $id);
		return $this->db->delete('fee_structures');
	}

	// ==================== INVOICES ====================

	public function get_invoices($filters = [])
	{
		$this->db->select('fee_invoices.*, students.first_name as student_first_name, students.last_name as student_last_name, 
			students.roll_no, students.admission_no, students.phone as student_phone,
			classes.name as class_name');
		$this->db->from('fee_invoices');
		$this->db->join('students', 'students.id = fee_invoices.student_id', 'left');
		$this->db->join('classes', 'classes.id = fee_invoices.class_id', 'left');

		if (!empty($filters['class_id'])) {
			$this->db->where('fee_invoices.class_id', $filters['class_id']);
		}
		if (!empty($filters['status'])) {
			$this->db->where('fee_invoices.status', $filters['status']);
		}
		if (!empty($filters['student_id'])) {
			$this->db->where('fee_invoices.student_id', $filters['student_id']);
		}
		if (!empty($filters['search'])) {
			$this->db->group_start();
			$this->db->like('fee_invoices.invoice_no', $filters['search']);
			$this->db->or_like('students.first_name', $filters['search']);
			$this->db->or_like('students.last_name', $filters['search']);
			$this->db->or_like('students.admission_no', $filters['search']);
			$this->db->group_end();
		}

		$this->db->order_by('fee_invoices.created_at', 'DESC');
		return $this->db->get()->result();
	}

	public function get_invoice_by_id($id)
	{
		$this->db->select('fee_invoices.*, students.first_name as student_first_name, students.last_name as student_last_name, 
			students.roll_no, students.admission_no, students.phone as student_phone, students.photo as student_photo,
			classes.name as class_name, academic_years.year_name,
			parents.father_name, parents.guardian_name, parents.guardian_phone');
		$this->db->from('fee_invoices');
		$this->db->join('students', 'students.id = fee_invoices.student_id', 'left');
		$this->db->join('classes', 'classes.id = fee_invoices.class_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = fee_invoices.academic_year_id', 'left');
		$this->db->join('parents', 'parents.id = students.parent_id', 'left');
		$this->db->where('fee_invoices.id', $id);
		return $this->db->get()->row();
	}

	public function generate_invoice($data)
	{
		if (empty($data['invoice_no'])) {
			$data['invoice_no'] = 'INV-' . date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
		}
		$this->db->insert('fee_invoices', $data);
		return $this->db->insert_id();
	}

	public function delete_invoice($id)
	{
		$this->db->where('invoice_id', $id)->delete('fee_payments');
		$this->db->where('id', $id)->delete('fee_invoices');
		return TRUE;
	}

	// ==================== PAYMENTS & RECEIPTS ====================

	public function record_payment($invoice_id, $amount, $method = 'cash', $txn_id = NULL, $notes = NULL, $received_by = 1)
	{
		$invoice = $this->get_invoice_by_id($invoice_id);
		if (!$invoice) return FALSE;

		$this->db->trans_start();

		$payment_no = 'REC-' . date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
		$payment_data = [
			'invoice_id'     => $invoice_id,
			'payment_no'     => $payment_no,
			'student_id'     => $invoice->student_id,
			'amount'         => $amount,
			'payment_method' => $method,
			'transaction_id' => $txn_id,
			'payment_date'   => date('Y-m-d H:i:s'),
			'notes'          => $notes,
			'received_by'    => $received_by
		];
		$this->db->insert('fee_payments', $payment_data);
		$payment_id = $this->db->insert_id();

		// Update Invoice balance & status
		$new_paid = $invoice->paid_amount + $amount;
		$net_due = ($invoice->total_amount + $invoice->fine) - $invoice->discount;

		if ($new_paid >= $net_due) {
			$new_status = 'paid';
		} elseif ($new_paid > 0) {
			$new_status = 'partially_paid';
		} else {
			$new_status = 'unpaid';
		}

		$this->db->where('id', $invoice_id)->update('fee_invoices', [
			'paid_amount' => $new_paid,
			'status'      => $new_status
		]);

		$this->db->trans_complete();

		return [
			'payment_id' => $payment_id,
			'payment_no' => $payment_no,
			'paid'       => $new_paid,
			'status'     => $new_status
		];
	}

	public function get_payments($invoice_id = NULL)
	{
		$this->db->select('fee_payments.*, fee_invoices.invoice_no, fee_invoices.title as invoice_title,
			students.first_name as student_first_name, students.last_name as student_last_name, students.admission_no,
			users.name as receiver_name');
		$this->db->from('fee_payments');
		$this->db->join('fee_invoices', 'fee_invoices.id = fee_payments.invoice_id', 'left');
		$this->db->join('students', 'students.id = fee_payments.student_id', 'left');
		$this->db->join('users', 'users.id = fee_payments.received_by', 'left');

		if ($invoice_id) {
			$this->db->where('fee_payments.invoice_id', $invoice_id);
		}

		$this->db->order_by('fee_payments.payment_date', 'DESC');
		return $this->db->get()->result();
	}

	public function get_payment_by_id($id)
	{
		$this->db->select('fee_payments.*, fee_invoices.invoice_no, fee_invoices.title as invoice_title, fee_invoices.total_amount as invoice_total, fee_invoices.paid_amount as invoice_paid,
			students.first_name as student_first_name, students.last_name as student_last_name, students.admission_no, students.roll_no,
			classes.name as class_name, academic_years.year_name,
			parents.guardian_name, parents.guardian_phone,
			users.name as receiver_name');
		$this->db->from('fee_payments');
		$this->db->join('fee_invoices', 'fee_invoices.id = fee_payments.invoice_id', 'left');
		$this->db->join('students', 'students.id = fee_payments.student_id', 'left');
		$this->db->join('classes', 'classes.id = fee_invoices.class_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = fee_invoices.academic_year_id', 'left');
		$this->db->join('parents', 'parents.id = students.parent_id', 'left');
		$this->db->join('users', 'users.id = fee_payments.received_by', 'left');
		$this->db->where('fee_payments.id', $id);
		return $this->db->get()->row();
	}

	// ==================== FINANCIAL DASHBOARD & ANALYTICS ====================

	public function get_financial_summary()
	{
		$invoices = $this->db->get('fee_invoices')->result();

		$total_invoiced  = 0;
		$total_collected = 0;
		$total_dues      = 0;
		$paid_count      = 0;
		$unpaid_count    = 0;
		$partial_count   = 0;
		$overdue_count   = 0;

		foreach ($invoices as $inv) {
			$net = ($inv->total_amount + $inv->fine) - $inv->discount;
			$total_invoiced  += $net;
			$total_collected += $inv->paid_amount;
			$total_dues      += max(0, $net - $inv->paid_amount);

			if ($inv->status === 'paid') $paid_count++;
			elseif ($inv->status === 'partially_paid') $partial_count++;
			elseif ($inv->status === 'overdue') $overdue_count++;
			else $unpaid_count++;
		}

		$collection_rate = ($total_invoiced > 0) ? round(($total_collected / $total_invoiced) * 100, 1) : 0;

		return (object)[
			'total_invoiced'  => $total_invoiced,
			'total_collected' => $total_collected,
			'total_dues'      => $total_dues,
			'collection_rate' => $collection_rate,
			'paid_count'      => $paid_count,
			'unpaid_count'    => $unpaid_count,
			'partial_count'   => $partial_count,
			'overdue_count'   => $overdue_count,
			'total_invoices'  => count($invoices)
		];
	}

	public function get_student_invoices($student_id)
	{
		return $this->get_invoices(['student_id' => $student_id]);
	}
}
