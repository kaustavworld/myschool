<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Hostels</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('hostel'); ?>">Hostels</a></li>
				<li class="breadcrumb-item active" aria-current="page">Resident Allocations</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#allocateBedModal">
				<i class="bx bx-user-plus me-1"></i> Allocate Bed to Student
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
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('error'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<!-- Allocations Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-user-check text-primary me-1"></i> Student Hostel Resident Roster (<?= count($allocations); ?> Residents)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Student Name</th>
						<th>Class & Section</th>
						<th>Admission No</th>
						<th>Hostel Building</th>
						<th>Room & Bed No</th>
						<th>Allocated Date</th>
						<th>Monthly Fee</th>
						<th>Status</th>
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
								<td><strong><?= htmlspecialchars($al->hostel_name); ?></strong></td>
								<td>
									<span class="badge bg-light-primary text-primary"><i class="bx bx-door-open me-1"></i> <?= htmlspecialchars($al->room_no); ?> (<?= htmlspecialchars($al->bed_no); ?>)</span>
								</td>
								<td><?= date('d M Y', strtotime($al->allocated_date)); ?></td>
								<td><strong class="text-success font-14">₹<?= number_format($al->cost_per_bed, 2); ?>/mo</strong></td>
								<td>
									<?php if ($al->status === 'active'): ?>
										<span class="badge bg-success">Resident</span>
									<?php else: ?>
										<span class="badge bg-secondary">Vacated</span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<?php if ($al->status === 'active'): ?>
										<a href="<?= site_url('hostel/vacate/' . $al->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Vacate room and release bed?');">
											<i class="bx bx-log-out"></i> Vacate
										</a>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="9" class="text-center py-4 text-muted">No student residents allocated to hostels yet.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Allocate Bed Modal -->
<div class="modal fade" id="allocateBedModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-user-plus text-primary me-1"></i> Allocate Bed to Student</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('hostel/allocate'); ?>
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
						<label class="form-label fw-semibold">Select Hostel <span class="text-danger">*</span></label>
						<select name="hostel_id" class="form-select" required>
							<option value="">-- Choose Hostel Building --</option>
							<?php foreach ($hostels as $h): ?>
								<option value="<?= $h->id; ?>"><?= htmlspecialchars($h->name); ?> (<?= ucfirst($h->type); ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Select Room <span class="text-danger">*</span></label>
							<select name="room_id" class="form-select" required>
								<option value="">-- Choose Room --</option>
								<?php foreach ($rooms as $rm): ?>
									<?php if ($rm->occupied_beds < $rm->bed_capacity): ?>
										<option value="<?= $rm->id; ?>"><?= htmlspecialchars($rm->room_no); ?> (Vacant: <?= ($rm->bed_capacity - $rm->occupied_beds); ?>)</option>
									<?php endif; ?>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Bed Tag / No</label>
							<input type="text" name="bed_no" class="form-control" value="Bed 1" required>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Assign Hostel Bed</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
