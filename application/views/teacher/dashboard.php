<div class="page-wrapper">
	<div class="page-content">
		<!-- Welcome Header -->
		<div class="card radius-10 bg-primary text-white mb-4">
			<div class="card-body p-4">
				<div class="d-flex align-items-center">
					<div>
						<h4 class="mb-1 text-white fw-bold">Welcome back, <?= htmlspecialchars($teacher ? $teacher->first_name . ' ' . $teacher->last_name : 'Teacher'); ?>! 👋</h4>
						<p class="mb-0 text-white-50 font-14">
							<?= htmlspecialchars($teacher ? $teacher->designation : 'Teacher'); ?> &bull; Employee ID: <strong><?= htmlspecialchars($teacher ? $teacher->employee_id : 'TCH-2026-001'); ?></strong>
						</p>
					</div>
					<div class="ms-auto d-none d-md-block">
						<span class="badge bg-light text-primary px-3 py-2 fs-6"><i class="bx bx-calendar me-1"></i> Academic Session 2026-2027</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Quick Metric Cards -->
		<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-primary mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">My Assigned Classes</p>
								<h4 class="my-1 text-primary"><?= $total_classes; ?> Classes</h4>
								<p class="mb-0 font-13 text-muted"><a href="<?= site_url('teacher/classes'); ?>" class="text-primary text-decoration-none">View All Classes &rarr;</a></p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bx-door-open'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-success mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Subjects Taught</p>
								<h4 class="my-1 text-success"><?= $total_subjects; ?> Subjects</h4>
								<p class="mb-0 font-13 text-muted">Across Class 8 & 9</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-book-bookmark'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-info mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Enrolled Students</p>
								<h4 class="my-1 text-info"><?= $total_students; ?> Students</h4>
								<p class="mb-0 font-13 text-muted"><a href="<?= site_url('teacher/students'); ?>" class="text-info text-decoration-none">View Student List &rarr;</a></p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-group'></i></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Quick Actions Hub -->
		<div class="card radius-10 mb-4">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-bolt-circle me-1 text-warning"></i> Quick Teacher Actions</h6>
			</div>
			<div class="card-body">
				<div class="row row-cols-2 row-cols-md-4 g-3 text-center">
					<div class="col">
						<a href="<?= site_url('teacher/classes'); ?>" class="card radius-10 bg-light-primary border-0 p-3 h-100 text-decoration-none text-primary">
							<i class="bx bx-check-shield fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">Take Attendance</h6>
							<small class="text-muted">Daily roll-call register</small>
						</a>
					</div>
					<div class="col">
						<a href="<?= site_url('teacher/classes'); ?>" class="card radius-10 bg-light-success border-0 p-3 h-100 text-decoration-none text-success">
							<i class="bx bx-cloud-upload fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">Upload Study Material</h6>
							<small class="text-muted">PDFs, notes, lectures</small>
						</a>
					</div>
					<div class="col">
						<a href="<?= site_url('teacher/classes'); ?>" class="card radius-10 bg-light-info border-0 p-3 h-100 text-decoration-none text-info">
							<i class="bx bx-task fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">Create Assignment</h6>
							<small class="text-muted">Homework & tasks</small>
						</a>
					</div>
					<div class="col">
						<a href="<?= site_url('teacher/classes'); ?>" class="card radius-10 bg-light-danger border-0 p-3 h-100 text-decoration-none text-danger">
							<i class="bx bx-edit-alt fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">Enter Exam Marks</h6>
							<small class="text-muted">Grades & evaluations</small>
						</a>
					</div>
				</div>
			</div>
		</div>

		<!-- My Assigned Classes & Subject Allocations -->
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-list-check me-1 text-primary"></i> My Class Schedule & Subject Curriculum</h6>
					</div>
					<div class="ms-auto">
						<a href="<?= site_url('teacher/students'); ?>" class="btn btn-sm btn-outline-primary"><i class="bx bx-user"></i> View My Students</a>
					</div>
				</div>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>Class & Section</th>
								<th>Subject Name</th>
								<th>Subject Code</th>
								<th>Curriculum Type</th>
								<th>Enrolled Students</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($allocations)): ?>
								<?php foreach ($allocations as $al): ?>
									<tr>
										<td>
											<span class="fw-bold text-primary"><?= htmlspecialchars($al->class_name); ?></span>
											<span class="badge bg-light-secondary text-secondary ms-1">Sec: <?= htmlspecialchars($al->section_name ?: 'A'); ?></span>
										</td>
										<td>
											<span class="fw-semibold font-14"><?= htmlspecialchars($al->subject_name); ?></span>
										</td>
										<td>
											<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($al->subject_code ?: 'MATH-101'); ?></span>
										</td>
										<td class="text-capitalize"><?= htmlspecialchars($al->subject_type); ?></td>
										<td>
											<span class="badge bg-light-info text-info"><i class="bx bx-group"></i> 40 Students</span>
										</td>
										<td class="text-end">
											<div class="btn-group">
												<a href="<?= site_url('teacher/students'); ?>" class="btn btn-sm btn-outline-primary" title="Student List">
													<i class="bx bx-group"></i> Students
												</a>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr>
									<td colspan="6" class="text-center py-4 text-muted">
										No subjects currently allocated. Contact school administrator for class mapping.
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>

	</div>
</div>
