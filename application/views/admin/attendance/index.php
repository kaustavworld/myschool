<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Attendance</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Daily Roll-Call Register</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('attendance/report'); ?>" class="btn btn-outline-primary"><i class="bx bx-calendar me-1"></i> Monthly Report Matrix</a>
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

<!-- Class & Date Selection Bar -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('attendance'); ?>" class="row g-3 align-items-end">
			<div class="col-md-3">
				<label class="form-label fw-semibold mb-1">Select Class <span class="text-danger">*</span></label>
				<select name="class_id" id="attClassSelect" class="form-select form-select-sm" required>
					<?php foreach ($classes as $c): ?>
						<option value="<?= $c->id; ?>" <?= ($class_id == $c->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($c->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label fw-semibold mb-1">Section</label>
				<select name="section_id" id="attSectionSelect" class="form-select form-select-sm">
					<option value="">All Sections</option>
					<?php foreach ($sections as $sec): ?>
						<option value="<?= $sec->id; ?>" <?= ($section_id == $sec->id) ? 'selected' : ''; ?>>
							Section <?= htmlspecialchars($sec->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label fw-semibold mb-1">Attendance Date <span class="text-danger">*</span></label>
				<input type="date" name="date" class="form-control form-control-sm" value="<?= htmlspecialchars($date); ?>" required>
			</div>
			<div class="col-md-3">
				<button type="submit" class="btn btn-sm btn-primary w-100"><i class="bx bx-search-alt me-1"></i> Load Roll-Call Sheet</button>
			</div>
		</form>
	</div>
</div>

<!-- Attendance Register Form -->
<?= form_open('attendance/save'); ?>
<input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id); ?>">
<input type="hidden" name="section_id" value="<?= htmlspecialchars($section_id); ?>">
<input type="hidden" name="date" value="<?= htmlspecialchars($date); ?>">

<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center flex-wrap gap-2">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-check-shield text-primary me-1"></i> Roll Call: <?= date('l, d F Y', strtotime($date)); ?> (<?= count($students); ?> Students)</h6>
			</div>
			<div class="ms-auto d-flex gap-2">
				<button type="button" class="btn btn-sm btn-outline-success" onclick="markAll('present')"><i class="bx bx-check-double me-1"></i> Mark All Present</button>
				<button type="button" class="btn btn-sm btn-outline-danger" onclick="markAll('absent')"><i class="bx bx-x me-1"></i> Mark All Absent</button>
				<button type="submit" class="btn btn-sm btn-primary"><i class="bx bx-save me-1"></i> Save Attendance</button>
			</div>
		</div>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th style="width: 80px;">Roll No</th>
						<th>Student Details</th>
						<th>Admission No</th>
						<th style="width: 380px;">Attendance Status</th>
						<th>Remarks / Reason</th>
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
										<div>
											<h6 class="mb-0 font-14 fw-bold">
												<a href="<?= site_url('students/profile/' . $stu->student_id); ?>" class="text-dark" target="_blank">
													<?= htmlspecialchars($stu->first_name . ' ' . $stu->last_name); ?>
												</a>
											</h6>
											<small class="text-muted text-capitalize"><?= htmlspecialchars($stu->gender); ?></small>
										</div>
									</div>
								</td>
								<td>
									<span class="font-13 text-secondary"><?= htmlspecialchars($stu->admission_no); ?></span>
								</td>
								<td>
									<div class="btn-group btn-group-sm" role="group">
										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="pres_<?= $stu->student_id; ?>" value="present" <?= ($current_status == 'present') ? 'checked' : ''; ?> data-type="present">
										<label class="btn btn-outline-success px-3" for="pres_<?= $stu->student_id; ?>"><i class="bx bx-check"></i> Present</label>

										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="abs_<?= $stu->student_id; ?>" value="absent" <?= ($current_status == 'absent') ? 'checked' : ''; ?> data-type="absent">
										<label class="btn btn-outline-danger px-3" for="abs_<?= $stu->student_id; ?>"><i class="bx bx-x"></i> Absent</label>

										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="late_<?= $stu->student_id; ?>" value="late" <?= ($current_status == 'late') ? 'checked' : ''; ?> data-type="late">
										<label class="btn btn-outline-warning px-3" for="late_<?= $stu->student_id; ?>"><i class="bx bx-time"></i> Late</label>

										<input type="radio" class="btn-check att-radio" name="attendance[<?= $stu->student_id; ?>][status]" id="leave_<?= $stu->student_id; ?>" value="leave" <?= ($current_status == 'leave') ? 'checked' : ''; ?> data-type="leave">
										<label class="btn btn-outline-info px-3" for="leave_<?= $stu->student_id; ?>"><i class="bx bx-briefcase"></i> Leave</label>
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
								<i class="bx bx-info-circle fs-3 d-block mb-1"></i>
								No students enrolled in this class and section.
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
				<button type="submit" class="btn btn-primary px-4 fw-semibold"><i class="bx bx-save me-1"></i> Save Attendance Sheet</button>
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

document.addEventListener("DOMContentLoaded", function() {
	var attClassSelect = document.getElementById('attClassSelect');
	var attSectionSelect = document.getElementById('attSectionSelect');

	if (attClassSelect) {
		attClassSelect.addEventListener('change', function() {
			var classId = this.value;
			attSectionSelect.innerHTML = '<option value="">Loading sections...</option>';

			if (!classId) {
				attSectionSelect.innerHTML = '<option value="">All Sections</option>';
				return;
			}

			fetch('<?= site_url("students/ajax_sections/"); ?>' + classId)
				.then(response => response.json())
				.then(data => {
					attSectionSelect.innerHTML = '<option value="">All Sections</option>';
					data.forEach(function(sec) {
						var opt = document.createElement('option');
						opt.value = sec.id;
						opt.textContent = 'Section ' + sec.name;
						attSectionSelect.appendChild(opt);
					});
				})
				.catch(err => {
					attSectionSelect.innerHTML = '<option value="">All Sections</option>';
				});
		});
	}
});
</script>
