<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Faculty</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">Teacher Directory</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<div class="btn-group">
					<a href="<?= site_url('teachers/create'); ?>" class="btn btn-primary"><i class="bx bx-user-plus me-1"></i> Add New Teacher</a>
					<a href="<?= site_url('teachers/allocations'); ?>" class="btn btn-outline-primary"><i class="bx bx-book-reader me-1"></i> Subject Allocations</a>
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

		<!-- Search / Filter Card -->
		<div class="card radius-10">
			<div class="card-body">
				<form method="GET" action="<?= site_url('teachers'); ?>" class="row g-3 align-items-center">
					<div class="col-md-3">
						<label class="form-label small text-muted mb-1">Status</label>
						<select name="status" class="form-select form-select-sm">
							<option value="">All Statuses</option>
							<option value="active" <?= (isset($filters['status']) && $filters['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
							<option value="on_leave" <?= (isset($filters['status']) && $filters['status'] == 'on_leave') ? 'selected' : ''; ?>>On Leave</option>
							<option value="inactive" <?= (isset($filters['status']) && $filters['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
						</select>
					</div>
					<div class="col-md-6">
						<label class="form-label small text-muted mb-1">Search Teacher / Employee ID / Designation</label>
						<input type="text" name="search" class="form-control form-select-sm" placeholder="Name, employee ID, specialization..." value="<?= htmlspecialchars(isset($filters['search']) ? $filters['search'] : ''); ?>">
					</div>
					<div class="col-md-3 d-flex align-items-end pt-3">
						<button type="submit" class="btn btn-sm btn-primary w-100 me-2"><i class="bx bx-filter-alt"></i> Filter</button>
						<a href="<?= site_url('teachers'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-reset"></i></a>
					</div>
				</form>
			</div>
		</div>

		<!-- Teacher Directory Cards & Table -->
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-user-voice me-1 text-primary"></i> Teaching Faculty Staff (<?= count($teachers); ?> teachers)</h6>
					</div>
					<div class="ms-auto">
						<a href="<?= site_url('teachers/allocations'); ?>" class="btn btn-sm btn-outline-primary"><i class="bx bx-git-commit me-1"></i> Manage Class Allocations</a>
					</div>
				</div>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>Teacher / Faculty</th>
								<th>Employee ID</th>
								<th>Designation & Qualification</th>
								<th>Experience</th>
								<th>Assigned Classes</th>
								<th>Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($teachers)): ?>
								<?php foreach ($teachers as $t): ?>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<img src="<?= base_url($t->photo ?: 'assets/images/avatars/avatar-2.png'); ?>" class="rounded-circle p-1 border" width="45" height="45" alt="Teacher Photo">
												<div class="ms-2">
													<h6 class="mb-0 font-14 fw-bold">
														<a href="<?= site_url('teachers/profile/' . $t->id); ?>" class="text-dark">
															<?= htmlspecialchars($t->first_name . ' ' . $t->last_name); ?>
														</a>
													</h6>
													<p class="mb-0 font-13 text-muted"><?= htmlspecialchars($t->email); ?></p>
												</div>
											</div>
										</td>
										<td>
											<span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($t->employee_id); ?></span>
										</td>
										<td>
											<div class="fw-semibold text-dark"><?= htmlspecialchars($t->designation ?: 'Teacher'); ?></div>
											<small class="text-muted"><?= htmlspecialchars($t->qualification ?: 'B.Ed / M.Sc'); ?></small>
										</td>
										<td>
											<span class="badge bg-light-secondary text-secondary"><?= htmlspecialchars($t->experience_years ?: '5+ Years'); ?></span>
										</td>
										<td>
											<span class="badge bg-light-info text-info"><i class="bx bx-book-bookmark"></i> <?= $t->total_subjects_assigned; ?> Subjects</span>
											<span class="badge bg-light-dark text-dark ms-1"><i class="bx bx-door-open"></i> <?= $t->total_classes_assigned; ?> Classes</span>
										</td>
										<td>
											<?php if ($t->status == 'active'): ?>
												<span class="badge bg-light-success text-success"><i class="bx bx-check-circle"></i> Active</span>
											<?php elseif ($t->status == 'on_leave'): ?>
												<span class="badge bg-light-warning text-warning">On Leave</span>
											<?php else: ?>
												<span class="badge bg-light-secondary text-secondary"><?= ucfirst($t->status); ?></span>
											<?php endif; ?>
										</td>
										<td class="text-end">
											<div class="btn-group">
												<a href="<?= site_url('teachers/profile/' . $t->id); ?>" class="btn btn-sm btn-outline-primary" title="View Profile">
													<i class="bx bx-user font-16"></i>
												</a>
												<a href="<?= site_url('teachers/edit/' . $t->id); ?>" class="btn btn-sm btn-outline-secondary" title="Edit">
													<i class="bx bx-edit font-16"></i>
												</a>
												<a href="<?= site_url('teachers/delete/' . $t->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this teacher profile?');" title="Delete">
													<i class="bx bx-trash font-16"></i>
												</a>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr>
									<td colspan="7" class="text-center py-4 text-muted">
										No teachers found matching your criteria.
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
