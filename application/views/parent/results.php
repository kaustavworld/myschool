<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 d-print-none">
	<div class="breadcrumb-title pe-3">Parent Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('parent/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Child Examination Report Card</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" onclick="window.print();">
			<i class="bx bx-printer me-1"></i> Print Report Card
		</button>
		<a href="<?= site_url('parent/dashboard'); ?>" class="btn btn-outline-secondary ms-1"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Child & Exam Selector (Print-hidden) -->
<div class="card radius-10 mb-3 d-print-none">
	<div class="card-body py-2">
		<div class="row g-3 align-items-center">
			<?php if (count($children) > 1): ?>
				<div class="col-auto">
					<span class="fw-semibold">Child:</span>
					<?php foreach ($children as $c): ?>
						<a href="<?= site_url('parent/results/' . $c->id); ?>" class="btn btn-sm <?= ($student->id == $c->id) ? 'btn-primary' : 'btn-outline-secondary'; ?>">
							<?= htmlspecialchars($c->first_name); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="col-md-4 ms-auto">
				<form method="GET" action="<?= site_url('parent/results/' . $student->id); ?>">
					<select name="exam_id" class="form-select form-select-sm" onchange="this.form.submit()">
						<?php foreach ($exams as $e): ?>
							<option value="<?= $e->id; ?>" <?= (isset($report['exam']) && $report['exam']->id == $e->id) ? 'selected' : ''; ?>>
								<?= htmlspecialchars($e->name); ?> (<?= htmlspecialchars($e->term); ?>)
							</option>
						<?php endforeach; ?>
					</select>
				</form>
			</div>
		</div>
	</div>
</div>

<?php if ($report): ?>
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
					OFFICIAL PROGRESS REPORT CARD &bull; <?= htmlspecialchars($report['exam']->name); ?>
				</h5>
			</div>
		</div>

		<!-- Student Demographics -->
		<div class="table-responsive mb-3">
			<table class="table table-bordered table-sm align-middle font-13 mb-0">
				<tbody>
					<tr>
						<th class="bg-light" style="width: 15%;">Child Name:</th>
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
						<th class="bg-light">Guardian Name:</th>
						<td><?= htmlspecialchars($report['student']->guardian_name ?: 'Mr. Subhash Roy'); ?></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- Subject Marks Table -->
		<h6 class="fw-bold text-primary mb-2"><i class="bx bx-book-open me-1"></i> Academic Subject Performance Evaluation</h6>
		<div class="table-responsive mb-3">
			<table class="table table-bordered table-hover align-middle text-center font-13 mb-0">
				<thead class="table-light">
					<tr>
						<th class="text-start" style="width: 35%;">Subject Name</th>
						<th style="width: 15%;">Subject Code</th>
						<th style="width: 12%;">Max Marks</th>
						<th style="width: 15%;">Marks Obtained</th>
						<th style="width: 10%;">Grade</th>
						<th class="text-start" style="width: 25%;">Teacher Remarks</th>
					</tr>
				</thead>
				<tbody>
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
							<td class="text-start text-muted"><?= htmlspecialchars($m->remarks ?: 'Good progress'); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
				<tfoot class="table-light fw-bold font-14">
					<tr>
						<td colspan="2" class="text-end">Grand Total:</td>
						<td><?= number_format($report['total_max'], 0); ?></td>
						<td class="text-primary"><?= number_format($report['total_obtained'], 1); ?></td>
						<td colspan="2" class="text-start text-success">
							Percentage: <strong><?= $report['percentage']; ?>%</strong> &bull; Grade: <strong><?= $report['overall_grade']; ?></strong>
						</td>
					</tr>
				</tfoot>
			</table>
		</div>

		<!-- Summary & Remarks -->
		<div class="row g-3 mb-4">
			<div class="col-md-6">
				<div class="card radius-10 border h-100 mb-0 bg-light p-3">
					<h6 class="fw-bold mb-2 text-dark">Term Progress Result</h6>
					<div class="d-flex justify-content-between py-1 border-bottom">
						<span class="text-muted">Promotion Status:</span>
						<span class="badge <?= ($report['result_status'] === 'PASSED') ? 'bg-success' : 'bg-danger'; ?> fs-6 px-3 py-1"><?= $report['result_status']; ?></span>
					</div>
					<div class="d-flex justify-content-between py-1 border-bottom">
						<span class="text-muted">Child Attendance:</span>
						<span class="fw-bold text-success"><?= $attendance ? $attendance->rate : '92.5'; ?>% Regularity</span>
					</div>
					<div class="d-flex justify-content-between py-1">
						<span class="text-muted">Academic Standing:</span>
						<span class="fw-bold text-primary"><?= $report['overall_grade']; ?></span>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="card radius-10 border h-100 mb-0 bg-light p-3 font-12">
					<h6 class="fw-bold mb-2 text-dark font-14">Evaluation Key</h6>
					<div class="row row-cols-2 g-1 text-muted">
						<div><strong>A+</strong>: 90% - 100% (Outstanding)</div>
						<div><strong>A</strong>: 80% - 89% (Excellent)</div>
						<div><strong>B+</strong>: 70% - 79% (Very Good)</div>
						<div><strong>B</strong>: 60% - 69% (Good)</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Signatures -->
		<div class="row text-center pt-3 mt-2 border-top">
			<div class="col-4">
				<div style="height: 30px;"></div>
				<div class="border-top pt-1 font-13 fw-bold text-dark">Class Teacher</div>
			</div>
			<div class="col-4">
				<div style="height: 30px;"></div>
				<div class="border-top pt-1 font-13 fw-bold text-dark">Exam Controller</div>
			</div>
			<div class="col-4">
				<div style="height: 30px;"></div>
				<div class="border-top pt-1 font-13 fw-bold text-primary">Principal</div>
			</div>
		</div>
	</div>
<?php else: ?>
	<div class="card radius-10 p-4 text-center text-muted">
		<i class="bx bx-award fs-1 d-block mb-2"></i>
		No examination report cards published yet for your child.
	</div>
<?php endif; ?>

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
