<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exam_model extends CI_Model {

	public function __construct()
	{
		parent::__construct();
	}

	public function get_exams($filters = [])
	{
		$this->db->select('exams.*, academic_years.year_name');
		$this->db->from('exams');
		$this->db->join('academic_years', 'academic_years.id = exams.academic_year_id', 'left');

		if (!empty($filters['status'])) {
			$this->db->where('exams.status', $filters['status']);
		}

		$this->db->order_by('exams.start_date', 'DESC');
		return $this->db->get()->result();
	}

	public function get_exam_by_id($id)
	{
		$this->db->select('exams.*, academic_years.year_name');
		$this->db->from('exams');
		$this->db->join('academic_years', 'academic_years.id = exams.academic_year_id', 'left');
		$this->db->where('exams.id', $id);
		return $this->db->get()->row();
	}

	public function insert_exam($data)
	{
		$this->db->insert('exams', $data);
		return $this->db->insert_id();
	}

	public function delete_exam($id)
	{
		$this->db->where('exam_id', $id)->delete('exam_marks');
		$this->db->where('id', $id)->delete('exams');
		return TRUE;
	}

	// ==================== MARKS ENTRY SHEET ====================

	public function get_class_exam_marks_sheet($exam_id, $class_id, $section_id = NULL, $subject_id = NULL)
	{
		$this->db->select('students.id as student_id, students.first_name, students.last_name, students.roll_no, students.admission_no, students.photo,
			exam_marks.id as mark_id, exam_marks.marks_obtained, exam_marks.max_marks, exam_marks.grade, exam_marks.remarks');
		$this->db->from('students');
		$this->db->join('exam_marks', "exam_marks.student_id = students.id AND exam_marks.exam_id = {$exam_id} AND exam_marks.subject_id = {$subject_id}", 'left');
		$this->db->where('students.class_id', $class_id);
		if ($section_id) {
			$this->db->where('students.section_id', $section_id);
		}
		$this->db->where('students.status', 'active');
		$this->db->order_by('students.roll_no', 'ASC');
		return $this->db->get()->result();
	}

	public function save_batch_marks($exam_id, $class_id, $section_id, $subject_id, $marks_data, $entered_by = 1)
	{
		$this->db->trans_start();

		foreach ($marks_data as $student_id => $row) {
			$obtained = isset($row['marks_obtained']) && is_numeric($row['marks_obtained']) ? floatval($row['marks_obtained']) : 0.00;
			$max      = isset($row['max_marks']) && is_numeric($row['max_marks']) ? floatval($row['max_marks']) : 100.00;
			$remarks  = isset($row['remarks']) ? $row['remarks'] : '';

			// Grade calculator
			$pct = ($max > 0) ? ($obtained / $max) * 100 : 0;
			if ($pct >= 90) $grade = 'A+';
			elseif ($pct >= 80) $grade = 'A';
			elseif ($pct >= 70) $grade = 'B+';
			elseif ($pct >= 60) $grade = 'B';
			elseif ($pct >= 50) $grade = 'C';
			elseif ($pct >= 35) $grade = 'D';
			else $grade = 'F';

			$data = [
				'exam_id'        => $exam_id,
				'student_id'     => $student_id,
				'class_id'       => $class_id,
				'section_id'     => $section_id ?: NULL,
				'subject_id'     => $subject_id,
				'marks_obtained' => $obtained,
				'max_marks'      => $max,
				'grade'          => $grade,
				'remarks'        => $remarks,
				'entered_by'     => $entered_by
			];

			// Check existing
			$this->db->where('exam_id', $exam_id);
			$this->db->where('student_id', $student_id);
			$this->db->where('subject_id', $subject_id);
			$existing = $this->db->get('exam_marks')->row();

			if ($existing) {
				$this->db->where('id', $existing->id);
				$this->db->update('exam_marks', $data);
			} else {
				$this->db->insert('exam_marks', $data);
			}
		}

		$this->db->trans_complete();
		return $this->db->trans_status();
	}

	// ==================== STUDENT REPORT CARD ====================

	public function get_student_report_card($exam_id, $student_id)
	{
		// 1. Student details
		$this->db->select('students.*, classes.name as class_name, sections.name as section_name, 
			academic_years.year_name, parents.guardian_name, parents.father_name, parents.guardian_phone');
		$this->db->from('students');
		$this->db->join('classes', 'classes.id = students.class_id', 'left');
		$this->db->join('sections', 'sections.id = students.section_id', 'left');
		$this->db->join('academic_years', 'academic_years.id = students.academic_year_id', 'left');
		$this->db->join('parents', 'parents.id = students.parent_id', 'left');
		$this->db->where('students.id', $student_id);
		$student = $this->db->get()->row();

		if (!$student) return NULL;

		// 2. Exam details
		$exam = $this->get_exam_by_id($exam_id);

		// 3. Subject marks
		$this->db->select('exam_marks.*, subjects.name as subject_name, subjects.code as subject_code, subjects.type as subject_type');
		$this->db->from('exam_marks');
		$this->db->join('subjects', 'subjects.id = exam_marks.subject_id', 'left');
		$this->db->where('exam_marks.exam_id', $exam_id);
		$this->db->where('exam_marks.student_id', $student_id);
		$this->db->order_by('subjects.name', 'ASC');
		$marks = $this->db->get()->result();

		// Calculate aggregates
		$total_obtained = 0;
		$total_max = 0;
		$has_failed = false;

		foreach ($marks as $m) {
			$total_obtained += $m->marks_obtained;
			$total_max      += $m->max_marks;
			if ($m->grade === 'F') {
				$has_failed = true;
			}
		}

		$percentage = ($total_max > 0) ? round(($total_obtained / $total_max) * 100, 2) : 0;

		if ($percentage >= 90) $overall_grade = 'A+ (Outstanding)';
		elseif ($percentage >= 80) $overall_grade = 'A (Excellent)';
		elseif ($percentage >= 70) $overall_grade = 'B+ (Very Good)';
		elseif ($percentage >= 60) $overall_grade = 'B (Good)';
		elseif ($percentage >= 50) $overall_grade = 'C (Satisfactory)';
		elseif ($percentage >= 35) $overall_grade = 'D (Pass)';
		else $overall_grade = 'F (Needs Improvement)';

		$result_status = $has_failed || ($percentage < 35) ? 'FAILED' : 'PASSED';

		return [
			'student'         => $student,
			'exam'            => $exam,
			'marks'           => $marks,
			'total_obtained'  => $total_obtained,
			'total_max'       => $total_max,
			'percentage'      => $percentage,
			'overall_grade'   => $overall_grade,
			'result_status'   => $result_status
		];
	}
}
