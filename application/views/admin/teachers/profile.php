<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Faculty</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item"><a href="<?= site_url('teachers'); ?>">Teachers</a></li>
						<li class="breadcrumb-item active" aria-current="page">Teacher Profile</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<div class="btn-group">
					<a href="<?= site_url('teachers/edit/' . $teacher->id); ?>" class="btn btn-primary"><i class="bx bx-edit me-1"></i> Edit Profile</a>
					<a href="<?= site_url('teachers/allocations?teacher_id=' . $teacher->id); ?>" class="btn btn-outline-primary"><i class="bx bx-book-bookmark me-1"></i> Manage Allocations</a>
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

		<div class="container-fluid p-0">
			<div class="main-body">
				<div class="row">
					<!-- Left Profile Card -->
					<div class="col-lg-4">
						<div class="card radius-10">
							<div class="card-body">
								<div class="d-flex flex-column align-items-center text-center">
									<img src="<?= base_url($teacher->photo ?: 'assets/images/avatars/avatar-2.png'); ?>" alt="Teacher Photo" class="rounded-circle p-1 bg-primary" width="110" height="110">
									<div class="mt-3">
										<h5 class="mb-1 fw-bold"><?= htmlspecialchars($teacher->first_name . ' ' . $teacher->last_name); ?></h5>
										<p class="text-muted mb-2 font-14">
											<span class="badge bg-light-primary text-primary px-3 py-1 fs-6">
												<?= htmlspecialchars($teacher->designation ?: 'Faculty Teacher'); ?>
											</span>
										</p>
										<p class="text-secondary font-13 mb-3">Employee ID: <strong><?= htmlspecialchars($teacher->employee_id); ?></strong></p>
										
										<div class="d-flex justify-content-center gap-2">
											<span class="badge bg-success px-3 py-2 text-capitalize"><i class="bx bx-check-circle me-1"></i> <?= $teacher->status; ?> Faculty</span>
										</div>
									</div>
								</div>
								<hr class="my-4" />
								<ul class="list-group list-group-flush">
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-envelope me-2 font-18 text-primary'></i> Email (Login ID)</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($teacher->email); ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-phone me-2 font-18 text-primary'></i> Phone Number</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($teacher->phone ?: 'N/A'); ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-calendar me-2 font-18 text-primary'></i> Joining Date</span>
										<span class="fw-semibold text-dark"><?= $teacher->joining_date ? date('d M Y', strtotime($teacher->joining_date)) : 'N/A'; ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-money me-2 font-18 text-primary'></i> Monthly Salary</span>
										<span class="fw-semibold text-success">₹<?= number_format($teacher->salary, 2); ?></span>
									</li>
								</ul>
							</div>
						</div>
					</div>

					<!-- Right Details Section -->
					<div class="col-lg-8">
						<!-- Academic Allocations Card -->
						<div class="card radius-10 mb-3">
							<div class="card-header bg-transparent border-bottom">
								<div class="d-flex align-items-center">
									<div>
										<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-book-bookmark me-2"></i>Assigned Classes & Subjects Matrix (<?= count($allocations); ?> Allocations)</h6>
									</div>
									<div class="ms-auto">
										<a href="<?= site_url('teachers/allocations'); ?>" class="btn btn-sm btn-outline-primary"><i class="bx bx-plus"></i> Add Allocation</a>
									</div>
								</div>
							</div>
							<div class="card-body p-0">
								<div class="table-responsive">
									<table class="table table-hover align-middle mb-0">
										<thead class="table-light">
											<tr>
												<th>Class & Section</th>
												<th>Subject</th>
												<th>Subject Code</th>
												<th>Type</th>
												<th class="text-end">Actions</th>
											</tr>
										</thead>
										<tbody>
											<?php if (!empty($allocations)): ?>
												<?php foreach ($allocations as $al): ?>
													<tr>
														<td>
															<span class="fw-bold text-primary"><?= htmlspecialchars($al->class_name); ?></span>
															<span class="badge bg-light-secondary text-secondary ms-1">Sec: <?= htmlspecialchars($al->section_name ?: 'All'); ?></span>
														</td>
														<td>
															<span class="fw-semibold"><?= htmlspecialchars($al->subject_name); ?></span>
														</td>
														<td>
															<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($al->subject_code ?: 'N/A'); ?></span>
														</td>
														<td class="text-capitalize"><?= htmlspecialchars($al->subject_type); ?></td>
														<td class="text-end">
															<a href="<?= site_url('teachers/delete_allocation/' . $al->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this subject assignment?');" title="Remove Allocation">
																<i class="bx bx-trash"></i>
															</a>
														</td>
													</tr>
												<?php endforeach; ?>
											<?php else: ?>
												<tr>
													<td colspan="5" class="text-center py-3 text-muted">
														No classes or subjects assigned to this teacher yet. 
														<a href="<?= site_url('teachers/allocations'); ?>">Click here to assign</a>.
													</td>
												</tr>
											<?php endif; ?>
										</tbody>
									</table>
								</div>
							</div>
						</div>

						<!-- Qualifications & Bio Card -->
						<div class="card radius-10">
							<div class="card-header bg-transparent border-bottom">
								<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-award me-2"></i>Professional Background & Qualifications</h6>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-borderless">
										<tbody>
											<tr>
												<th style="width: 25%;" class="text-muted">Qualifications:</th>
												<td class="fw-semibold"><?= htmlspecialchars($teacher->qualification ?: 'B.Ed / M.Sc'); ?></td>
												<th style="width: 25%;" class="text-muted">Experience:</th>
												<td><span class="badge bg-light-info text-info"><?= htmlspecialchars($teacher->experience_years ?: '5 Years'); ?></span></td>
											</tr>
											<tr>
												<th class="text-muted">Specialization:</th>
												<td colspan="3" class="fw-semibold"><?= htmlspecialchars($teacher->specialization ?: 'General Sciences and Mathematics'); ?></td>
											</tr>
											<tr>
												<th class="text-muted">Residential Address:</th>
												<td colspan="3"><?= htmlspecialchars($teacher->address ?: '14 North Park, Green Valley'); ?></td>
											</tr>
											<tr>
												<th class="text-muted">Emergency Contact:</th>
												<td colspan="3" class="text-danger fw-bold"><i class="bx bx-phone-call me-1"></i> <?= htmlspecialchars($teacher->emergency_contact ?: '+91 98222 33399'); ?></td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>

	</div>
</div>
