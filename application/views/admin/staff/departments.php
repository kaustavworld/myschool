<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">HR & Staff</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('staff'); ?>">Staff</a></li>
				<li class="breadcrumb-item active" aria-current="page">Departments & Designations</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('staff'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Staff Directory</a>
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
	<!-- Left: Departments -->
	<div class="col-xl-6">
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
				<h6 class="mb-0 fw-bold"><i class="bx bx-buildings text-primary me-1"></i> Departments (<?= count($departments); ?>)</h6>
				<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addDeptModal">
					<i class="bx bx-plus"></i> Add Department
				</button>
			</div>
			<div class="card-body p-0">
				<div class="list-group list-group-flush">
					<?php foreach ($departments as $d): ?>
						<div class="list-group-item d-flex justify-content-between align-items-center py-3">
							<div>
								<strong class="font-14 text-dark"><?= htmlspecialchars($d->name); ?></strong>
								<small class="text-muted d-block">Enrolled: <?= date('d M Y', strtotime($d->created_at)); ?></small>
							</div>
							<span class="badge bg-light-primary text-primary">Department</span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>

	<!-- Right: Designations -->
	<div class="col-xl-6">
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
				<h6 class="mb-0 fw-bold"><i class="bx bx-badge-check text-success me-1"></i> Staff Designations (<?= count($designations); ?>)</h6>
				<button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addDesigModal">
					<i class="bx bx-plus"></i> Add Designation
				</button>
			</div>
			<div class="card-body p-0">
				<div class="list-group list-group-flush">
					<?php foreach ($designations as $ds): ?>
						<div class="list-group-item d-flex justify-content-between align-items-center py-3">
							<div>
								<strong class="font-14 text-dark"><?= htmlspecialchars($ds->name); ?></strong>
								<small class="text-muted d-block">Dept: <?= htmlspecialchars($ds->department_name ?: 'General'); ?></small>
							</div>
							<span class="badge bg-light-success text-success">Designation</span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Add Dept Modal -->
<div class="modal fade" id="addDeptModal" tabindex="-1">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold">Add Department</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('staff/store_department'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Department Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control" placeholder="e.g. Science & Lab" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-sm w-100">Save Department</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>

<!-- Add Desig Modal -->
<div class="modal fade" id="addDesigModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold">Add Staff Designation</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('staff/store_designation'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Designation Title <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control" placeholder="e.g. Lab Assistant" required>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Parent Department</label>
						<select name="department_id" class="form-select">
							<option value="">-- Optional: Select Department --</option>
							<?php foreach ($departments as $d): ?>
								<option value="<?= $d->id; ?>"><?= htmlspecialchars($d->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-success btn-sm">Save Designation</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
