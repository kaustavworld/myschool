<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Teacher Workspace</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('teacher/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">My Leave Requests & Balance</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('leaves/apply'); ?>" class="btn btn-primary"><i class="bx bx-plus me-1"></i> Apply for Leave</a>
		<a href="<?= site_url('teacher/dashboard'); ?>" class="btn btn-outline-secondary ms-1"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Leave History Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-calendar text-primary me-1"></i> My Leave Applications History</h6>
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
						<th>Reason / Purpose</th>
						<th>Status</th>
						<th>Principal Decision / Notes</th>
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
									<small class="text-secondary"><?= htmlspecialchars($req->action_remarks ?: 'Under review'); ?></small>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="7" class="text-center py-4 text-muted">No leave requests found.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
