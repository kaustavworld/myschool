<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Student Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">My Fee Invoices & Receipts</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('student/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Invoices Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-receipt text-primary me-1"></i> My Term Fee Invoices & Payment Status</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Invoice No</th>
						<th>Invoice Particulars</th>
						<th>Total Invoiced</th>
						<th>Amount Paid</th>
						<th>Balance Due</th>
						<th>Due Date</th>
						<th>Status</th>
						<th class="text-end">Receipt</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($invoices)): ?>
						<?php foreach ($invoices as $inv): ?>
							<?php 
								$net = ($inv->total_amount + $inv->fine) - $inv->discount;
								$bal = max(0, $net - $inv->paid_amount);
							?>
							<tr>
								<td><span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($inv->invoice_no); ?></span></td>
								<td><strong class="text-dark font-14"><?= htmlspecialchars($inv->title); ?></strong></td>
								<td><strong>₹<?= number_format($net, 2); ?></strong></td>
								<td class="text-success fw-bold">₹<?= number_format($inv->paid_amount, 2); ?></td>
								<td><strong class="<?= ($bal > 0) ? 'text-danger' : 'text-muted'; ?>">₹<?= number_format($bal, 2); ?></strong></td>
								<td><span><?= date('d M Y', strtotime($inv->due_date)); ?></span></td>
								<td>
									<?php if ($inv->status === 'paid'): ?>
										<span class="badge bg-success"><i class="bx bx-check-circle"></i> Paid</span>
									<?php elseif ($inv->status === 'partially_paid'): ?>
										<span class="badge bg-warning text-dark"><i class="bx bx-time"></i> Partial</span>
									<?php elseif ($inv->status === 'overdue'): ?>
										<span class="badge bg-danger"><i class="bx bx-error"></i> Overdue</span>
									<?php else: ?>
										<span class="badge bg-secondary">Unpaid</span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<a href="<?= site_url('fees/receipt/' . $inv->id); ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Print Receipt">
										<i class="bx bx-printer me-1"></i> Receipt
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4 text-muted">No fee invoices assigned to your profile.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
