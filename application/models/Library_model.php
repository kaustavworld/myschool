<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Library_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	// ==================== CATEGORIES ====================

	public function get_categories()
	{
		return $this->db->order_by('name', 'ASC')->get('book_categories')->result();
	}

	public function insert_category($data)
	{
		$this->db->insert('book_categories', $data);
		return $this->db->insert_id();
	}

	// ==================== BOOKS CATALOG ====================

	public function get_books($filters = [])
	{
		$this->db->select('books.*, book_categories.name as category_name');
		$this->db->from('books');
		$this->db->join('book_categories', 'book_categories.id = books.category_id', 'left');

		if (!empty($filters['category_id'])) {
			$this->db->where('books.category_id', $filters['category_id']);
		}
		if (!empty($filters['search'])) {
			$this->db->group_start();
			$this->db->like('books.title', $filters['search']);
			$this->db->or_like('books.author', $filters['search']);
			$this->db->or_like('books.isbn', $filters['search']);
			$this->db->group_end();
		}

		$this->db->order_by('books.title', 'ASC');
		return $this->db->get()->result();
	}

	public function get_book_by_id($id)
	{
		$this->db->select('books.*, book_categories.name as category_name');
		$this->db->from('books');
		$this->db->join('book_categories', 'book_categories.id = books.category_id', 'left');
		$this->db->where('books.id', $id);
		return $this->db->get()->row();
	}

	public function insert_book($data)
	{
		$this->db->insert('books', $data);
		return $this->db->insert_id();
	}

	public function delete_book($id)
	{
		$this->db->where('book_id', $id)->delete('book_issues');
		$this->db->where('id', $id)->delete('books');
		return TRUE;
	}

	// ==================== BOOK ISSUES & RETURNS ====================

	public function get_issues($filters = [])
	{
		$this->db->select('book_issues.*, books.title as book_title, books.isbn, books.author,
			students.first_name as student_first_name, students.last_name as student_last_name, students.admission_no, students.roll_no,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name, teachers.employee_id');
		$this->db->from('book_issues');
		$this->db->join('books', 'books.id = book_issues.book_id', 'left');
		$this->db->join('students', 'students.id = book_issues.student_id', 'left');
		$this->db->join('teachers', 'teachers.id = book_issues.teacher_id', 'left');

		if (!empty($filters['status'])) {
			$this->db->where('book_issues.status', $filters['status']);
		}
		if (!empty($filters['user_type'])) {
			$this->db->where('book_issues.user_type', $filters['user_type']);
		}
		if (!empty($filters['student_id'])) {
			$this->db->where('book_issues.student_id', $filters['student_id']);
		}
		if (!empty($filters['teacher_id'])) {
			$this->db->where('book_issues.teacher_id', $filters['teacher_id']);
		}

		$this->db->order_by('book_issues.issue_date', 'DESC');
		return $this->db->get()->result();
	}

	public function get_issue_by_id($id)
	{
		$this->db->select('book_issues.*, books.title as book_title, books.isbn, books.author,
			students.first_name as student_first_name, students.last_name as student_last_name, students.admission_no,
			teachers.first_name as teacher_first_name, teachers.last_name as teacher_last_name');
		$this->db->from('book_issues');
		$this->db->join('books', 'books.id = book_issues.book_id', 'left');
		$this->db->join('students', 'students.id = book_issues.student_id', 'left');
		$this->db->join('teachers', 'teachers.id = book_issues.teacher_id', 'left');
		$this->db->where('book_issues.id', $id);
		return $this->db->get()->row();
	}

	public function issue_book($book_id, $user_type, $user_id, $due_date, $issued_by = 1, $remarks = NULL)
	{
		$book = $this->get_book_by_id($book_id);
		if (!$book || $book->available_copies < 1) {
			return FALSE;
		}

		$this->db->trans_start();

		$data = [
			'school_id'   => 1,
			'book_id'     => $book_id,
			'user_type'   => $user_type,
			'student_id'  => ($user_type === 'student') ? $user_id : NULL,
			'teacher_id'  => ($user_type === 'teacher') ? $user_id : NULL,
			'issue_date'  => date('Y-m-d'),
			'due_date'    => $due_date,
			'status'      => 'issued',
			'issued_by'   => $issued_by,
			'remarks'     => $remarks
		];

		$this->db->insert('book_issues', $data);
		$issue_id = $this->db->insert_id();

		// Decrement available copies
		$this->db->where('id', $book_id)->set('available_copies', 'available_copies - 1', FALSE)->update('books');

		$this->db->trans_complete();
		return $issue_id;
	}

	public function return_book($issue_id, $fine_amount = 0.00, $remarks = NULL)
	{
		$issue = $this->get_issue_by_id($issue_id);
		if (!$issue || $issue->status === 'returned') {
			return FALSE;
		}

		$this->db->trans_start();

		$update_data = [
			'return_date' => date('Y-m-d'),
			'fine_amount' => $fine_amount,
			'status'      => 'returned',
			'remarks'     => $remarks ?: $issue->remarks
		];

		$this->db->where('id', $issue_id)->update('book_issues', $update_data);

		// Increment available copies
		$this->db->where('id', $issue->book_id)->set('available_copies', 'available_copies + 1', FALSE)->update('books');

		$this->db->trans_complete();
		return TRUE;
	}

	public function get_library_stats()
	{
		$books = $this->db->get('books')->result();
		$total_copies = 0;
		$total_available = 0;

		foreach ($books as $b) {
			$total_copies += $b->quantity;
			$total_available += $b->available_copies;
		}

		$active_issued = $this->db->where('status', 'issued')->count_all_results('book_issues');
		$overdue_count = $this->db->where('status', 'issued')->where('due_date <', date('Y-m-d'))->count_all_results('book_issues');

		return (object)[
			'total_titles'    => count($books),
			'total_copies'    => $total_copies,
			'total_available' => $total_available,
			'currently_issued'=> $active_issued,
			'overdue_count'   => $overdue_count
		];
	}
}
