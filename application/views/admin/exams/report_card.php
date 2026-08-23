<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 d-print-none">
	<div class="breadcrumb-title pe-3">Report Cards</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('exams'); ?>">Exams</a></li>
				<li class="breadcrumb-item active" aria-current="page">Student Academic Report Card</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" onclick="window.print();">
			<i class="bx bx-printer me-1"></i> Print / Save as PDF
		</button>
		<a href="<?= site_url('exams'); ?>" class="btn btn-outline-secondary ms-1"><i class="bx bx-arrow-back me-1"></i> Back</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Official Report Card Container (Print-Ready) -->
<div class="card radius-10 border shadow-sm p-4 bg-white" id="reportCardPrintArea">
	<!-- School Header -->
	<div class="border-bottom pb-3 mb-3 text-center">
		<div class="d-flex align-items-center justify-content-center gap-3 mb-2">
			<img src="<?= base_url('assets/images/logo-icon.png'); ?>" width="55" alt="Logo">
			<div>
				<h3 class="mb-0 fw-bold text-uppercase text-primary" style="letter-spacing: 1px;">Greenwood International School</h3>
				<p class="mb-0 text-muted font-13">Affiliated to CBSE / State Board &bull; Campus: 12 Lake View Road, Kolkata &bull; Ph: +91 33 2244 5500</p>
			</div>
		</div>
		<div class="bg-light py-1 px-3 d-inline-block rounded border">
			<h5 class="mb-0 fw-bold text-dark font-15 text-uppercase">
				STUDENT ACADEMIC PROGRESS REPORT CARD &bull; <?= htmlspecialchars($report['exam']->name); ?>
			</h5>
		</div>
	</div>

	<!-- Student Demographics Table -->
	<div class="table-responsive mb-3">
		<table class="table table-bordered table-sm align-middle font-13 mb-0">
			<tbody>
				<tr>
					<th class="bg-light" style="width: 15%;">Student Name:</th>
					<td class="fw-bold text-primary" style="width: 35%;"><?= htmlspecialchars($report['student']->first_name . ' ' . $report['student']->last_name); ?></td>
					<th class="bg-light" style="width: 15%;">Admission No:</th>
					<td class="fw-bold" style="width: 35%;"><?= htmlspecialchars($report['student']->admission_no); ?></td>
				</tr>
				<tr>
					<th class="bg-light">Class & Section:</th>
					<td><strong><?= htmlspecialchars($report['student']->class_name); ?></strong> - Section <strong><?= htmlspecialchars($report['student']->section_name ?: 'A'); ?></strong></td>
					<th class="bg-light">Roll Number:</th>
					<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($report['student']->roll_no ?: '101'); ?></span></td>
				</tr>
				<tr>
					<th class="bg-light">Academic Session:</th>
					<td><?= htmlspecialchars($report['student']->year_name ?: '2026-2027'); ?></td>
					<th class="bg-light">Date of Birth:</th>
					<td><?= $report['student']->dob ? date('d M Y', strtotime($report['student']->dob)) : '14 Apr 2012'; ?></td>
				</tr>
				<tr>
					<th class="bg-light">Guardian Name:</th>
					<td><?= htmlspecialchars($report['student']->guardian_name ?: ($report['student']->father_name ?: 'Mr. Subhash Roy')); ?></td>
					<th class="bg-light">Contact Number:</th>
					<td><?= htmlspecialchars($report['student']->guardian_phone ?: '+91 98444 55501'); ?></td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- Academic Performance Marks Table -->
	<h6 class="fw-bold text-primary mb-2"><i class="bx bx-book-open me-1"></i> Academic Performance Evaluation</h6>
	<div class="table-responsive mb-3">
		<table class="table table-bordered table-hover align-middle text-center font-13 mb-0">
			<thead class="table-light">
				<tr>
					<th class="text-start" style="width: 35%;">Subject & Curriculum</th>
					<th style="width: 15%;">Subject Code</th>
					<th style="width: 12%;">Max Marks</th>
					<th style="width: 15%;">Marks Obtained</th>
					<th style="width: 10%;">Grade</th>
					<th class="text-start" style="width: 25%;">Teacher Remarks</th>
				</tr>
			</thead>
			<tbody>
				<?php if (!empty($report['marks'])): ?>
					<?php foreach ($report['marks'] as $m): ?>
						<tr>
							<td class="text-start fw-bold"><?= htmlspecialchars($m->subject_name); ?></td>
							<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($m->subject_code ?: 'GEN-101'); ?></span></td>
							<td><?= number_format($m->max_marks, 0); ?></td>
							<td class="fw-bold <?= ($m->marks_obtained >= 80) ? 'text-success' : 'text-primary'; ?>"><?= number_format($m->marks_obtained, 1); ?></td>
							<td>
								<span class="badge <?= ($m->grade !== 'F') ? 'bg-success' : 'bg-danger'; ?> font-12">
									<?= htmlspecialchars($m->grade); ?>
								</span>
							</td>
							<td class="text-start text-muted"><?= htmlspecialchars($m->remarks ?: 'Good understanding'); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr>
						<td colspan="6" class="text-center py-3 text-muted">No marks recorded for this examination.</td>
					</tr>
				<?php endif; ?>
			</tbody>
			<tfoot class="table-light fw-bold font-14">
				<tr>
					<td colspan="2" class="text-end">Grand Aggregate Total:</td>
					<td><?= number_format($report['total_max'], 0); ?></td>
					<td class="text-primary"><?= number_format($report['total_obtained'], 1); ?></td>
					<td colspan="2" class="text-start text-success">
						Percentage: <strong><?= $report['percentage']; ?>%</strong> &bull; Grade: <strong><?= $report['overall_grade']; ?></strong>
					</td>
				</tr>
			</tfoot>
		</table>
	</div>

	<!-- Bottom Section: Attendance + Result Status + Grading Scale -->
	<div class="row g-3 mb-4">
		<!-- Summary Cards -->
		<div class="col-md-6">
			<div class="card radius-10 border h-100 mb-0 bg-light p-3">
				<h6 class="fw-bold mb-2 text-dark">Overall Performance Summary</h6>
				<div class="d-flex justify-content-between py-1 border-bottom">
					<span class="text-muted">Final Result Status:</span>
					<span class="badge <?= ($report['result_status'] === 'PASSED') ? 'bg-success' : 'bg-danger'; ?> fs-6 px-3 py-1"><?= $report['result_status']; ?></span>
				</div>
				<div class="d-flex justify-content-between py-1 border-bottom">
					<span class="text-muted">Total Marks Obtained:</span>
					<span class="fw-bold"><?= $report['total_obtained']; ?> / <?= $report['total_max']; ?></span>
				</div>
				<div class="d-flex justify-content-between py-1 border-bottom">
					<span class="text-muted">Attendance Rate:</span>
					<span class="fw-bold text-success"><?= $attendance ? $attendance->rate : '92.5'; ?>% (<?= $attendance ? $attendance->present_days : '22'; ?> / <?= $attendance ? $attendance->total_days : '24'; ?> Days)</span>
				</div>
				<div class="d-flex justify-content-between py-1">
					<span class="text-muted">Overall Academic Grade:</span>
					<span class="fw-bold text-primary"><?= $report['overall_grade']; ?></span>
				</div>
			</div>
		</div>

		<!-- Grading Key Scale -->
		<div class="col-md-6">
			<div class="card radius-10 border h-100 mb-0 bg-light p-3 font-12">
				<h6 class="fw-bold mb-2 text-dark font-14">Institutional Grading System</h6>
				<div class="row row-cols-2 g-1 text-muted">
					<div><strong>A+</strong>: 90% - 100% (Outstanding)</div>
					<div><strong>A</strong>: 80% - 89% (Excellent)</div>
					<div><strong>B+</strong>: 70% - 79% (Very Good)</div>
					<div><strong>B</strong>: 60% - 69% (Good)</div>
					<div><strong>C</strong>: 50% - 59% (Satisfactory)</div>
					<div><strong>D</strong>: 35% - 49% (Pass Grade)</div>
					<div class="text-danger"><strong>F</strong>: Below 35% (Needs Improvement)</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Official Signatures -->
	<div class="row text-center pt-4 mt-3 border-top">
		<div class="col-4">
			<div style="height: 35px;"></div>
			<div class="border-top pt-1 font-13 fw-bold text-dark">Class Teacher Signature</div>
		</div>
		<div class="col-4">
			<div style="height: 35px;"></div>
			<div class="border-top pt-1 font-13 fw-bold text-dark">Examination Incharge</div>
		</div>
		<div class="col-4">
			<div style="height: 35px;"></div>
			<div class="border-top pt-1 font-13 fw-bold text-primary">Principal / Headmaster</div>
		</div>
	</div>
</div>

<style>
@media print {
	body * {
		visibility: hidden;
	}
	#reportCardPrintArea, #reportCardPrintArea * {
		visibility: visible;
	}
	#reportCardPrintArea {
		position: absolute;
		left: 0;
		top: 0;
		width: 100%;
		border: none !important;
		box-shadow: none !important;
	}
	.d-print-none {
		display: none !important;
	}
}
</style>
