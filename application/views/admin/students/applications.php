<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Students</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item"><a href="<?= site_url('students'); ?>">Students</a></li>
						<li class="breadcrumb-item active" aria-current="page">Admission Applications Workflow</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('students/create'); ?>" class="btn btn-primary"><i class="bx bx-plus me-1"></i> Direct Admission</a>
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

		<!-- Workflow Explanation Bar -->
		<div class="card radius-10 bg-light-primary border-primary mb-3">
			<div class="card-body py-3">
				<div class="d-flex align-items-center">
					<div class="font-35 text-primary"><i class='bx bx-git-repo-forked'></i></div>
					<div class="ms-3">
						<h6 class="mb-0 fw-bold text-primary">Student Admission Workflow Pipeline</h6>
						<p class="mb-0 text-secondary font-13">
							<strong>1. Applied</strong> &rarr; 
							<strong>2. Application Review</strong> &rarr; 
							<strong>3. Approved</strong> &rarr; 
							<strong>4. Assign Class & Section</strong> &rarr; 
							<strong>5. Generate Student ID & Enrolled</strong>
						</p>
					</div>
				</div>
			</div>
		</div>

		<!-- Filter Tabs -->
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-list-ul me-1 text-primary"></i> Applications List (<?= count($applications); ?> records)</h6>
					</div>
					<div class="ms-auto">
						<div class="btn-group btn-group-sm">
							<a href="<?= site_url('students/applications'); ?>" class="btn <?= empty($filters['status']) ? 'btn-primary' : 'btn-outline-secondary'; ?>">All</a>
							<a href="<?= site_url('students/applications?status=applied'); ?>" class="btn <?= (isset($filters['status']) && $filters['status'] == 'applied') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Applied</a>
							<a href="<?= site_url('students/applications?status=under_review'); ?>" class="btn <?= (isset($filters['status']) && $filters['status'] == 'under_review') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Under Review</a>
							<a href="<?= site_url('students/applications?status=approved'); ?>" class="btn <?= (isset($filters['status']) && $filters['status'] == 'approved') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Approved</a>
							<a href="<?= site_url('students/applications?status=enrolled'); ?>" class="btn <?= (isset($filters['status']) && $filters['status'] == 'enrolled') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Enrolled</a>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>App No</th>
								<th>Applicant Student</th>
								<th>Applying Class</th>
								<th>Parent / Guardian</th>
								<th>Applied Date</th>
								<th>Workflow Status</th>
								<th class="text-end">Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($applications)): ?>
								<?php foreach ($applications as $app): ?>
									<tr>
										<td>
											<span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($app->application_no); ?></span>
										</td>
										<td>
											<div class="fw-bold font-14"><?= htmlspecialchars($app->student_first_name . ' ' . $app->student_last_name); ?></div>
											<small class="text-muted text-capitalize"><?= htmlspecialchars($app->gender); ?> | DOB: <?= $app->dob ? date('d M Y', strtotime($app->dob)) : 'N/A'; ?></small>
										</td>
										<td>
											<span class="fw-semibold text-primary"><?= htmlspecialchars($app->class_name ?: 'Class 8'); ?></span>
										</td>
										<td>
											<div><?= htmlspecialchars($app->parent_name); ?></div>
											<small class="text-muted"><i class="bx bx-phone font-12"></i> <?= htmlspecialchars($app->parent_phone); ?></small>
										</td>
										<td>
											<span class="font-13 text-muted"><?= date('d M Y', strtotime($app->created_at)); ?></span>
										</td>
										<td>
											<?php if ($app->status == 'applied'): ?>
												<span class="badge bg-light-warning text-warning"><i class="bx bx-time"></i> Applied</span>
											<?php elseif ($app->status == 'under_review'): ?>
												<span class="badge bg-light-info text-info"><i class="bx bx-search"></i> Under Review</span>
											<?php elseif ($app->status == 'approved'): ?>
												<span class="badge bg-light-success text-success"><i class="bx bx-check-circle"></i> Approved</span>
											<?php elseif ($app->status == 'enrolled'): ?>
												<span class="badge bg-success text-white"><i class="bx bx-badge-check"></i> Enrolled</span>
											<?php elseif ($app->status == 'rejected'): ?>
												<span class="badge bg-light-danger text-danger"><i class="bx bx-x"></i> Rejected</span>
											<?php endif; ?>
										</td>
										<td class="text-end">
											<div class="btn-group">
												<!-- Review Button -->
												<button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reviewModal<?= $app->id; ?>">
													<i class="bx bx-edit-alt font-14 me-1"></i> Review
												</button>

												<!-- Enroll Button if Approved -->
												<?php if ($app->status == 'approved'): ?>
													<button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#enrollModal<?= $app->id; ?>">
														<i class="bx bx-user-check font-14 me-1"></i> Enroll Student
													</button>
												<?php endif; ?>
											</div>

											<!-- Review Modal -->
											<div class="modal fade text-start" id="reviewModal<?= $app->id; ?>" tabindex="-1">
												<div class="modal-dialog">
													<div class="modal-content">
														<div class="modal-header">
															<h6 class="modal-content-title fw-bold">Review Application: <?= htmlspecialchars($app->application_no); ?></h6>
															<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
														</div>
														<?= form_open('students/update_application_status/' . $app->id); ?>
															<div class="modal-body">
																<div class="mb-3">
																	<label class="form-label fw-semibold">Applicant</label>
																	<input type="text" class="form-control" value="<?= htmlspecialchars($app->student_first_name . ' ' . $app->student_last_name); ?> (Applying for <?= htmlspecialchars($app->class_name); ?>)" disabled>
																</div>
																<div class="mb-3">
																	<label class="form-label fw-semibold">Update Status</label>
																	<select name="status" class="form-select">
																		<option value="applied" <?= ($app->status == 'applied') ? 'selected' : ''; ?>>Applied (New)</option>
																		<option value="under_review" <?= ($app->status == 'under_review') ? 'selected' : ''; ?>>Under Review</option>
																		<option value="approved" <?= ($app->status == 'approved') ? 'selected' : ''; ?>>Approved (Ready for Enrollment)</option>
																		<option value="rejected" <?= ($app->status == 'rejected') ? 'selected' : ''; ?>>Rejected</option>
																	</select>
																</div>
																<div class="mb-3">
																	<label class="form-label fw-semibold">Reviewer Notes</label>
																	<textarea name="notes" rows="3" class="form-control" placeholder="Interview remarks, required documents..."><?= htmlspecialchars($app->notes ?: ''); ?></textarea>
																</div>
															</div>
															<div class="modal-footer">
																<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
																<button type="submit" class="btn btn-primary btn-sm">Save Status</button>
															</div>
														<?= form_close(); ?>
													</div>
												</div>
											</div>

											<!-- Enroll Modal -->
											<?php if ($app->status == 'approved'): ?>
												<div class="modal fade text-start" id="enrollModal<?= $app->id; ?>" tabindex="-1">
													<div class="modal-dialog">
														<div class="modal-content">
															<div class="modal-header bg-light-success">
																<h6 class="modal-content-title fw-bold text-success"><i class="bx bx-user-check me-1"></i> Enroll <?= htmlspecialchars($app->student_first_name); ?></h6>
																<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
															</div>
															<?= form_open('students/enroll_applicant/' . $app->id); ?>
																<div class="modal-body">
																	<div class="alert alert-info border-0 bg-light-info text-info small py-2 mb-3">
																		This action creates the official student record and generates their unique Admission Number.
																	</div>
																	<div class="mb-3">
																		<label class="form-label fw-semibold">Assign Class <span class="text-danger">*</span></label>
																		<select name="class_id" class="form-select" required>
																			<?php foreach ($classes as $c): ?>
																				<option value="<?= $c->id; ?>" <?= ($app->applying_class_id == $c->id) ? 'selected' : ''; ?>>
																					<?= htmlspecialchars($c->name); ?>
																				</option>
																			<?php endforeach; ?>
																		</select>
																	</div>
																	<div class="mb-3">
																		<label class="form-label fw-semibold">Assign Section</label>
																		<select name="section_id" class="form-select">
																			<option value="">Auto Section (A)</option>
																			<option value="1">Section A</option>
																			<option value="2">Section B</option>
																		</select>
																	</div>
																	<div class="mb-3">
																		<label class="form-label fw-semibold">Assign Roll Number</label>
																		<input type="text" name="roll_no" class="form-control" placeholder="e.g. 105" value="10<?= rand(3, 9); ?>">
																	</div>
																</div>
																<div class="modal-footer">
																	<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
																	<button type="submit" class="btn btn-success btn-sm"><i class="bx bx-check"></i> Confirm & Enroll</button>
																</div>
															<?= form_close(); ?>
														</div>
													</div>
												</div>
											<?php endif; ?>

										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr>
									<td colspan="7" class="text-center py-4 text-muted">
										<i class="bx bx-info-circle fs-3 d-block mb-1"></i>
										No applications found matching the filter.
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
