<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Staff Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('leaves'); ?>">Leaves</a></li>
				<li class="breadcrumb-item active" aria-current="page">Apply for Leave</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('leaves'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Requests</a>
	</div>
</div>
<!--end breadcrumb-->

<div class="row">
	<div class="col-xl-7 mx-auto">
		<div class="card radius-10 border shadow-sm">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-calendar-plus text-primary me-1"></i> Staff / Teacher Leave Application</h6>
			</div>
			<div class="card-body p-4">
				<?= form_open('leaves/submit_apply'); ?>
					<div class="mb-3">
						<label class="form-label fw-semibold">Leave Category / Type <span class="text-danger">*</span></label>
						<select name="leave_type_id" class="form-select" required>
							<?php foreach ($leave_types as $lt): ?>
								<option value="<?= $lt->id; ?>"><?= htmlspecialchars($lt->name); ?> (Allowed: <?= $lt->days_allowed; ?> days/yr)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
							<input type="date" name="start_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')); ?>" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">End Date <span class="text-danger">*</span></label>
							<input type="date" name="end_date" class="form-control" value="<?= date('Y-m-d', strtotime('+2 days')); ?>" required>
						</div>
					</div>
					<div class="mb-4">
						<label class="form-label fw-semibold">Reason for Absence / Details <span class="text-danger">*</span></label>
						<textarea name="reason" rows="4" class="form-control" placeholder="Provide reason for leave, emergency context or symposium details..." required></textarea>
					</div>
					<div class="d-flex justify-content-end gap-2">
						<a href="<?= site_url('leaves'); ?>" class="btn btn-secondary">Cancel</a>
						<button type="submit" class="btn btn-primary px-4"><i class="bx bx-send me-1"></i> Submit Leave Request</button>
					</div>
				<?= form_close(); ?>
			</div>
		</div>
	</div>
</div>
