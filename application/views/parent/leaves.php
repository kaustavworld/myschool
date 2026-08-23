<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Parent Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('parent/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Child Leave Applications</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#applyChildLeaveModal">
			<i class="bx bx-plus me-1"></i> Apply Leave for Child
		</button>
		<a href="<?= site_url('parent/dashboard'); ?>" class="btn btn-outline-secondary ms-1"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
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

<!-- Child Selector if multiple -->
<?php if (count($children) > 1): ?>
	<div class="card radius-10 mb-3">
		<div class="card-body py-2">
			<div class="d-flex align-items-center gap-2">
				<span class="fw-bold text-dark me-2">Select Child:</span>
				<?php foreach ($children as $c): ?>
					<a href="<?= site_url('parent/leaves/' . $c->id); ?>" class="btn btn-sm <?= ($student->id == $c->id) ? 'btn-primary' : 'btn-outline-secondary'; ?>">
						<?= htmlspecialchars($c->first_name . ' ' . $c->last_name); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
<?php endif; ?>

<!-- Leaves Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-calendar text-primary me-1"></i> Leave Applications History: <?= htmlspecialchars($student->first_name); ?></h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Leave Type</th>
						<th>From Date</th>
						<th>To Date</th>
						<th>Days</th>
						<th>Reason / Cause</th>
						<th>Status</th>
						<th>School Decision Remarks</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($requests)): ?>
						<?php foreach ($requests as $req): ?>
							<tr>
								<td><strong class="text-dark font-14"><?= htmlspecialchars($req->leave_type_name); ?></strong></td>
								<td><?= date('d M Y', strtotime($req->start_date)); ?></td>
								<td><?= date('d M Y', strtotime($req->end_date)); ?></td>
								<td><span class="badge bg-light-info text-info fw-bold"><?= $req->total_days; ?> Day(s)</span></td>
								<td><span class="text-muted"><?= htmlspecialchars($req->reason); ?></span></td>
								<td>
									<?php if ($req->status === 'approved'): ?>
										<span class="badge bg-success"><i class="bx bx-check"></i> Approved</span>
									<?php elseif ($req->status === 'rejected'): ?>
										<span class="badge bg-danger"><i class="bx bx-x"></i> Rejected</span>
									<?php else: ?>
										<span class="badge bg-warning text-dark"><i class="bx bx-time"></i> Pending</span>
									<?php endif; ?>
								</td>
								<td>
									<small class="text-secondary"><?= htmlspecialchars($req->action_remarks ?: '-'); ?></small>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="7" class="text-center py-4 text-muted">No leave applications found for your child.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Apply Child Leave Modal -->
<div class="modal fade" id="applyChildLeaveModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-calendar-plus text-primary me-1"></i> Apply Leave for <?= htmlspecialchars($student->first_name); ?></h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('parent_portal/apply_leave/' . $student->id); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Leave Type <span class="text-danger">*</span></label>
						<select name="leave_type_id" class="form-select" required>
							<?php foreach ($leave_types as $lt): ?>
								<option value="<?= $lt->id; ?>"><?= htmlspecialchars($lt->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">From Date <span class="text-danger">*</span></label>
							<input type="date" name="start_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')); ?>" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">To Date <span class="text-danger">*</span></label>
							<input type="date" name="end_date" class="form-control" value="<?= date('Y-m-d', strtotime('+2 days')); ?>" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Reason for Absence <span class="text-danger">*</span></label>
						<textarea name="reason" rows="3" class="form-control" placeholder="Provide reason for absence (fever, family function, travel)..." required></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-send"></i> Submit Application</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
