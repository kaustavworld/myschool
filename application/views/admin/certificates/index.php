<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Certificates</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Student Certificates & TC Generator</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateCertModal">
			<i class="bx bx-file me-1"></i> Generate New Certificate
		</button>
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

<!-- Filter Tabs -->
<div class="card radius-10 mb-3">
	<div class="card-body py-2">
		<div class="d-flex align-items-center flex-wrap gap-2">
			<a href="<?= site_url('certificates'); ?>" class="btn btn-sm <?= empty($filters['certificate_type']) ? 'btn-primary' : 'btn-outline-secondary'; ?>">All Certificates</a>
			<a href="<?= site_url('certificates?type=transfer'); ?>" class="btn btn-sm <?= (isset($filters['certificate_type']) && $filters['certificate_type'] === 'transfer') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Transfer Certificate (TC)</a>
			<a href="<?= site_url('certificates?type=bonafide'); ?>" class="btn btn-sm <?= (isset($filters['certificate_type']) && $filters['certificate_type'] === 'bonafide') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Bonafide Certificate</a>
			<a href="<?= site_url('certificates?type=character'); ?>" class="btn btn-sm <?= (isset($filters['certificate_type']) && $filters['certificate_type'] === 'character') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Character & Conduct</a>
			<a href="<?= site_url('certificates?type=achievement'); ?>" class="btn btn-sm <?= (isset($filters['certificate_type']) && $filters['certificate_type'] === 'achievement') ? 'btn-primary' : 'btn-outline-secondary'; ?>">Course / Sports Achievement</a>
		</div>
	</div>
</div>

<!-- Certificates Archive Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-award text-primary me-1"></i> Issued Student Certificates Register (<?= count($certificates); ?> Issued)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Certificate No</th>
						<th>Student Name</th>
						<th>Class & Section</th>
						<th>Certificate Type</th>
						<th>Purpose / Reason</th>
						<th>Issue Date</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($certificates)): ?>
						<?php foreach ($certificates as $c): ?>
							<tr>
								<td>
									<span class="badge bg-light-primary text-primary fw-bold font-13"><?= htmlspecialchars($c->certificate_no); ?></span>
								</td>
								<td>
									<div class="fw-bold font-14 text-dark"><?= htmlspecialchars($c->student_first_name . ' ' . $c->student_last_name); ?></div>
									<small class="text-muted">Adm: <?= htmlspecialchars($c->admission_no); ?></small>
								</td>
								<td><span class="fw-semibold"><?= htmlspecialchars($c->class_name); ?> (<?= htmlspecialchars($c->section_name); ?>)</span></td>
								<td>
									<?php if ($c->certificate_type === 'transfer'): ?>
										<span class="badge bg-danger">Transfer Certificate (TC)</span>
									<?php elseif ($c->certificate_type === 'bonafide'): ?>
										<span class="badge bg-info">Bonafide Certificate</span>
									<?php elseif ($c->certificate_type === 'character'): ?>
										<span class="badge bg-success">Character Certificate</span>
									<?php else: ?>
										<span class="badge bg-warning text-dark">Achievement Award</span>
									<?php endif; ?>
								</td>
								<td><p class="mb-0 text-muted" style="max-width: 250px;"><?= htmlspecialchars($c->reason); ?></p></td>
								<td><span><?= date('d M Y', strtotime($c->issue_date)); ?></span></td>
								<td class="text-end">
									<div class="btn-group">
										<a href="<?= site_url('certificates/view_certificate/' . $c->id); ?>" class="btn btn-sm btn-outline-primary" title="Print Official Certificate">
											<i class="bx bx-printer me-1"></i> Print
										</a>
										<a href="<?= site_url('certificates/delete/' . $c->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete certificate record?');">
											<i class="bx bx-trash"></i>
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="7" class="text-center py-4 text-muted">No certificates issued in this category.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Generate Certificate Modal -->
<div class="modal fade" id="generateCertModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-file text-primary me-1"></i> Generate Student Certificate</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('certificates/generate'); ?>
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
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Certificate Type <span class="text-danger">*</span></label>
							<select name="certificate_type" class="form-select" required>
								<option value="bonafide">Bonafide Certificate</option>
								<option value="transfer">Transfer Certificate (TC)</option>
								<option value="character">Character Certificate</option>
								<option value="achievement">Achievement Certificate</option>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Issue Date</label>
							<input type="date" name="issue_date" class="form-control" value="<?= date('Y-m-d'); ?>" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Purpose / Reason <span class="text-danger">*</span></label>
						<input type="text" name="reason" class="form-control" placeholder="e.g. Passport Application / Relocation to another city" required>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Special Remarks / Conduct Note</label>
						<textarea name="remarks" rows="2" class="form-control" placeholder="Student holds good moral character and discipline..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-printer"></i> Generate & View</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
