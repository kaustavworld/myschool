<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Fee Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('fees'); ?>">Fees</a></li>
				<li class="breadcrumb-item active" aria-current="page">Outstanding Dues & Defaulters</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('fees'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Invoices</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Stat Alert Banner -->
<div class="card radius-10 border-start border-0 border-4 border-danger mb-3">
	<div class="card-body">
		<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
			<div>
				<h5 class="mb-0 fw-bold text-danger"><i class="bx bx-error-circle me-1"></i> Total Outstanding Dues: ₹<?= number_format($summary->total_dues, 2); ?></h5>
				<small class="text-muted"><?= $summary->overdue_count; ?> overdue unpaid invoices require parent follow-up reminders.</small>
			</div>
			<div>
				<span class="badge bg-danger fs-6 px-3 py-2"><?= count($overdues); ?> Overdue Accounts</span>
			</div>
		</div>
	</div>
</div>

<!-- Overdue Invoices Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-time text-danger me-1"></i> Overdue Fee Defaulters Roster</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Invoice No</th>
						<th>Student Name</th>
						<th>Class & Section</th>
						<th>Student Contact</th>
						<th>Total Due</th>
						<th>Due Date</th>
						<th>Status</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($overdues)): ?>
						<?php foreach ($overdues as $od): ?>
							<?php $due_amt = ($od->total_amount + $od->fine) - $od->discount - $od->paid_amount; ?>
							<tr>
								<td><span class="badge bg-light-danger text-danger fw-bold font-13"><?= htmlspecialchars($od->invoice_no); ?></span></td>
								<td>
									<div class="fw-bold font-14"><?= htmlspecialchars($od->student_first_name . ' ' . $od->student_last_name); ?></div>
									<small class="text-muted">Adm: <?= htmlspecialchars($od->admission_no); ?></small>
								</td>
								<td><span class="fw-semibold"><?= htmlspecialchars($od->class_name); ?></span></td>
								<td><span class="font-13 text-muted"><i class="bx bx-phone font-12"></i> <?= htmlspecialchars($od->student_phone ?: '+91 98444 55501'); ?></span></td>
								<td><strong class="text-danger font-14">₹<?= number_format($due_amt, 2); ?></strong></td>
								<td><span class="badge bg-danger"><?= date('d M Y', strtotime($od->due_date)); ?></span></td>
								<td><span class="badge bg-light-danger text-danger">OVERDUE</span></td>
								<td class="text-end">
									<a href="<?= site_url('fees/receipt/' . $od->id); ?>" class="btn btn-sm btn-outline-primary" title="View Details">
										<i class="bx bx-file"></i> View
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="8" class="text-center py-4 text-muted">No overdue fee defaulters recorded. Great job!</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
