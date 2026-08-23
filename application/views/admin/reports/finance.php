<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Reports</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('reports'); ?>">Reports</a></li>
				<li class="breadcrumb-item active" aria-current="page">Financial Revenue & Collections Report</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('reports'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Analytics Hub</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Financial KPI Cards -->
<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Invoiced Amount</p>
						<h4 class="my-1 text-primary">₹<?= number_format($finance->total_invoiced, 2); ?></h4>
						<p class="mb-0 font-13 text-muted">All Student Invoices</p>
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
						<p class="mb-0 text-secondary">Total Realized Collections</p>
						<h4 class="my-1 text-success">₹<?= number_format($finance->total_paid, 2); ?></h4>
						<p class="mb-0 font-13 text-success"><i class="bx bx-check-double"></i> <?= $finance->efficiency; ?>% Realization Rate</p>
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
						<h4 class="my-1 text-danger">₹<?= number_format($finance->total_dues, 2); ?></h4>
						<p class="mb-0 font-13 text-danger">Pending Payments</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-danger text-danger ms-auto"><i class='bx bx-time'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Invoices Log Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-receipt text-primary me-1"></i> Fee Invoices Financial Log (<?= count($invoices); ?> Records)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Invoice No</th>
						<th>Student Details</th>
						<th>Invoice Particulars</th>
						<th>Total Invoiced</th>
						<th>Paid Amount</th>
						<th>Outstanding Due</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($invoices as $inv): ?>
						<?php 
							$net = ($inv->total_amount + $inv->fine) - $inv->discount;
							$bal = max(0, $net - $inv->paid_amount);
						?>
						<tr>
							<td><span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($inv->invoice_no); ?></span></td>
							<td>
								<div class="fw-bold"><?= htmlspecialchars($inv->student_first_name . ' ' . $inv->student_last_name); ?></div>
								<small class="text-muted"><?= htmlspecialchars($inv->class_name); ?></small>
							</td>
							<td><strong><?= htmlspecialchars($inv->title); ?></strong></td>
							<td>₹<?= number_format($net, 2); ?></td>
							<td class="text-success fw-bold">₹<?= number_format($inv->paid_amount, 2); ?></td>
							<td><strong class="<?= ($bal > 0) ? 'text-danger' : 'text-muted'; ?>">₹<?= number_format($bal, 2); ?></strong></td>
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
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
