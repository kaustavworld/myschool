<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Examinations</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('exams'); ?>">Exams</a></li>
				<li class="breadcrumb-item active" aria-current="page">Enter Subject Marks</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('exams'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Exams</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Flash Messages -->
<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('success'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('error'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<!-- Filter Selector -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('exams/marks'); ?>" class="row g-3 align-items-end">
			<div class="col-md-3">
				<label class="form-label fw-semibold mb-1">Select Examination <span class="text-danger">*</span></label>
				<select name="exam_id" class="form-select form-select-sm" required>
					<?php foreach ($exams as $e): ?>
						<option value="<?= $e->id; ?>" <?= ($exam_id == $e->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($e->name); ?> (<?= htmlspecialchars($e->term); ?>)
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label fw-semibold mb-1">Class <span class="text-danger">*</span></label>
				<select name="class_id" id="emClassSelect" class="form-select form-select-sm" required>
					<?php foreach ($classes as $c): ?>
						<option value="<?= $c->id; ?>" <?= ($class_id == $c->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($c->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-2">
				<label class="form-label fw-semibold mb-1">Section</label>
				<select name="section_id" id="emSectionSelect" class="form-select form-select-sm">
					<option value="">All Sections</option>
					<?php foreach ($sections as $sec): ?>
						<option value="<?= $sec->id; ?>" <?= ($section_id == $sec->id) ? 'selected' : ''; ?>>
							Section <?= htmlspecialchars($sec->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-2">
				<label class="form-label fw-semibold mb-1">Subject <span class="text-danger">*</span></label>
				<select name="subject_id" class="form-select form-select-sm" required>
					<?php foreach ($subjects as $sub): ?>
						<option value="<?= $sub->id; ?>" <?= ($subject_id == $sub->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($sub->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-2">
				<button type="submit" class="btn btn-sm btn-primary w-100"><i class="bx bx-search me-1"></i> Load Marks Sheet</button>
			</div>
		</form>
	</div>
</div>

<!-- Marks Entry Register Form -->
<?= form_open('exams/save_marks'); ?>
<input type="hidden" name="exam_id" value="<?= htmlspecialchars($exam_id); ?>">
<input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id); ?>">
<input type="hidden" name="section_id" value="<?= htmlspecialchars($section_id); ?>">
<input type="hidden" name="subject_id" value="<?= htmlspecialchars($subject_id); ?>">

<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center justify-content-between">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-edit text-primary me-1"></i> Student Marks Entry Sheet (<?= count($students); ?> Students)</h6>
			</div>
			<div>
				<button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold"><i class="bx bx-save me-1"></i> Save Marks Sheet</button>
			</div>
		</div>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th style="width: 80px;">Roll No</th>
						<th>Student Name</th>
						<th>Admission No</th>
						<th style="width: 140px;">Marks Obtained</th>
						<th style="width: 120px;">Max Marks</th>
						<th style="width: 90px;">Grade</th>
						<th>Remarks / Evaluation</th>
						<th class="text-end">Report Card</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($students)): ?>
						<?php foreach ($students as $stu): ?>
							<tr>
								<td>
									<span class="badge bg-light-primary text-primary fw-bold font-14"><?= htmlspecialchars($stu->roll_no ?: '-'); ?></span>
								</td>
								<td>
									<div class="d-flex align-items-center">
										<img src="<?= base_url($stu->photo ?: 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 border me-2" width="38" height="38" alt="Avatar">
										<div class="fw-bold font-14"><?= htmlspecialchars($stu->first_name . ' ' . $stu->last_name); ?></div>
									</div>
								</td>
								<td>
									<span class="font-13 text-secondary"><?= htmlspecialchars($stu->admission_no); ?></span>
								</td>
								<td>
									<input type="number" step="0.5" min="0" max="100" name="marks[<?= $stu->student_id; ?>][marks_obtained]" class="form-control form-control-sm fw-bold text-primary" value="<?= $stu->marks_obtained !== null ? $stu->marks_obtained : '0.00'; ?>" required>
								</td>
								<td>
									<input type="number" name="marks[<?= $stu->student_id; ?>][max_marks]" class="form-control form-control-sm" value="<?= $stu->max_marks !== null ? $stu->max_marks : '100.00'; ?>" required>
								</td>
								<td>
									<span class="badge <?= ($stu->grade && $stu->grade !== 'F') ? 'bg-success' : 'bg-secondary'; ?> font-13">
										<?= htmlspecialchars($stu->grade ?: '-'); ?>
									</span>
								</td>
								<td>
									<input type="text" name="marks[<?= $stu->student_id; ?>][remarks]" class="form-control form-control-sm" placeholder="e.g. Good progress" value="<?= htmlspecialchars($stu->remarks ?: ''); ?>">
								</td>
								<td class="text-end">
									<a href="<?= site_url('exams/report_card/' . $exam_id . '/' . $stu->student_id); ?>" class="btn btn-sm btn-outline-info" target="_blank" title="View Full Report Card">
										<i class="bx bx-file"></i> View Card
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="8" class="text-center py-4 text-muted">No students found in this class.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php if (!empty($students)): ?>
		<div class="card-footer bg-transparent py-3">
			<div class="d-flex justify-content-end">
				<button type="submit" class="btn btn-primary px-4 fw-semibold"><i class="bx bx-save me-1"></i> Save & Compute Grades</button>
			</div>
		</div>
	<?php endif; ?>
</div>
<?= form_close(); ?>

<script>
document.addEventListener("DOMContentLoaded", function() {
	var emClassSelect = document.getElementById('emClassSelect');
	var emSectionSelect = document.getElementById('emSectionSelect');

	if (emClassSelect) {
		emClassSelect.addEventListener('change', function() {
			var classId = this.value;
			emSectionSelect.innerHTML = '<option value="">All Sections</option>';

			if (!classId) return;

			fetch('<?= site_url("students/ajax_sections/"); ?>' + classId)
				.then(response => response.json())
				.then(data => {
					data.forEach(function(sec) {
						var opt = document.createElement('option');
						opt.value = sec.id;
						opt.textContent = 'Section ' + sec.name;
						emSectionSelect.appendChild(opt);
					});
				});
		});
	}
});
</script>
