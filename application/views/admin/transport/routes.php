<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Transport Fleet</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('transport'); ?>">Transport</a></li>
				<li class="breadcrumb-item active" aria-current="page">Routes & Schedules</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRouteModal">
				<i class="bx bx-plus me-1"></i> Add Route
			</button>
			<a href="<?= site_url('transport'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Vehicles</a>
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

<!-- Routes Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-map-alt text-primary me-1"></i> Transport Routes, Stops & Assigned Bus (<?= count($routes); ?> Routes)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Route Title</th>
						<th>Assigned Vehicle</th>
						<th>Stops & Timings</th>
						<th>Pickup & Drop Time</th>
						<th>Monthly Fare</th>
						<th>Students</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($routes)): ?>
						<?php foreach ($routes as $r): ?>
							<tr>
								<td>
									<h6 class="mb-0 font-14 fw-bold text-dark"><?= htmlspecialchars($r->route_title); ?></h6>
									<small class="text-muted"><?= htmlspecialchars($r->start_point); ?> &rarr; <?= htmlspecialchars($r->end_point); ?></small>
								</td>
								<td>
									<div class="fw-semibold text-primary"><i class="bx bx-bus me-1"></i> <?= htmlspecialchars($r->vehicle_no ?: 'Unassigned'); ?></div>
									<small class="text-muted">Driver: <?= htmlspecialchars($r->driver_name ?: 'N/A'); ?> (<?= htmlspecialchars($r->driver_phone ?: '-'); ?>)</small>
								</td>
								<td>
									<p class="mb-0 text-muted" style="max-width: 300px;"><?= htmlspecialchars($r->stops_list ?: 'Direct route'); ?></p>
								</td>
								<td>
									<span class="badge bg-light-info text-info"><i class="bx bx-time"></i> <?= $r->pickup_time; ?></span> / 
									<span class="badge bg-light-warning text-warning"><?= $r->drop_time; ?></span>
								</td>
								<td>
									<strong class="text-success font-14">₹<?= number_format($r->fare_amount, 2); ?>/mo</strong>
								</td>
								<td>
									<span class="badge bg-primary"><?= $r->assigned_students; ?> Students</span>
								</td>
								<td class="text-end">
									<a href="<?= site_url('transport/delete_route/' . $r->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete route?');">
										<i class="bx bx-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="7" class="text-center py-4 text-muted">No transport routes configured yet.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Add Route Modal -->
<div class="modal fade" id="addRouteModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Add Transport Route</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('transport/store_route'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Route Title <span class="text-danger">*</span></label>
						<input type="text" name="route_title" class="form-control" placeholder="e.g. Route 1: Garia - Jadavpur - Campus" required>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Assign Fleet Vehicle</label>
						<select name="vehicle_id" class="form-select">
							<option value="">-- Select Bus / Van --</option>
							<?php foreach ($vehicles as $veh): ?>
								<option value="<?= $veh->id; ?>"><?= htmlspecialchars($veh->vehicle_no); ?> (<?= htmlspecialchars($veh->vehicle_model); ?> &bull; <?= $veh->driver_name; ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Start Point <span class="text-danger">*</span></label>
							<input type="text" name="start_point" class="form-control" placeholder="e.g. Garia Metro" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">End Point <span class="text-danger">*</span></label>
							<input type="text" name="end_point" class="form-control" placeholder="School Campus" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Morning Pickup Time</label>
							<input type="text" name="pickup_time" class="form-control" value="07:15 AM">
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Evening Drop Time</label>
							<input type="text" name="drop_time" class="form-control" value="03:45 PM">
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Monthly Transport Fare (₹)</label>
						<input type="number" step="50" name="fare_amount" class="form-control" value="1400.00" required>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Stops & Sequence</label>
						<textarea name="stops_list" rows="3" class="form-control" placeholder="Stop 1 (07:00 AM), Stop 2 (07:15 AM), Stop 3 (07:30 AM)..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Save Route</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
