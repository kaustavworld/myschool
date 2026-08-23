<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Examinations</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Exam Management & Report Cards</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createExamModal">
				<i class="bx bx-plus me-1"></i> Schedule Examination
			</button>
			<a href="<?= site_url('exams/marks'); ?>" class="btn btn-outline-primary"><i class="bx bx-edit me-1"></i> Enter Marks</a>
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

<!-- Exams List -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-award text-primary me-1"></i> Scheduled Academic Examinations (<?= count($exams); ?> terms)</h6>
			</div>
		</div>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Exam Name</th>
						<th>Term / Session</th>
						<th>Start Date</th>
						<th>End Date</th>
						<th>Status</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($exams)): ?>
						<?php foreach ($exams as $e): ?>
							<tr>
								<td>
									<div class="fw-bold font-14"><?= htmlspecialchars($e->name); ?></div>
									<small class="text-muted">Academic Session: <?= htmlspecialchars($e->year_name ?: '2026-2027'); ?></small>
								</td>
								<td>
									<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($e->term ?: 'Term 1'); ?></span>
								</td>
								<td>
									<span class="font-14"><?= date('d M Y', strtotime($e->start_date)); ?></span>
								</td>
								<td>
									<span class="font-14"><?= date('d M Y', strtotime($e->end_date)); ?></span>
								</td>
								<td>
									<?php if ($e->status === 'published'): ?>
										<span class="badge bg-light-success text-success"><i class="bx bx-check-circle"></i> Results Published</span>
									<?php elseif ($e->status === 'upcoming'): ?>
										<span class="badge bg-light-warning text-warning"><i class="bx bx-time"></i> Upcoming</span>
									<?php else: ?>
										<span class="badge bg-light-secondary text-secondary"><?= ucfirst($e->status); ?></span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<div class="btn-group">
										<a href="<?= site_url('exams/marks?exam_id=' . $e->id); ?>" class="btn btn-sm btn-outline-primary" title="Enter / View Marks">
											<i class="bx bx-edit me-1"></i> Enter Marks
										</a>
										<a href="<?= site_url('exams/report_card/' . $e->id . '/1'); ?>" class="btn btn-sm btn-outline-success" title="View Sample Report Card">
											<i class="bx bx-file me-1"></i> Report Card
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="6" class="text-center py-4 text-muted">
								No exams scheduled yet.
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Schedule Exam Modal -->
<div class="modal fade" id="createExamModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Schedule New Examination</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('exams/store'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Examination Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control" placeholder="e.g. Mid-Term Examination 2026" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Academic Session</label>
							<select name="academic_year_id" class="form-select">
								<?php foreach ($academic_years as $y): ?>
									<option value="<?= $y->id; ?>"><?= htmlspecialchars($y->year_name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Term Name</label>
							<input type="text" name="term" class="form-control" value="Term 1">
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
							<input type="date" name="start_date" class="form-control" value="<?= date('Y-m-d'); ?>" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">End Date <span class="text-danger">*</span></label>
							<input type="date" name="end_date" class="form-control" value="<?= date('Y-m-d', strtotime('+12 days')); ?>" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Status</label>
						<select name="status" class="form-select">
							<option value="published">Published (Marks & Results Visible)</option>
							<option value="upcoming">Upcoming</option>
							<option value="ongoing">Ongoing</option>
						</select>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-calendar-check"></i> Save Exam</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
