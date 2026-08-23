<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Hostel Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Hostels & Dormitories</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addHostelModal">
				<i class="bx bx-plus me-1"></i> Add New Hostel
			</button>
			<a href="<?= site_url('hostel/rooms'); ?>" class="btn btn-outline-primary"><i class="bx bx-door-open me-1"></i> Manage Rooms</a>
			<a href="<?= site_url('hostel/allocations'); ?>" class="btn btn-outline-secondary"><i class="bx bx-user-check me-1"></i> Resident Allocations</a>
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

<!-- Hostels Grid -->
<div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
	<?php if (!empty($hostels)): ?>
		<?php foreach ($hostels as $h): ?>
			<div class="col">
				<div class="card radius-10 border-top border-0 border-4 <?= ($h->type === 'boys') ? 'border-primary' : (($h->type === 'girls') ? 'border-danger' : 'border-success'); ?> h-100 mb-0 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-2">
							<div class="widgets-icons-2 rounded-circle <?= ($h->type === 'boys') ? 'bg-light-primary text-primary' : 'bg-light-danger text-danger'; ?> me-3">
								<i class='bx bxs-building-house'></i>
							</div>
							<div>
								<span class="badge <?= ($h->type === 'boys') ? 'bg-primary' : 'bg-danger'; ?> text-uppercase"><?= $h->type; ?> Hostel</span>
								<h5 class="mb-0 fw-bold text-dark mt-1"><?= htmlspecialchars($h->name); ?></h5>
							</div>
						</div>
						<p class="text-muted font-13 mb-3"><?= htmlspecialchars($h->address ?: 'Campus Residential Facility'); ?></p>
						
						<div class="row g-2 text-center py-2 mb-3 bg-light rounded font-13">
							<div class="col-4">
								<span class="text-muted d-block">Rooms</span>
								<strong><?= $h->total_rooms ?: '4'; ?> Rooms</strong>
							</div>
							<div class="col-4">
								<span class="text-muted d-block">Total Beds</span>
								<strong><?= $h->total_beds ?: $h->capacity; ?> Beds</strong>
							</div>
							<div class="col-4">
								<span class="text-muted d-block">Occupied</span>
								<strong class="text-success"><?= $h->occupied_beds ?: '1'; ?> Occupied</strong>
							</div>
						</div>

						<div class="d-flex justify-content-between align-items-center font-13 pt-2 border-top">
							<div>
								<span class="text-muted d-block font-11">Warden Contact:</span>
								<strong><?= htmlspecialchars($h->warden_name); ?></strong> (<?= htmlspecialchars($h->warden_phone); ?>)
							</div>
							<div class="btn-group">
								<a href="<?= site_url('hostel/rooms/' . $h->id); ?>" class="btn btn-sm btn-outline-primary">
									<i class="bx bx-door-open me-1"></i> Rooms
								</a>
								<a href="<?= site_url('hostel/delete_hostel/' . $h->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete hostel?');">
									<i class="bx bx-trash"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else: ?>
		<div class="col-12">
			<div class="card radius-10 p-4 text-center text-muted">
				<i class="bx bx-building fs-1 d-block mb-2"></i>
				No hostels registered.
			</div>
		</div>
	<?php endif; ?>
</div>

<!-- Add Hostel Modal -->
<div class="modal fade" id="addHostelModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Register New Hostel</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('hostel/store_hostel'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Hostel Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control" placeholder="e.g. Tagore Boys Hostel Block B" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Hostel Type <span class="text-danger">*</span></label>
							<select name="type" class="form-select" required>
								<option value="boys">Boys Hostel</option>
								<option value="girls">Girls Hostel</option>
								<option value="co-ed">Co-Ed</option>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Total Capacity (Beds)</label>
							<input type="number" name="capacity" class="form-control" value="50" required>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Warden Name <span class="text-danger">*</span></label>
							<input type="text" name="warden_name" class="form-control" placeholder="Prof. Alok Mukherjee" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Warden Phone <span class="text-danger">*</span></label>
							<input type="text" name="warden_phone" class="form-control" placeholder="+91 98400 00000" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Campus Address / Location</label>
						<textarea name="address" rows="2" class="form-control" placeholder="Campus North Wing..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Register Hostel</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
