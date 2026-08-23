<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Attendance</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('attendance'); ?>">Attendance</a></li>
				<li class="breadcrumb-item active" aria-current="page">Student Attendance Log</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('attendance/report'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Report</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Student Header Card -->
<div class="card radius-10 mb-3 border-start border-0 border-4 border-primary">
	<div class="card-body">
		<div class="d-flex align-items-center">
			<img src="<?= base_url($student->photo ?: 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 bg-primary me-3" width="65" height="65" alt="Avatar">
			<div>
				<h5 class="mb-0 fw-bold"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></h5>
				<p class="text-muted font-14 mb-0">
					Class: <strong><?= htmlspecialchars($student->class_name); ?> - Sec <?= htmlspecialchars($student->section_name ?: 'A'); ?></strong> &bull; 
					Roll: <strong><?= htmlspecialchars($student->roll_no ?: '101'); ?></strong> &bull; 
					ADM: <strong><?= htmlspecialchars($student->admission_no); ?></strong>
				</p>
			</div>
			<div class="ms-auto text-end">
				<span class="badge <?= ($monthly_report->rate >= 75) ? 'bg-success' : 'bg-danger'; ?> fs-6 px-3 py-2">
					<i class="bx bx-pie-chart-alt-2 me-1"></i> <?= $monthly_report->rate; ?>% Attendance
				</span>
			</div>
		</div>
	</div>
</div>

<!-- Metrics Row -->
<div class="row row-cols-1 row-cols-md-4 g-3 mb-3">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-3 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Present Days</p>
						<h4 class="my-1 text-success"><?= $monthly_report->present_days; ?> Days</h4>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-check-double'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-3 border-danger mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Absent Days</p>
						<h4 class="my-1 text-danger"><?= $monthly_report->absent_days; ?> Days</h4>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-danger text-danger ms-auto"><i class='bx bx-x'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-3 border-warning mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Late Days</p>
						<h4 class="my-1 text-warning"><?= $monthly_report->late_days; ?> Days</h4>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto"><i class='bx bx-time'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-3 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Leave Days</p>
						<h4 class="my-1 text-info"><?= $monthly_report->leave_days; ?> Days</h4>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-briefcase'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Attendance Record Log -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-history text-primary me-1"></i> Recent Attendance Records (Past 30 Days)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Date</th>
						<th>Day</th>
						<th>Status</th>
						<th>Remarks</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($records)): ?>
						<?php foreach ($records as $r): ?>
							<tr>
								<td class="fw-bold font-14"><?= date('d M Y', strtotime($r->date)); ?></td>
								<td class="text-muted"><?= date('l', strtotime($r->date)); ?></td>
								<td>
									<?php if ($r->status === 'present'): ?>
										<span class="badge bg-light-success text-success"><i class="bx bx-check"></i> Present</span>
									<?php elseif ($r->status === 'absent'): ?>
										<span class="badge bg-light-danger text-danger"><i class="bx bx-x"></i> Absent</span>
									<?php elseif ($r->status === 'late'): ?>
										<span class="badge bg-light-warning text-warning"><i class="bx bx-time"></i> Late</span>
									<?php elseif ($r->status === 'leave'): ?>
										<span class="badge bg-light-info text-info"><i class="bx bx-briefcase"></i> Leave</span>
									<?php endif; ?>
								</td>
								<td><?= htmlspecialchars($r->remarks ?: '-'); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="4" class="text-center py-4 text-muted">No attendance logs available.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
