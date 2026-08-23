<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Staff & Students</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Leave Management & Approvals</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('leaves/apply'); ?>" class="btn btn-primary"><i class="bx bx-plus me-1"></i> Apply for Leave</a>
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

<!-- Stat Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-warning mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Pending Approval</p>
						<h4 class="my-1 text-warning"><?= $stats->pending; ?> Requests</h4>
						<p class="mb-0 font-13 text-muted">Awaiting Decision</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto"><i class='bx bx-time'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Approved Leaves</p>
						<h4 class="my-1 text-success"><?= $stats->approved; ?> Requests</h4>
						<p class="mb-0 font-13 text-success">Granted</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-check-circle'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-danger mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Rejected Requests</p>
						<h4 class="my-1 text-danger"><?= $stats->rejected; ?> Requests</h4>
						<p class="mb-0 font-13 text-danger">Declined</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-danger text-danger ms-auto"><i class='bx bx-x-circle'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Applications</p>
						<h4 class="my-1 text-primary"><?= $stats->total; ?> Records</h4>
						<p class="mb-0 font-13 text-muted">This Session</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bx-calendar-event'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Leave Requests Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-calendar-check text-primary me-1"></i> Leave Applications & Approval Workflow</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Applicant Name</th>
						<th>Role Type</th>
						<th>Leave Type</th>
						<th>Duration Dates</th>
						<th>Total Days</th>
						<th>Reason / Purpose</th>
						<th>Status</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($requests)): ?>
						<?php foreach ($requests as $r): ?>
							<tr>
								<td>
									<?php if ($r->user_type === 'teacher'): ?>
										<div class="fw-bold font-14 text-dark"><?= htmlspecialchars($r->teacher_first_name . ' ' . $r->teacher_last_name); ?></div>
										<small class="text-muted">ID: <?= htmlspecialchars($r->employee_id); ?></small>
									<?php else: ?>
										<div class="fw-bold font-14 text-dark"><?= htmlspecialchars($r->student_first_name . ' ' . $r->student_last_name); ?></div>
										<small class="text-muted">Adm: <?= htmlspecialchars($r->admission_no); ?> &bull; <?= htmlspecialchars($r->class_name); ?></small>
									<?php endif; ?>
								</td>
								<td>
									<span class="badge <?= ($r->user_type === 'teacher') ? 'bg-light-success text-success' : 'bg-light-primary text-primary'; ?> text-capitalize">
										<?= $r->user_type; ?>
									</span>
								</td>
								<td><span class="fw-semibold"><?= htmlspecialchars($r->leave_type_name); ?></span></td>
								<td>
									<span><?= date('d M', strtotime($r->start_date)); ?> - <?= date('d M Y', strtotime($r->end_date)); ?></span>
								</td>
								<td><span class="badge bg-light-info text-info fw-bold"><?= $r->total_days; ?> Day(s)</span></td>
								<td>
									<p class="mb-0 text-muted" style="max-width: 250px;"><?= htmlspecialchars($r->reason); ?></p>
									<?php if ($r->action_remarks): ?>
										<small class="text-primary d-block">Note: <?= htmlspecialchars($r->action_remarks); ?></small>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($r->status === 'approved'): ?>
										<span class="badge bg-success"><i class="bx bx-check"></i> Approved</span>
									<?php elseif ($r->status === 'rejected'): ?>
										<span class="badge bg-danger"><i class="bx bx-x"></i> Rejected</span>
									<?php else: ?>
										<span class="badge bg-warning text-dark"><i class="bx bx-time"></i> Pending</span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<?php if ($r->status === 'pending'): ?>
										<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#actionModal<?= $r->id; ?>">
											<i class="bx bx-edit me-1"></i> Review
										</button>

										<!-- Action Modal -->
										<div class="modal fade text-start" id="actionModal<?= $r->id; ?>" tabindex="-1">
											<div class="modal-dialog">
												<div class="modal-content">
													<div class="modal-header">
														<h6 class="modal-title fw-bold">Review Leave Request</h6>
														<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
													</div>
													<?= form_open('leaves/action'); ?>
														<input type="hidden" name="request_id" value="<?= $r->id; ?>">
														<div class="modal-body">
															<p class="font-13 mb-3">
																Applicant: <strong><?= ($r->user_type === 'teacher') ? htmlspecialchars($r->teacher_first_name . ' ' . $r->teacher_last_name) : htmlspecialchars($r->student_first_name . ' ' . $r->student_last_name); ?></strong><br>
																Reason: <em>"<?= htmlspecialchars($r->reason); ?>"</em>
															</p>
															<div class="mb-3">
																<label class="form-label fw-semibold">Decision <span class="text-danger">*</span></label>
																<div class="d-flex gap-3">
																	<label class="form-check-label text-success fw-bold">
																		<input type="radio" name="status" value="approved" class="form-check-input" checked> Approve Leave
																	</label>
																	<label class="form-check-label text-danger fw-bold">
																		<input type="radio" name="status" value="rejected" class="form-check-input"> Reject Leave
																	</label>
																</div>
															</div>
															<div class="mb-3">
																<label class="form-label fw-semibold">Review Remarks / Conditions</label>
																<textarea name="action_remarks" rows="2" class="form-control" placeholder="Optional approval remarks or reason for decline..."></textarea>
															</div>
														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
															<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Submit Decision</button>
														</div>
													<?= form_close(); ?>
												</div>
											</div>
										</div>

									<?php else: ?>
										<span class="text-muted font-12"><i class="bx bx-check-double"></i> Done</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4 text-muted">No leave requests found.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
