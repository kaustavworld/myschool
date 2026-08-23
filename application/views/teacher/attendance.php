<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Teacher Workspace</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('teacher/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Class Roll-Call Attendance</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('teacher/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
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

<!-- Class & Date Selection -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('teacher/attendance'); ?>" class="row g-3 align-items-end">
			<div class="col-md-5">
				<label class="form-label fw-semibold mb-1">My Assigned Class & Section <span class="text-danger">*</span></label>
				<select name="class_id" class="form-select form-select-sm" required>
					<?php foreach ($classes as $c): ?>
						<option value="<?= $c->class_id; ?>" <?= ($class_id == $c->class_id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($c->class_name); ?> - Section <?= htmlspecialchars($c->section_name ?: 'A'); ?> (<?= htmlspecialchars($c->subject_name); ?>)
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-4">
				<label class="form-label fw-semibold mb-1">Attendance Date <span class="text-danger">*</span></label>
				<input type="date" name="date" class="form-control form-control-sm" value="<?= htmlspecialchars($date); ?>" required>
			</div>
			<div class="col-md-3">
				<button type="submit" class="btn btn-sm btn-primary w-100"><i class="bx bx-search-alt me-1"></i> Load Roll Call</button>
			</div>
		</form>
	</div>
</div>

<!-- Attendance Form -->
<?= form_open('teacher/save_attendance'); ?>
<input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id); ?>">
<input type="hidden" name="section_id" value="<?= htmlspecialchars($section_id); ?>">
<input type="hidden" name="date" value="<?= htmlspecialchars($date); ?>">

<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center flex-wrap gap-2">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-calendar-check text-primary me-1"></i> Student Roll Call: <?= date('l, d F Y', strtotime($date)); ?> (<?= count($students); ?> Students)</h6>
			</div>
			<div class="ms-auto d-flex gap-2">
				<button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')"><i class="bx bx-check-double me-1"></i> All Present</button>
				<button type="button" class="btn btn-sm btn-outline-danger" onclick="markAll('absent')"><i class="bx bx-x me-1"></i> All Absent</button>
				<button type="submit" class="btn btn-sm btn-primary"><i class="bx bx-save me-1"></i> Submit Attendance</button>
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
						<th style="width: 360px;">Attendance Status</th>
						<th>Notes / Remarks</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($students)): ?>
						<?php foreach ($students as $stu): ?>
							<?php $current_status = $stu->status ? $stu->status : 'present'; ?>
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
									<div class="btn-group btn-group-sm" role="group">
										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="t_pres_<?= $stu->student_id; ?>" value="present" <?= ($current_status == 'present') ? 'checked' : ''; ?> data-type="present">
										<label class="btn btn-outline-success px-3" for="t_pres_<?= $stu->student_id; ?>"><i class="bx bx-check"></i> Present</label>

										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="t_abs_<?= $stu->student_id; ?>" value="absent" <?= ($current_status == 'absent') ? 'checked' : ''; ?> data-type="absent">
										<label class="btn btn-outline-danger px-3" for="t_abs_<?= $stu->student_id; ?>"><i class="bx bx-x"></i> Absent</label>

										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="t_late_<?= $stu->student_id; ?>" value="late" <?= ($current_status == 'late') ? 'checked' : ''; ?> data-type="late">
										<label class="btn btn-outline-warning px-3" for="t_late_<?= $stu->student_id; ?>"><i class="bx bx-time"></i> Late</label>

										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="t_leave_<?= $stu->student_id; ?>" value="leave" <?= ($current_status == 'leave') ? 'checked' : ''; ?> data-type="leave">
										<label class="btn btn-outline-info px-3" for="t_leave_<?= $stu->student_id; ?>"><i class="bx bx-briefcase"></i> Leave</label>
									</div>
								</td>
								<td>
									<input type="text" name="attendance[<?= $stu->student_id; ?>][remarks]" class="form-control form-control-sm" placeholder="Optional remark..." value="<?= htmlspecialchars($stu->remarks ?: ''); ?>">
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="5" class="text-center py-4 text-muted">
								No students found for this class selection.
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php if (!empty($students)): ?>
		<div class="card-footer bg-transparent py-3">
			<div class="d-flex justify-content-end">
				<button type="submit" class="btn btn-primary px-4 fw-semibold"><i class="bx bx-save me-1"></i> Submit & Save Register</button>
			</div>
		</div>
	<?php endif; ?>
</div>
<?= form_close(); ?>

<script>
function markAll(status) {
	var radios = document.querySelectorAll('.att-radio[data-type="' + status + '"]');
	radios.forEach(function(r) {
		r.checked = true;
	});
}
</script>
