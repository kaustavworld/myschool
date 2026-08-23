<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Reports</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('reports'); ?>">Reports</a></li>
				<li class="breadcrumb-item active" aria-current="page">Student Demographic Report</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('reports'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Analytics Hub</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Demographic Summary Cards -->
<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Enrolled</p>
						<h4 class="my-1 text-primary"><?= $demographics->total_students; ?> Students</h4>
						<p class="mb-0 font-13 text-muted">Active Campus Roster</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bx-user-check'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Male Students (Boys)</p>
						<h4 class="my-1 text-info"><?= $demographics->male_students; ?> Boys</h4>
						<p class="mb-0 font-13 text-muted"><?= ($demographics->total_students > 0) ? round(($demographics->male_students / $demographics->total_students) * 100, 1) : 50; ?>% of Total</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-male'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-danger mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Female Students (Girls)</p>
						<h4 class="my-1 text-danger"><?= $demographics->female_students; ?> Girls</h4>
						<p class="mb-0 font-13 text-muted"><?= ($demographics->total_students > 0) ? round(($demographics->female_students / $demographics->total_students) * 100, 1) : 50; ?>% of Total</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-danger text-danger ms-auto"><i class='bx bx-female'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Detailed Roster Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-list-check text-primary me-1"></i> Student Enrollment Details (<?= count($students); ?> Records)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Admission No</th>
						<th>Student Full Name</th>
						<th>Class & Section</th>
						<th>Gender</th>
						<th>Date of Birth</th>
						<th>Blood Group</th>
						<th>Admission Date</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($students as $stu): ?>
						<tr>
							<td><span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($stu->admission_no); ?></span></td>
							<td><strong class="font-14 text-dark"><?= htmlspecialchars($stu->first_name . ' ' . $stu->last_name); ?></strong></td>
							<td><span class="fw-semibold"><?= htmlspecialchars($stu->class_name); ?> (<?= htmlspecialchars($stu->section_name); ?>)</span></td>
							<td><span class="badge <?= ($stu->gender === 'male') ? 'bg-light-info text-info' : 'bg-light-danger text-danger'; ?> text-capitalize"><?= $stu->gender; ?></span></td>
							<td><?= $stu->dob ? date('d M Y', strtotime($stu->dob)) : '-'; ?></td>
							<td><span class="badge bg-light-secondary text-secondary"><?= htmlspecialchars($stu->blood_group ?: 'O+'); ?></span></td>
							<td><?= date('d M Y', strtotime($stu->admission_date)); ?></td>
							<td><span class="badge bg-success text-capitalize"><?= $stu->status; ?></span></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
