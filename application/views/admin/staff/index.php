<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">HR & Staff</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Non-Teaching Staff Directory</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
				<i class="bx bx-user-plus me-1"></i> Add Staff Member
			</button>
			<a href="<?= site_url('staff/departments'); ?>" class="btn btn-outline-primary"><i class="bx bx-buildings me-1"></i> Departments & Designations</a>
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

<!-- Stat Cards -->
<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Non-Teaching Staff</p>
						<h4 class="my-1 text-primary"><?= $stats->total_staff; ?> Employees</h4>
						<p class="mb-0 font-13 text-muted"><?= $stats->active_staff; ?> Active on Duty</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bxs-user-detail'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Departments</p>
						<h4 class="my-1 text-success"><?= $stats->departments_count; ?> Functional Units</h4>
						<p class="mb-0 font-13 text-success">Operations & Support</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-buildings'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Monthly Payroll</p>
						<h4 class="my-1 text-info">₹1,78,000</h4>
						<p class="mb-0 font-13 text-muted">All Departments</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-wallet'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Filters Bar -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('staff'); ?>" class="row g-3 align-items-center">
			<div class="col-md-4">
				<label class="form-label small text-muted mb-1">Department</label>
				<select name="department_id" class="form-select form-select-sm">
					<option value="">All Departments</option>
					<?php foreach ($departments as $d): ?>
						<option value="<?= $d->id; ?>" <?= (isset($filters['department_id']) && $filters['department_id'] == $d->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($d->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-6">
				<label class="form-label small text-muted mb-1">Search Staff Name / ID / Email</label>
				<input type="text" name="search" class="form-control form-control-sm" placeholder="e.g. Pradeep, STF-2026-001..." value="<?= htmlspecialchars($filters['search'] ?: ''); ?>">
			</div>
			<div class="col-md-2 d-flex align-items-end pt-3">
				<button type="submit" class="btn btn-sm btn-primary w-100 me-2"><i class="bx bx-filter-alt"></i> Filter</button>
				<a href="<?= site_url('staff'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-reset"></i></a>
			</div>
		</form>
	</div>
</div>

<!-- Staff Directory Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-group text-primary me-1"></i> Staff Directory (<?= count($staff); ?> Members)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Staff Member</th>
						<th>Staff ID</th>
						<th>Department</th>
						<th>Designation</th>
						<th>Contact Details</th>
						<th>Monthly Salary</th>
						<th>Joining Date</th>
						<th>Status</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($staff)): ?>
						<?php foreach ($staff as $st): ?>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<div class="rounded-circle bg-light-primary text-primary fw-bold p-2 me-2" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center;">
											<?= strtoupper(substr($st->first_name, 0, 1) . substr($st->last_name, 0, 1)); ?>
										</div>
										<div>
											<strong class="font-14 text-dark"><?= htmlspecialchars($st->first_name . ' ' . $st->last_name); ?></strong>
											<small class="text-muted d-block text-capitalize"><?= $st->gender; ?></small>
										</div>
									</div>
								</td>
								<td><span class="badge bg-light-secondary text-secondary fw-bold"><?= htmlspecialchars($st->staff_id); ?></span></td>
								<td><span class="fw-semibold text-primary"><?= htmlspecialchars($st->department_name ?: 'General'); ?></span></td>
								<td><span class="badge bg-light-info text-info"><?= htmlspecialchars($st->designation_name ?: 'Staff'); ?></span></td>
								<td>
									<div><i class="bx bx-envelope font-12 text-muted"></i> <?= htmlspecialchars($st->email); ?></div>
									<small class="text-muted"><i class="bx bx-phone font-12"></i> <?= htmlspecialchars($st->phone); ?></small>
								</td>
								<td><strong class="text-dark font-14">₹<?= number_format($st->salary, 2); ?></strong></td>
								<td><span><?= date('d M Y', strtotime($st->joining_date)); ?></span></td>
								<td>
									<?php if ($st->status === 'active'): ?>
										<span class="badge bg-success">Active</span>
									<?php elseif ($st->status === 'on_leave'): ?>
										<span class="badge bg-warning text-dark">On Leave</span>
									<?php else: ?>
										<span class="badge bg-secondary">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<a href="<?= site_url('staff/delete/' . $st->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove staff member?');">
										<i class="bx bx-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="9" class="text-center py-4 text-muted">No staff members found for this filter.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-user-plus text-primary me-1"></i> Enroll Non-Teaching Staff</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('staff/store'); ?>
				<div class="modal-body">
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
							<input type="text" name="first_name" class="form-control" placeholder="e.g. Pradeep" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
							<input type="text" name="last_name" class="form-control" placeholder="e.g. Bhattacharya" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
							<input type="email" name="email" class="form-control" placeholder="pradeep@school.edu" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
							<input type="text" name="phone" class="form-control" placeholder="+91 98300 00000" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Department</label>
							<select name="department_id" class="form-select">
								<option value="">-- Choose Department --</option>
								<?php foreach ($departments as $d): ?>
									<option value="<?= $d->id; ?>"><?= htmlspecialchars($d->name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Designation</label>
							<select name="designation_id" class="form-select">
								<option value="">-- Choose Designation --</option>
								<?php foreach ($designations as $ds): ?>
									<option value="<?= $ds->id; ?>"><?= htmlspecialchars($ds->name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="row g-3 mb-3">
						<div class="col-4">
							<label class="form-label fw-semibold">Gender</label>
							<select name="gender" class="form-select">
								<option value="male">Male</option>
								<option value="female">Female</option>
								<option value="other">Other</option>
							</select>
						</div>
						<div class="col-4">
							<label class="form-label fw-semibold">Monthly Salary</label>
							<input type="number" step="100" name="salary" class="form-control" value="25000.00">
						</div>
						<div class="col-4">
							<label class="form-label fw-semibold">Joining Date</label>
							<input type="date" name="joining_date" class="form-control" value="<?= date('Y-m-d'); ?>">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Enroll Staff</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
