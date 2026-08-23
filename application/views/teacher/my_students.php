<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Teacher Portal</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('teacher/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">My Students</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('teacher/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-group me-1 text-primary"></i> Students in My Classes (<?= count($students); ?> students)</h6>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>Roll & Student Name</th>
								<th>Admission No</th>
								<th>Class & Section</th>
								<th>Gender</th>
								<th>Contact Phone</th>
								<th>Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($students)): ?>
								<?php foreach ($students as $s): ?>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<img src="<?= base_url($s->photo ?: 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 border" width="40" height="40" alt="Avatar">
												<div class="ms-2">
													<h6 class="mb-0 font-14 fw-bold"><?= htmlspecialchars($s->first_name . ' ' . $s->last_name); ?></h6>
													<small class="text-muted">Roll: <?= htmlspecialchars($s->roll_no ?: '101'); ?></small>
												</div>
											</div>
										</td>
										<td>
											<span class="badge bg-light-primary text-primary fw-bold"><?= htmlspecialchars($s->admission_no); ?></span>
										</td>
										<td>
											<span class="fw-semibold text-primary"><?= htmlspecialchars($s->class_name ?: 'Class 8'); ?></span>
											<span class="badge bg-light-secondary text-secondary ms-1">Sec <?= htmlspecialchars($s->section_name ?: 'A'); ?></span>
										</td>
										<td class="text-capitalize"><?= htmlspecialchars($s->gender); ?></td>
										<td>
											<span class="text-muted"><?= htmlspecialchars($s->phone ?: '+91 98333 44401'); ?></span>
										</td>
										<td>
											<span class="badge bg-light-success text-success"><i class="bx bx-check-circle"></i> Active</span>
										</td>
										<td class="text-end">
											<button class="btn btn-sm btn-outline-primary" onclick="alert('Student Report card view will be available in LMS Phase!')">
												<i class="bx bx-line-chart me-1"></i> Marks
											</button>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr>
									<td colspan="7" class="text-center py-4 text-muted">
										No students found in your assigned classes.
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
