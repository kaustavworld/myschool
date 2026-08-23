<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Hostels</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('hostel'); ?>">Hostels</a></li>
				<li class="breadcrumb-item active" aria-current="page">Rooms & Beds</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
				<i class="bx bx-plus me-1"></i> Add Room
			</button>
			<a href="<?= site_url('hostel'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Hostels</a>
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

<!-- Rooms Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-door-open text-primary me-1"></i> Hostel Rooms & Bed Inventory (<?= count($rooms); ?> Rooms)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Room Number</th>
						<th>Hostel Building</th>
						<th>Room Type</th>
						<th>Bed Capacity</th>
						<th>Occupied Beds</th>
						<th>Monthly Cost / Bed</th>
						<th>Availability</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($rooms)): ?>
						<?php foreach ($rooms as $rm): ?>
							<?php $vacant = max(0, $rm->bed_capacity - $rm->occupied_beds); ?>
							<tr>
								<td><strong class="font-14 text-dark"><i class="bx bx-door-open text-primary me-1"></i> <?= htmlspecialchars($rm->room_no); ?></strong></td>
								<td><span class="fw-semibold"><?= htmlspecialchars($rm->hostel_name); ?></span></td>
								<td><span class="badge bg-light-info text-info text-capitalize"><?= $rm->room_type; ?> Sharing</span></td>
								<td><strong><?= $rm->bed_capacity; ?> Beds</strong></td>
								<td><span class="text-primary fw-bold"><?= $rm->occupied_beds; ?> Occupied</span></td>
								<td><strong class="text-success font-14">₹<?= number_format($rm->cost_per_bed, 2); ?></strong></td>
								<td>
									<?php if ($vacant > 0): ?>
										<span class="badge bg-success"><?= $vacant; ?> Beds Available</span>
									<?php else: ?>
										<span class="badge bg-danger">Full Capacity</span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<a href="<?= site_url('hostel/delete_room/' . $rm->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete room?');">
										<i class="bx bx-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4 text-muted">No rooms configured in this hostel.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Add Room to Hostel</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('hostel/store_room'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Hostel <span class="text-danger">*</span></label>
						<select name="hostel_id" class="form-select" required>
							<?php foreach ($hostels as $h): ?>
								<option value="<?= $h->id; ?>" <?= (isset($hostel_id) && $hostel_id == $h->id) ? 'selected' : ''; ?>><?= htmlspecialchars($h->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Room Number <span class="text-danger">*</span></label>
							<input type="text" name="room_no" class="form-control" placeholder="e.g. Room 105" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Room Type</label>
							<select name="room_type" class="form-select">
								<option value="single">Single</option>
								<option value="double" selected>Double</option>
								<option value="triple">Triple</option>
								<option value="quad">Quad Sharing</option>
							</select>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Bed Capacity <span class="text-danger">*</span></label>
							<input type="number" name="bed_capacity" class="form-control" value="2" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Monthly Cost / Bed (₹)</label>
							<input type="number" step="50" name="cost_per_bed" class="form-control" value="3500.00" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Room Description</label>
						<textarea name="description" rows="2" class="form-control" placeholder="Balcony, attached washroom, study lamps..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Add Room</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
