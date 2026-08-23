<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Admin Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">School Operations Overview</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<a href="<?= site_url('students/create'); ?>" class="btn btn-primary"><i class="bx bx-user-plus me-1"></i> New Admission</a>
			<a href="<?= site_url('teachers/create'); ?>" class="btn btn-outline-primary"><i class="bx bx-plus me-1"></i> Add Teacher</a>
		</div>
	</div>
</div>
<!--end breadcrumb-->

<!-- Stat Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Students</p>
						<h4 class="my-1 text-primary"><?= number_format($total_students); ?></h4>
						<p class="mb-0 font-13"><a href="<?= site_url('students'); ?>" class="text-primary text-decoration-none"><i class="bx bx-group"></i> Manage Directory &rarr;</a></p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto">
						<i class='bx bxs-graduation'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Teaching Faculty</p>
						<h4 class="my-1 text-success"><?= number_format($total_teachers); ?></h4>
						<p class="mb-0 font-13"><a href="<?= site_url('teachers'); ?>" class="text-success text-decoration-none"><i class="bx bx-user-voice"></i> Manage Faculty &rarr;</a></p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto">
						<i class='bx bxs-user-badge'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-warning mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Classes & Sections</p>
						<h4 class="my-1 text-warning"><?= $total_classes; ?> Classes</h4>
						<p class="mb-0 font-13 text-muted">Session: <strong><?= $current_year ? $current_year->year_name : '2026-2027'; ?></strong></p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto">
						<i class='bx bxs-book-bookmark'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Fees Collected (MTD)</p>
						<h4 class="my-1 text-info">₹8,50,000</h4>
						<p class="mb-0 font-13 text-success"><i class="bx bx-trending-up"></i> 92% Collected</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto">
						<i class='bx bx-dollar-circle'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--end Stat Cards-->

<!-- Quick Operational Action Buttons -->
<div class="card radius-10 mb-4">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-bolt-circle me-1 text-warning"></i> Core School Operations Hub</h6>
	</div>
	<div class="card-body">
		<div class="row row-cols-2 row-cols-md-4 g-3 text-center">
			<div class="col">
				<a href="<?= site_url('students/create'); ?>" class="card radius-10 bg-light-primary border-0 p-3 h-100 text-decoration-none text-primary">
					<i class="bx bx-user-plus fs-1 mb-2"></i>
					<h6 class="mb-0 fw-bold">Student Admission</h6>
					<small class="text-muted">Register & assign class</small>
				</a>
			</div>
			<div class="col">
				<a href="<?= site_url('students/applications'); ?>" class="card radius-10 bg-light-info border-0 p-3 h-100 text-decoration-none text-info">
					<i class="bx bx-git-repo-forked fs-1 mb-2"></i>
					<h6 class="mb-0 fw-bold">Admission Workflow</h6>
					<small class="text-muted">Review & approve apps</small>
				</a>
			</div>
			<div class="col">
				<a href="<?= site_url('teachers/create'); ?>" class="card radius-10 bg-light-success border-0 p-3 h-100 text-decoration-none text-success">
					<i class="bx bx-user-voice fs-1 mb-2"></i>
					<h6 class="mb-0 fw-bold">Add Teacher</h6>
					<small class="text-muted">Create faculty profile</small>
				</a>
			</div>
			<div class="col">
				<a href="<?= site_url('teachers/allocations'); ?>" class="card radius-10 bg-light-danger border-0 p-3 h-100 text-decoration-none text-danger">
					<i class="bx bx-book-bookmark fs-1 mb-2"></i>
					<h6 class="mb-0 fw-bold">Academic Allocations</h6>
					<small class="text-muted">Teacher & subject matrix</small>
				</a>
			</div>
		</div>
	</div>
</div>

<!-- Two Column Main Layout -->
<div class="row">
	<!-- Recent Student Admissions Table -->
	<div class="col-12 col-lg-8">
		<div class="card radius-10">
			<div class="card-header bg-transparent">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-group me-1 text-primary"></i> Recent Student Admissions</h6>
					</div>
					<div class="ms-auto">
						<a href="<?= site_url('students'); ?>" class="btn btn-sm btn-outline-primary">View Full Directory</a>
					</div>
				</div>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>Student</th>
								<th>Admission No</th>
								<th>Class & Section</th>
								<th>Guardian Phone</th>
								<th>Status</th>
								<th class="text-end">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($recent_students)): ?>
								<?php foreach ($recent_students as $student): ?>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<img src="<?= base_url($student->photo ?: 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 border" width="40" height="40" alt="Avatar">
												<div class="ms-2">
													<h6 class="mb-0 font-14 fw-bold">
														<a href="<?= site_url('students/profile/' . $student->id); ?>" class="text-dark">
															<?= htmlspecialchars($student->first_name . ' ' . $student->last_name); ?>
														</a>
													</h6>
													<small class="text-muted">Roll: <?= htmlspecialchars($student->roll_no ?: '-'); ?></small>
												</div>
											</div>
										</td>
										<td><span class="badge bg-light-primary text-primary fw-bold"><?= htmlspecialchars($student->admission_no); ?></span></td>
										<td>
											<span class="fw-semibold text-primary"><?= htmlspecialchars($student->class_name ?: 'Class 8'); ?></span>
											<span class="badge bg-light-secondary text-secondary ms-1">Sec <?= htmlspecialchars($student->section_name ?: 'A'); ?></span>
										</td>
										<td><span class="text-muted font-13"><i class="bx bx-phone font-12"></i> <?= htmlspecialchars($student->guardian_phone ?: $student->phone); ?></span></td>
										<td>
											<span class="badge bg-light-success text-success"><i class="bx bx-check-circle"></i> Active</span>
										</td>
										<td class="text-end">
											<a href="<?= site_url('students/profile/' . $student->id); ?>" class="btn btn-sm btn-outline-primary"><i class="bx bx-user"></i></a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="6" class="text-center py-4 text-muted">No students enrolled yet.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- Side Shortcuts & Applications Summary -->
	<div class="col-12 col-lg-4">
		<!-- Admission Applications Snapshot -->
		<div class="card radius-10 mb-3">
			<div class="card-header bg-transparent">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-file me-1 text-info"></i> Admission Applications</h6>
					</div>
					<div class="ms-auto">
						<a href="<?= site_url('students/applications'); ?>" class="btn btn-sm btn-outline-info">View All</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<?php if (!empty($recent_applications)): ?>
					<div class="list-group list-group-flush">
						<?php foreach ($recent_applications as $app): ?>
							<div class="list-group-item px-0 d-flex justify-content-between align-items-center">
								<div>
									<h6 class="mb-0 font-14 fw-bold"><?= htmlspecialchars($app->student_first_name . ' ' . $app->student_last_name); ?></h6>
									<small class="text-muted"><?= htmlspecialchars($app->class_name); ?> &bull; <?= htmlspecialchars($app->application_no); ?></small>
								</div>
								<div>
									<?php if ($app->status == 'approved'): ?>
										<span class="badge bg-success">Approved</span>
									<?php elseif ($app->status == 'under_review'): ?>
										<span class="badge bg-info">Under Review</span>
									<?php else: ?>
										<span class="badge bg-warning text-dark"><?= ucfirst($app->status); ?></span>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else: ?>
					<p class="text-muted small mb-0">No active applications.</p>
				<?php endif; ?>
			</div>
		</div>

		<!-- Quick Navigation List -->
		<div class="card radius-10">
			<div class="card-header bg-transparent">
				<h6 class="mb-0 fw-bold">Academic Setup Shortcuts</h6>
			</div>
			<div class="card-body">
				<div class="list-group list-group-flush">
					<a href="<?= site_url('academic/years'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-calendar text-success fs-5"></i> Academic Sessions</span>
						<span class="badge bg-success rounded-pill"><?= $current_year ? $current_year->year_name : '2026-2027'; ?></span>
					</a>
					<a href="<?= site_url('academic/classes'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-book-open text-warning fs-5"></i> Classes & Sections</span>
						<span class="badge bg-warning text-dark rounded-pill"><?= $total_classes; ?></span>
					</a>
					<a href="<?= site_url('academic/subjects'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-book-bookmark text-primary fs-5"></i> Subjects & Curriculum</span>
						<span class="badge bg-primary rounded-pill"><?= $total_subjects; ?></span>
					</a>
					<a href="<?= site_url('users'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-group text-info fs-5"></i> User Directory</span>
						<i class="bx bx-chevron-right text-secondary"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>
