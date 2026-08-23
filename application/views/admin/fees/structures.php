<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Fee Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('fees'); ?>">Fees</a></li>
				<li class="breadcrumb-item active" aria-current="page">Fee Structures & Types</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createStructureModal">
			<i class="bx bx-plus me-1"></i> Add Fee Structure
		</button>
		<a href="<?= site_url('fees'); ?>" class="btn btn-outline-secondary ms-1"><i class="bx bx-arrow-back me-1"></i> Back to Invoices</a>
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

<div class="row">
	<!-- Left: Fee Structures List -->
	<div class="col-xl-8">
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-cog text-primary me-1"></i> Class-Wise Fee Structures (<?= count($structures); ?> Configured)</h6>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>Class</th>
								<th>Fee Head / Type</th>
								<th>Frequency</th>
								<th>Standard Amount</th>
								<th class="text-end">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($structures)): ?>
								<?php foreach ($structures as $st): ?>
									<tr>
										<td><span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($st->class_name); ?></span></td>
										<td>
											<strong class="text-dark"><?= htmlspecialchars($st->fee_type_name); ?></strong>
											<small class="text-muted d-block">Code: <?= htmlspecialchars($st->fee_type_code); ?></small>
										</td>
										<td><span class="badge bg-light-info text-info text-capitalize"><?= str_replace('_', ' ', $st->frequency); ?></span></td>
										<td><strong class="text-success font-14">₹<?= number_format($st->amount, 2); ?></strong></td>
										<td class="text-end">
											<a href="<?= site_url('fees/delete_structure/' . $st->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove structure?');">
												<i class="bx bx-trash"></i>
											</a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="5" class="text-center py-4 text-muted">No fee structures configured yet.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- Right: Fee Categories / Heads Reference -->
	<div class="col-xl-4">
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-category text-primary me-1"></i> Fee Heads Directory</h6>
			</div>
			<div class="card-body">
				<div class="list-group list-group-flush">
					<?php foreach ($fee_types as $ft): ?>
						<div class="list-group-item px-0">
							<div class="d-flex justify-content-between align-items-center mb-1">
								<h6 class="mb-0 font-14 fw-bold text-dark"><?= htmlspecialchars($ft->name); ?></h6>
								<span class="badge bg-primary"><?= htmlspecialchars($ft->code); ?></span>
							</div>
							<small class="text-muted"><?= htmlspecialchars($ft->description ?: 'Institutional fee component.'); ?></small>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Add Structure Modal -->
<div class="modal fade" id="createStructureModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Add Class Fee Structure</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('fees/store_structure'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
						<select name="class_id" class="form-select" required>
							<option value="">-- Select Class --</option>
							<?php foreach ($classes as $c): ?>
								<option value="<?= $c->id; ?>"><?= htmlspecialchars($c->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Fee Head <span class="text-danger">*</span></label>
						<select name="fee_type_id" class="form-select" required>
							<option value="">-- Select Fee Type --</option>
							<?php foreach ($fee_types as $ft): ?>
								<option value="<?= $ft->id; ?>"><?= htmlspecialchars($ft->name); ?> (<?= $ft->code; ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
							<input type="number" step="10" name="amount" class="form-control fw-bold" placeholder="3500.00" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Billing Frequency <span class="text-danger">*</span></label>
							<select name="frequency" class="form-select" required>
								<option value="monthly">Monthly</option>
								<option value="quarterly">Quarterly</option>
								<option value="term">Per Term</option>
								<option value="annually">Annually</option>
								<option value="one_time">One Time</option>
							</select>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Save Structure</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
