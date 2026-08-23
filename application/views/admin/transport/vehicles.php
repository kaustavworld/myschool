<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Transport Fleet</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Vehicles & Drivers Directory</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVehicleModal">
				<i class="bx bx-plus me-1"></i> Add New Vehicle
			</button>
			<a href="<?= site_url('transport/routes'); ?>" class="btn btn-outline-primary"><i class="bx bx-map-alt me-1"></i> Manage Routes</a>
			<a href="<?= site_url('transport/allocations'); ?>" class="btn btn-outline-secondary"><i class="bx bx-user-check me-1"></i> Student Allocations</a>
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
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Vehicles</p>
						<h4 class="my-1 text-primary"><?= $stats->total_vehicles; ?> Buses/Vans</h4>
						<p class="mb-0 font-13 text-muted"><?= $stats->active_vehicles; ?> In Active Fleet</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bxs-bus'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Active Routes</p>
						<h4 class="my-1 text-success"><?= $stats->total_routes; ?> Routes</h4>
						<p class="mb-0 font-13 text-success">Covering City Zones</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-map-pin'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Students Transported</p>
						<h4 class="my-1 text-info"><?= $stats->assigned_students; ?> Enrolled</h4>
						<p class="mb-0 font-13 text-muted">Daily Commuters</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-user-check'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-warning mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Fleet Status</p>
						<h4 class="my-1 text-warning">100% Insured</h4>
						<p class="mb-0 font-13 text-muted">GPS Monitored</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto"><i class='bx bx-shield'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Vehicles Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-bus text-primary me-1"></i> Fleet Vehicles & Assigned Drivers (<?= count($vehicles); ?> Vehicles)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Vehicle Number</th>
						<th>Make & Model</th>
						<th>Driver Name</th>
						<th>Driver Contact</th>
						<th>Driver License</th>
						<th>Capacity</th>
						<th>Status</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($vehicles)): ?>
						<?php foreach ($vehicles as $v): ?>
							<tr>
								<td>
									<span class="badge bg-light-primary text-primary fw-bold font-14"><i class="bx bx-bus me-1"></i> <?= htmlspecialchars($v->vehicle_no); ?></span>
								</td>
								<td><strong class="text-dark"><?= htmlspecialchars($v->vehicle_model); ?></strong></td>
								<td><span class="fw-semibold text-primary"><?= htmlspecialchars($v->driver_name); ?></span></td>
								<td><span class="text-muted"><i class="bx bx-phone font-12"></i> <?= htmlspecialchars($v->driver_phone); ?></span></td>
								<td><small class="text-secondary"><?= htmlspecialchars($v->driver_license ?: 'N/A'); ?></small></td>
								<td><strong><?= $v->seating_capacity; ?> Seats</strong></td>
								<td>
									<?php if ($v->status === 'active'): ?>
										<span class="badge bg-success">Active</span>
									<?php elseif ($v->status === 'maintenance'): ?>
										<span class="badge bg-warning text-dark">In Maintenance</span>
									<?php else: ?>
										<span class="badge bg-secondary">Inactive</span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<a href="<?= site_url('transport/delete_vehicle/' . $v->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete vehicle?');">
										<i class="bx bx-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4 text-muted">No vehicles registered in fleet.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Add Vehicle Modal -->
<div class="modal fade" id="addVehicleModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Add Vehicle to Fleet</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('transport/store_vehicle'); ?>
				<div class="modal-body">
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Vehicle Number <span class="text-danger">*</span></label>
							<input type="text" name="vehicle_no" class="form-control" placeholder="e.g. WB-02-AK-4521" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Vehicle Model <span class="text-danger">*</span></label>
							<input type="text" name="vehicle_model" class="form-control" placeholder="e.g. Tata Starbus 32 Seater" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Driver Name <span class="text-danger">*</span></label>
							<input type="text" name="driver_name" class="form-control" placeholder="e.g. Ramesh Yadav" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Driver Phone <span class="text-danger">*</span></label>
							<input type="text" name="driver_phone" class="form-control" placeholder="+91 98311 00000" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Driver License No</label>
							<input type="text" name="driver_license" class="form-control" placeholder="DL-WB-2020-XXXX">
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Seating Capacity</label>
							<input type="number" name="seating_capacity" class="form-control" value="30" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Vehicle Status</label>
						<select name="status" class="form-select">
							<option value="active">Active</option>
							<option value="maintenance">Maintenance</option>
							<option value="inactive">Inactive</option>
						</select>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Register Vehicle</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
