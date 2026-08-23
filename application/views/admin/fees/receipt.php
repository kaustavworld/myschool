<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 d-print-none">
	<div class="breadcrumb-title pe-3">Fee Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('fees'); ?>">Fees</a></li>
				<li class="breadcrumb-item active" aria-current="page">Payment Receipt</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" onclick="window.print();">
			<i class="bx bx-printer me-1"></i> Print Receipt
		</button>
		<a href="<?= site_url('fees'); ?>" class="btn btn-outline-secondary ms-1"><i class="bx bx-arrow-back me-1"></i> Invoices</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Official Receipt Container (Print-Ready) -->
<div class="card radius-10 border shadow-sm p-4 bg-white mx-auto" style="max-width: 800px;" id="receiptPrintArea">
	<!-- School Header -->
	<div class="border-bottom pb-3 mb-3 text-center">
		<div class="d-flex align-items-center justify-content-center gap-3 mb-2">
			<img src="<?= base_url('assets/images/logo-icon.png'); ?>" width="50" alt="Logo">
			<div>
				<h3 class="mb-0 fw-bold text-uppercase text-primary">Greenwood International School</h3>
				<p class="mb-0 text-muted font-12">12 Lake View Road, Kolkata &bull; Ph: +91 33 2244 5500 &bull; accounts@greenwood.edu</p>
			</div>
		</div>
		<div class="bg-light py-1 px-3 d-inline-block rounded border">
			<h6 class="mb-0 fw-bold text-dark text-uppercase font-14">
				OFFICIAL FEE PAYMENT RECEIPT
			</h6>
		</div>
	</div>

	<!-- Receipt Meta Info -->
	<div class="d-flex justify-content-between align-items-center mb-3 font-13 pb-2 border-bottom">
		<div>
			<span class="text-muted">Receipt Number:</span>
			<strong class="text-primary font-14 ms-1"><?= htmlspecialchars($payment->payment_no); ?></strong>
		</div>
		<div>
			<span class="text-muted">Payment Date:</span>
			<strong><?= date('d M Y, h:i A', strtotime($payment->payment_date)); ?></strong>
		</div>
	</div>

	<!-- Student & Billing Info Table -->
	<div class="table-responsive mb-3">
		<table class="table table-bordered table-sm font-13 align-middle mb-0">
			<tbody>
				<tr>
					<th class="bg-light" style="width: 20%;">Student Name:</th>
					<td class="fw-bold text-primary" style="width: 30%;"><?= htmlspecialchars($payment->student_first_name . ' ' . $payment->student_last_name); ?></td>
					<th class="bg-light" style="width: 20%;">Admission No:</th>
					<td class="fw-bold" style="width: 30%;"><?= htmlspecialchars($payment->admission_no); ?></td>
				</tr>
				<tr>
					<th class="bg-light">Class & Section:</th>
					<td><?= htmlspecialchars($payment->class_name); ?> (Roll: <?= htmlspecialchars($payment->roll_no ?: '-'); ?>)</td>
					<th class="bg-light">Academic Session:</th>
					<td><?= htmlspecialchars($payment->year_name ?: '2026-2027'); ?></td>
				</tr>
				<tr>
					<th class="bg-light">Parent / Guardian:</th>
					<td><?= htmlspecialchars($payment->guardian_name ?: 'Guardian'); ?></td>
					<th class="bg-light">Guardian Phone:</th>
					<td><?= htmlspecialchars($payment->guardian_phone ?: '-'); ?></td>
				</tr>
			</tbody>
		</table>
	</div>

	<!-- Payment Breakdown Table -->
	<div class="table-responsive mb-3">
		<table class="table table-bordered align-middle text-center font-13 mb-0">
			<thead class="table-light">
				<tr>
					<th class="text-start">Fee Particulars / Invoice Title</th>
					<th>Invoice Reference</th>
					<th>Payment Method</th>
					<th>Transaction ID</th>
					<th class="text-end">Amount Paid</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td class="text-start fw-bold"><?= htmlspecialchars($payment->invoice_title); ?></td>
					<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($payment->invoice_no); ?></span></td>
					<td><span class="text-capitalize"><?= str_replace('_', ' ', $payment->payment_method); ?></span></td>
					<td><small class="text-muted"><?= htmlspecialchars($payment->transaction_id ?: 'CASH-REC'); ?></small></td>
					<td class="text-end fw-bold text-success font-15">₹<?= number_format($payment->amount, 2); ?></td>
				</tr>
			</tbody>
			<tfoot class="table-light font-14">
				<tr>
					<td colspan="4" class="text-end fw-bold">Total Received Amount:</td>
					<td class="text-end fw-bold text-success">₹<?= number_format($payment->amount, 2); ?></td>
				</tr>
				<?php 
					$balance = max(0, $payment->invoice_total - $payment->invoice_paid);
				?>
				<tr>
					<td colspan="4" class="text-end text-muted font-13">Remaining Invoice Balance Due:</td>
					<td class="text-end fw-bold <?= ($balance > 0) ? 'text-danger' : 'text-success'; ?> font-13">₹<?= number_format($balance, 2); ?></td>
				</tr>
			</tfoot>
		</table>
	</div>

	<?php if ($payment->notes): ?>
		<p class="font-12 text-muted mb-3"><i class="bx bx-info-circle me-1"></i> Remarks: <?= htmlspecialchars($payment->notes); ?></p>
	<?php endif; ?>

	<!-- Signatures & Stamp -->
	<div class="row text-center pt-4 mt-3 border-top">
		<div class="col-6">
			<div class="text-muted small">Received By: <strong><?= htmlspecialchars($payment->receiver_name ?: 'Accounts Officer'); ?></strong></div>
			<div style="height: 35px;"></div>
			<div class="border-top pt-1 font-13 fw-bold text-dark">Authorized Fee Collector</div>
		</div>
		<div class="col-6">
			<div class="text-muted small">Institution Seal</div>
			<div style="height: 35px;"></div>
			<div class="border-top pt-1 font-13 fw-bold text-primary">Accounts & Finance Officer</div>
		</div>
	</div>
</div>

<style>
@media print {
	body * {
		visibility: hidden;
	}
	#receiptPrintArea, #receiptPrintArea * {
		visibility: visible;
	}
	#receiptPrintArea {
		position: absolute;
		left: 0;
		top: 0;
		width: 100%;
		border: none !important;
		box-shadow: none !important;
	}
	.d-print-none {
		display: none !important;
	}
}
</style>
