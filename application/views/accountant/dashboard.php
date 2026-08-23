<!-- Welcome Header -->
<div class="card radius-10 text-white mb-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
	<div class="card-body p-4">
		<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
			<div class="d-flex align-items-center">
				<div class="widgets-icons-2 rounded-circle bg-white text-success me-3">
					<i class='bx bx-dollar-circle'></i>
				</div>
				<div>
					<h4 class="mb-1 text-white fw-bold">Accountant & Finance Workspace 💼</h4>
					<p class="mb-0 text-white-50 font-14">Fee Invoicing, Payments, Collections & Real-Time Cash Desk</p>
				</div>
			</div>
			<div>
				<button type="button" class="btn btn-light text-success fw-bold px-3" data-bs-toggle="modal" data-bs-target="#generateInvoiceModal">
					<i class="bx bx-plus me-1"></i> New Invoice
				</button>
				<a href="<?= site_url('fees'); ?>" class="btn btn-outline-light ms-1">
					<i class="bx bx-list-ul me-1"></i> Fee Hub
				</a>
			</div>
		</div>
	</div>
</div>

<!-- Financial Metrics Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Invoiced</p>
						<h4 class="my-1 text-primary">₹<?= number_format($summary->total_invoiced, 2); ?></h4>
						<p class="mb-0 font-13 text-muted"><?= $summary->total_invoices; ?> Total Invoices</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bx-receipt'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Collections</p>
						<h4 class="my-1 text-success">₹<?= number_format($summary->total_collected, 2); ?></h4>
						<p class="mb-0 font-13 text-success"><i class="bx bx-check-double"></i> <?= $summary->collection_rate; ?>% Realized</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-wallet'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-danger mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Outstanding Dues</p>
						<h4 class="my-1 text-danger">₹<?= number_format($summary->total_dues, 2); ?></h4>
						<p class="mb-0 font-13 text-danger"><i class="bx bx-time"></i> <?= $summary->overdue_count; ?> Overdue</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-danger text-danger ms-auto"><i class='bx bx-error-circle'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Fully Paid</p>
						<h4 class="my-1 text-info"><?= $summary->paid_count; ?> Accounts</h4>
						<p class="mb-0 font-13 text-muted"><?= $summary->partial_count; ?> Partial &bull; <?= $summary->unpaid_count; ?> Unpaid</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-check-circle'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Two Columns: Invoices & Recent Payment Transactions -->
<div class="row">
	<!-- Left: Active Invoices -->
	<div class="col-12 col-lg-8">
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<div class="d-flex align-items-center justify-content-between">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-receipt text-primary me-1"></i> Fee Invoices</h6>
					</div>
					<div>
						<a href="<?= site_url('fees'); ?>" class="btn btn-sm btn-outline-primary">View All Invoices</a>
					</div>
				</div>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0 font-13">
						<thead class="table-light">
							<tr>
								<th>Invoice</th>
								<th>Student</th>
								<th>Amount</th>
								<th>Paid</th>
								<th>Due</th>
								<th>Status</th>
								<th class="text-end">Action</th>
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
										<td><span class="badge bg-light-primary text-primary fw-bold"><?= htmlspecialchars($inv->invoice_no); ?></span></td>
										<td>
											<div class="fw-bold"><?= htmlspecialchars($inv->student_first_name . ' ' . $inv->student_last_name); ?></div>
											<small class="text-muted"><?= htmlspecialchars($inv->class_name); ?></small>
										</td>
										<td>₹<?= number_format($net, 2); ?></td>
										<td class="text-success fw-bold">₹<?= number_format($inv->paid_amount, 2); ?></td>
										<td class="fw-bold <?= ($bal > 0) ? 'text-danger' : 'text-muted'; ?>">₹<?= number_format($bal, 2); ?></td>
										<td>
											<?php if ($inv->status === 'paid'): ?>
												<span class="badge bg-success">Paid</span>
											<?php elseif ($inv->status === 'partially_paid'): ?>
												<span class="badge bg-warning text-dark">Partial</span>
											<?php elseif ($inv->status === 'overdue'): ?>
												<span class="badge bg-danger">Overdue</span>
											<?php else: ?>
												<span class="badge bg-secondary">Unpaid</span>
											<?php endif; ?>
										</td>
										<td class="text-end">
											<a href="<?= site_url('fees/receipt/' . $inv->id); ?>" class="btn btn-sm btn-outline-info" title="View / Print Receipt">
												<i class="bx bx-printer"></i>
											</a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="7" class="text-center py-3 text-muted">No invoices generated yet.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- Right: Recent Payment Receipts Log -->
	<div class="col-12 col-lg-4">
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-check-shield text-success me-1"></i> Recent Payment Receipts</h6>
			</div>
			<div class="card-body p-0">
				<div class="list-group list-group-flush">
					<?php if (!empty($recent_payments)): ?>
						<?php foreach ($recent_payments as $pay): ?>
							<div class="list-group-item px-3 py-2">
								<div class="d-flex justify-content-between align-items-center mb-1">
									<strong class="text-primary font-13"><?= htmlspecialchars($pay->payment_no); ?></strong>
									<span class="badge bg-success font-13">₹<?= number_format($pay->amount, 2); ?></span>
								</div>
								<div class="font-12 text-dark fw-semibold"><?= htmlspecialchars($pay->student_first_name . ' ' . $pay->student_last_name); ?></div>
								<div class="d-flex justify-content-between align-items-center font-11 text-muted">
									<span>Mode: <?= ucfirst($pay->payment_method); ?></span>
									<span><?= date('d M, h:i A', strtotime($pay->payment_date)); ?></span>
								</div>
							</div>
						<?php endforeach; ?>
					<?php else: ?>
						<div class="p-3 text-center text-muted small">No payment transactions recorded yet.</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Generate Invoice Modal -->
<div class="modal fade" id="generateInvoiceModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-file text-primary me-1"></i> Generate Student Fee Invoice</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('fees/generate'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Select Student <span class="text-danger">*</span></label>
						<select name="student_id" class="form-select" required>
							<option value="">-- Choose Student --</option>
							<?php foreach ($students as $s): ?>
								<option value="<?= $s->id; ?>">
									<?= htmlspecialchars($s->first_name . ' ' . $s->last_name); ?> (<?= htmlspecialchars($s->admission_no); ?> &bull; <?= htmlspecialchars($s->class_name); ?>)
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Invoice Title <span class="text-danger">*</span></label>
						<input type="text" name="title" class="form-control" placeholder="e.g. Term 2 Tuition Fee" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
							<input type="number" step="10" name="total_amount" class="form-control fw-bold" placeholder="5000.00" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Due Date <span class="text-danger">*</span></label>
							<input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+15 days')); ?>" required>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Generate Invoice</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>