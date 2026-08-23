<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Transport Fleet</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('transport'); ?>">Transport</a></li>
				<li class="breadcrumb-item active" aria-current="page">Student Allocations</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#allocateTransportModal">
				<i class="bx bx-user-plus me-1"></i> Allocate Student to Route
			</button>
			<a href="<?= site_url('transport'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Fleet</a>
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

<!-- Allocations Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-user-check text-primary me-1"></i> Student Transport Subscribers & Designated Stops (<?= count($allocations); ?> Active)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Student Name</th>
						<th>Class & Section</th>
						<th>Admission No</th>
						<th>Assigned Route</th>
						<th>Designated Pickup Stop</th>
						<th>Assigned Vehicle</th>
						<th>Monthly Fare</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($allocations)): ?>
						<?php foreach ($allocations as $al): ?>
							<tr>
								<td><strong class="font-14 text-dark"><?= htmlspecialchars($al->student_first_name . ' ' . $al->student_last_name); ?></strong></td>
								<td><span class="fw-semibold text-primary"><?= htmlspecialchars($al->class_name); ?></span></td>
								<td><span class="badge bg-light-secondary text-secondary"><?= htmlspecialchars($al->admission_no); ?></span></td>
								<td><span class="fw-bold"><?= htmlspecialchars($al->route_title); ?></span></td>
								<td><span class="badge bg-light-primary text-primary"><i class="bx bx-map-pin"></i> <?= htmlspecialchars($al->pickup_stop); ?></span></td>
								<td>
									<div><i class="bx bx-bus text-primary"></i> <?= htmlspecialchars($al->vehicle_no ?: 'School Bus'); ?></div>
									<small class="text-muted"><?= htmlspecialchars($al->driver_name); ?></small>
								</td>
								<td><strong class="text-success font-14">₹<?= number_format($al->fare_amount, 2); ?></strong></td>
								<td class="text-end">
									<a href="<?= site_url('transport/deallocate/' . $al->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove transport allocation?');">
										<i class="bx bx-user-x"></i> Remove
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4 text-muted">No students currently allocated to transport.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Allocate Student Modal -->
<div class="modal fade" id="allocateTransportModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-user-plus text-primary me-1"></i> Allocate Student to Transport Route</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('transport/allocate'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Select Student <span class="text-danger">*</span></label>
						<select name="student_id" class="form-select" required>
							<option value="">-- Choose Student --</option>
							<?php foreach ($students as $stu): ?>
								<option value="<?= $stu->id; ?>"><?= htmlspecialchars($stu->first_name . ' ' . $stu->last_name); ?> (<?= htmlspecialchars($stu->admission_no); ?> &bull; <?= htmlspecialchars($stu->class_name); ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Select Route <span class="text-danger">*</span></label>
						<select name="route_id" class="form-select" required>
							<option value="">-- Choose Route --</option>
							<?php foreach ($routes as $rt): ?>
								<option value="<?= $rt->id; ?>"><?= htmlspecialchars($rt->route_title); ?> (₹<?= number_format($rt->fare_amount, 2); ?>/mo)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Designated Pickup Stop <span class="text-danger">*</span></label>
						<input type="text" name="pickup_stop" class="form-control" placeholder="e.g. Jadavpur 8B Bus Stand" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Allocate Student</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
