<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Students</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">Student Directory</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<div class="btn-group">
					<a href="<?= site_url('students/create'); ?>" class="btn btn-primary"><i class="bx bx-user-plus me-1"></i> New Admission</a>
					<a href="<?= site_url('students/applications'); ?>" class="btn btn-outline-primary"><i class="bx bx-file me-1"></i> Admission Applications</a>
				</div>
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

		<!-- Stats Cards -->
		<div class="row row-cols-1 row-cols-md-3 g-3 mb-3">
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-primary mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Total Enrolled Students</p>
								<h4 class="my-1 text-primary"><?= number_format($total_students); ?></h4>
								<p class="mb-0 font-13 text-muted">Across all classes & sections</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bxs-user-detail'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-success mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Active Status</p>
								<h4 class="my-1 text-success"><?= number_format($active_students); ?></h4>
								<p class="mb-0 font-13 text-success">Regularly attending</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-check-circle'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-info mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Admission Workflow</p>
								<h4 class="my-1 text-info"><a href="<?= site_url('students/applications'); ?>" class="text-info text-decoration-none">Manage Applications</a></h4>
								<p class="mb-0 font-13 text-muted">Review & assign classes</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-file'></i></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Filter & Search Card -->
		<div class="card radius-10">
			<div class="card-body">
				<form method="GET" action="<?= site_url('students'); ?>" class="row g-3 align-items-center">
					<div class="col-md-3">
						<label class="form-label small text-muted mb-1">Class</label>
						<select name="class_id" id="filterClass" class="form-select form-select-sm">
							<option value="">All Classes</option>
							<?php foreach ($classes as $c): ?>
								<option value="<?= $c->id; ?>" <?= (isset($filters['class_id']) && $filters['class_id'] == $c->id) ? 'selected' : ''; ?>>
									<?= htmlspecialchars($c->name); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="col-md-2">
						<label class="form-label small text-muted mb-1">Status</label>
						<select name="status" class="form-select form-select-sm">
							<option value="">All Statuses</option>
							<option value="active" <?= (isset($filters['status']) && $filters['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
							<option value="inactive" <?= (isset($filters['status']) && $filters['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
							<option value="transferred" <?= (isset($filters['status']) && $filters['status'] == 'transferred') ? 'selected' : ''; ?>>Transferred</option>
							<option value="graduated" <?= (isset($filters['status']) && $filters['status'] == 'graduated') ? 'selected' : ''; ?>>Graduated</option>
						</select>
					</div>
					<div class="col-md-2">
						<label class="form-label small text-muted mb-1">Gender</label>
						<select name="gender" class="form-select form-select-sm">
							<option value="">All Genders</option>
							<option value="male" <?= (isset($filters['gender']) && $filters['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
							<option value="female" <?= (isset($filters['gender']) && $filters['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
						</select>
					</div>
					<div class="col-md-3">
						<label class="form-label small text-muted mb-1">Search Student / Roll / ADM</label>
						<input type="text" name="search" class="form-control form-select-sm" placeholder="Name, Roll, Admission No..." value="<?= htmlspecialchars(isset($filters['search']) ? $filters['search'] : ''); ?>">
					</div>
					<div class="col-md-2 d-flex align-items-end pt-3">
						<button type="submit" class="btn btn-sm btn-primary w-100 me-2"><i class="bx bx-filter-alt"></i> Filter</button>
						<a href="<?= site_url('students'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-reset"></i></a>
					</div>
				</form>
			</div>
		</div>

		<!-- Student Directory Table -->
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-group me-1 text-primary"></i> Enrolled Students Directory (<?= count($students); ?> records found)</h6>
					</div>
					<div class="ms-auto">
						<a href="<?= site_url('students/create'); ?>" class="btn btn-sm btn-primary"><i class="bx bx-plus"></i> Add Student</a>
					</div>
				</div>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>Student</th>
								<th>Admission & Roll</th>
								<th>Class & Section</th>
								<th>Guardian Contact</th>
								<th>Gender / DOB</th>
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
												<img src="<?= base_url($s->photo ?: 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 border" width="45" height="45" alt="Student Photo">
												<div class="ms-2">
													<h6 class="mb-0 font-14 fw-bold">
														<a href="<?= site_url('students/profile/' . $s->id); ?>" class="text-dark">
															<?= htmlspecialchars($s->first_name . ' ' . $s->last_name); ?>
														</a>
													</h6>
													<p class="mb-0 font-13 text-muted"><?= htmlspecialchars($s->email ?: 'No email'); ?></p>
												</div>
											</div>
										</td>
										<td>
											<div><span class="badge bg-light-primary text-primary fw-bold"><?= htmlspecialchars($s->admission_no); ?></span></div>
											<small class="text-muted">Roll: <?= htmlspecialchars($s->roll_no ?: '-'); ?></small>
										</td>
										<td>
											<span class="fw-semibold text-primary"><?= htmlspecialchars($s->class_name ?: 'Unassigned'); ?></span>
											<span class="badge bg-light-secondary text-secondary ms-1">Sec: <?= htmlspecialchars($s->section_name ?: 'A'); ?></span>
										</td>
										<td>
											<div><?= htmlspecialchars($s->guardian_name ?: ($s->father_name ?: 'N/A')); ?></div>
											<small class="text-muted"><i class="bx bx-phone font-12"></i> <?= htmlspecialchars($s->guardian_phone ?: ($s->phone ?: '-')); ?></small>
										</td>
										<td>
											<span class="text-capitalize"><?= htmlspecialchars($s->gender); ?></span>
											<div><small class="text-muted"><?= $s->dob ? date('d M Y', strtotime($s->dob)) : '-'; ?></small></div>
										</td>
										<td>
											<?php if ($s->status == 'active'): ?>
												<span class="badge bg-light-success text-success"><i class="bx bx-check-circle"></i> Active</span>
											<?php elseif ($s->status == 'transferred'): ?>
												<span class="badge bg-light-warning text-warning">Transferred</span>
											<?php else: ?>
												<span class="badge bg-light-secondary text-secondary"><?= ucfirst($s->status); ?></span>
											<?php endif; ?>
										</td>
										<td class="text-end">
											<div class="btn-group">
												<a href="<?= site_url('students/profile/' . $s->id); ?>" class="btn btn-sm btn-outline-primary" title="View Full Profile">
													<i class="bx bx-user font-16"></i>
												</a>
												<a href="<?= site_url('students/edit/' . $s->id); ?>" class="btn btn-sm btn-outline-secondary" title="Edit Student">
													<i class="bx bx-edit font-16"></i>
												</a>
												<a href="<?= site_url('students/delete/' . $s->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this student record?');" title="Delete">
													<i class="bx bx-trash font-16"></i>
												</a>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr>
									<td colspan="7" class="text-center py-4 text-muted">
										<i class="bx bx-info-circle fs-3 d-block mb-1"></i>
										No students found matching the selected filters.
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
