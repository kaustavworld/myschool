<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Fee Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Invoices & Payment Collections</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateInvoiceModal">
				<i class="bx bx-file me-1"></i> Generate Invoice
			</button>
			<a href="<?= site_url('fees/structures'); ?>" class="btn btn-outline-primary"><i class="bx bx-cog me-1"></i> Fee Structures</a>
			<a href="<?= site_url('fees/defaulters'); ?>" class="btn btn-outline-danger"><i class="bx bx-error-circle me-1"></i> Defaulters List</a>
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

<!-- Financial Stat Cards -->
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
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto">
						<i class='bx bxs-file-blank'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Collected</p>
						<h4 class="my-1 text-success">₹<?= number_format($summary->total_collected, 2); ?></h4>
						<p class="mb-0 font-13 text-success"><i class="bx bx-check-double"></i> <?= $summary->collection_rate; ?>% Collection Rate</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto">
						<i class='bx bxs-wallet'></i>
					</div>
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
						<p class="mb-0 font-13 text-danger"><i class="bx bx-time"></i> <?= $summary->overdue_count; ?> Overdue Bills</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-danger text-danger ms-auto">
						<i class='bx bxs-badge-dollar'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Paid Invoices</p>
						<h4 class="my-1 text-info"><?= $summary->paid_count; ?> / <?= $summary->total_invoices; ?></h4>
						<p class="mb-0 font-13 text-muted"><?= $summary->partial_count; ?> Partial &bull; <?= $summary->unpaid_count; ?> Unpaid</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto">
						<i class='bx bx-check-circle'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Filters Bar -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('fees'); ?>" class="row g-3 align-items-center">
			<div class="col-md-3">
				<label class="form-label small text-muted mb-1">Class</label>
				<select name="class_id" class="form-select form-select-sm">
					<option value="">All Classes</option>
					<?php foreach ($classes as $c): ?>
						<option value="<?= $c->id; ?>" <?= (isset($filters['class_id']) && $filters['class_id'] == $c->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($c->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label small text-muted mb-1">Payment Status</label>
				<select name="status" class="form-select form-select-sm">
					<option value="">All Statuses</option>
					<option value="paid" <?= (isset($filters['status']) && $filters['status'] == 'paid') ? 'selected' : ''; ?>>Paid</option>
					<option value="partially_paid" <?= (isset($filters['status']) && $filters['status'] == 'partially_paid') ? 'selected' : ''; ?>>Partially Paid</option>
					<option value="unpaid" <?= (isset($filters['status']) && $filters['status'] == 'unpaid') ? 'selected' : ''; ?>>Unpaid</option>
					<option value="overdue" <?= (isset($filters['status']) && $filters['status'] == 'overdue') ? 'selected' : ''; ?>>Overdue</option>
				</select>
			</div>
			<div class="col-md-4">
				<label class="form-label small text-muted mb-1">Search Student / Invoice No</label>
				<input type="text" name="search" class="form-control form-control-sm" placeholder="e.g. INV-2026 or Rahul..." value="<?= htmlspecialchars($filters['search'] ?: ''); ?>">
			</div>
			<div class="col-md-2 d-flex align-items-end pt-3">
				<button type="submit" class="btn btn-sm btn-primary w-100 me-2"><i class="bx bx-filter-alt"></i> Filter</button>
				<a href="<?= site_url('fees'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-reset"></i></a>
			</div>
		</form>
	</div>
</div>

<!-- Invoices Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-receipt text-primary me-1"></i> Student Fee Invoices (<?= count($invoices); ?> Records)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Invoice No</th>
						<th>Student Details</th>
						<th>Invoice Title</th>
						<th>Total Amount</th>
						<th>Paid Amount</th>
						<th>Due Balance</th>
						<th>Due Date</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($invoices)): ?>
						<?php foreach ($invoices as $inv): ?>
							<?php 
								$net_total = ($inv->total_amount + $inv->fine) - $inv->discount;
								$balance = max(0, $net_total - $inv->paid_amount);
							?>
							<tr>
								<td>
									<span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($inv->invoice_no); ?></span>
								</td>
								<td>
									<div class="fw-bold font-14"><?= htmlspecialchars($inv->student_first_name . ' ' . $inv->student_last_name); ?></div>
									<small class="text-muted"><?= htmlspecialchars($inv->class_name); ?> &bull; <?= htmlspecialchars($inv->admission_no); ?></small>
								</td>
								<td>
									<span class="font-14 fw-semibold"><?= htmlspecialchars($inv->title); ?></span>
								</td>
								<td>
									<strong class="text-dark font-14">₹<?= number_format($net_total, 2); ?></strong>
								</td>
								<td>
									<span class="text-success font-14 fw-semibold">₹<?= number_format($inv->paid_amount, 2); ?></span>
								</td>
								<td>
									<span class="fw-bold <?= ($balance > 0) ? 'text-danger' : 'text-muted'; ?> font-14">₹<?= number_format($balance, 2); ?></span>
								</td>
								<td>
									<span class="font-13 <?= (strtotime($inv->due_date) < time() && $inv->status !== 'paid') ? 'text-danger fw-bold' : 'text-muted'; ?>">
										<?= date('d M Y', strtotime($inv->due_date)); ?>
									</span>
								</td>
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
									<div class="btn-group">
										<?php if ($inv->status !== 'paid'): ?>
											<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#collectModal<?= $inv->id; ?>" title="Collect Payment">
												<i class="bx bx-dollar me-1"></i> Collect
											</button>
										<?php endif; ?>
										<a href="<?= site_url('fees/receipt/' . $inv->id); ?>" class="btn btn-sm btn-outline-info" title="View Receipt">
											<i class="bx bx-printer"></i>
										</a>
										<a href="<?= site_url('fees/delete_invoice/' . $inv->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this invoice?');" title="Delete">
											<i class="bx bx-trash"></i>
										</a>
									</div>

									<!-- Collect Payment Modal -->
									<div class="modal fade text-start" id="collectModal<?= $inv->id; ?>" tabindex="-1">
										<div class="modal-dialog">
											<div class="modal-content">
												<div class="modal-header">
													<h6 class="modal-title fw-bold"><i class="bx bx-credit-card text-success me-1"></i> Collect Fee Payment: <?= htmlspecialchars($inv->invoice_no); ?></h6>
													<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
												</div>
												<?= form_open('fees/collect'); ?>
													<input type="hidden" name="invoice_id" value="<?= $inv->id; ?>">
													<div class="modal-body">
														<div class="bg-light p-3 rounded mb-3 font-13">
															<div class="d-flex justify-content-between">
																<span>Student:</span>
																<strong><?= htmlspecialchars($inv->student_first_name . ' ' . $inv->student_last_name); ?></strong>
															</div>
															<div class="d-flex justify-content-between">
																<span>Net Invoiced:</span>
																<strong>₹<?= number_format($net_total, 2); ?></strong>
															</div>
															<div class="d-flex justify-content-between text-danger">
																<span>Remaining Balance Due:</span>
																<strong class="fs-6">₹<?= number_format($balance, 2); ?></strong>
															</div>
														</div>
														<div class="mb-3">
															<label class="form-label fw-semibold">Payment Amount (₹) <span class="text-danger">*</span></label>
															<input type="number" step="1" min="1" max="<?= $balance; ?>" name="amount" class="form-control fw-bold text-success fs-5" value="<?= $balance; ?>" required>
														</div>
														<div class="row g-2 mb-3">
															<div class="col-6">
																<label class="form-label fw-semibold">Payment Mode <span class="text-danger">*</span></label>
																<select name="payment_method" class="form-select" required>
																	<option value="cash">Cash (Fee Counter)</option>
																	<option value="online">Online (UPI / NetBanking / Razorpay)</option>
																	<option value="card">Debit / Credit Card</option>
																	<option value="cheque">Cheque / Demand Draft</option>
																	<option value="bank_transfer">Direct Bank Transfer</option>
																</select>
															</div>
															<div class="col-6">
																<label class="form-label fw-semibold">Reference / Txn ID</label>
																<input type="text" name="transaction_id" class="form-control" placeholder="e.g. TXN_987452">
															</div>
														</div>
														<div class="mb-3">
															<label class="form-label fw-semibold">Payment Notes / Receipt Remarks</label>
															<textarea name="notes" rows="2" class="form-control" placeholder="Received payment in full / partial installment..."></textarea>
														</div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
														<button type="submit" class="btn btn-success btn-sm"><i class="bx bx-check"></i> Record & Generate Receipt</button>
													</div>
												<?= form_close(); ?>
											</div>
										</div>
									</div>

								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="9" class="text-center py-4 text-muted">No invoices found for this filter.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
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
						<input type="text" name="title" class="form-control" placeholder="e.g. Term 2 Tuition & Activity Fee" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Fee Amount (₹) <span class="text-danger">*</span></label>
							<input type="number" step="10" name="total_amount" class="form-control fw-bold" placeholder="5000.00" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Due Date <span class="text-danger">*</span></label>
							<input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+15 days')); ?>" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Discount (₹)</label>
							<input type="number" step="10" name="discount" class="form-control" value="0.00">
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Late Fine (₹)</label>
							<input type="number" step="10" name="fine" class="form-control" value="0.00">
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
