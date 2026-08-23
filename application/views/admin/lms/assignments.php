<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">LMS & Curriculum</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Assignments & Homework</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAssignmentModal">
			<i class="bx bx-plus me-1"></i> Create Assignment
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

<!-- Assignments Table List -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-task text-primary me-1"></i> Active Homework & Assignment Tasks (<?= count($assignments); ?> records)</h6>
			</div>
		</div>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Assignment Title</th>
						<th>Class & Section</th>
						<th>Subject</th>
						<th>Teacher</th>
						<th>Due Date</th>
						<th>Max Marks</th>
						<th>Submissions</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($assignments)): ?>
						<?php foreach ($assignments as $a): ?>
							<tr>
								<td>
									<h6 class="mb-0 font-14 fw-bold">
										<a href="<?= site_url('lms/submissions/' . $a->id); ?>" class="text-dark">
											<?= htmlspecialchars($a->title); ?>
										</a>
									</h6>
									<small class="text-muted"><?= character_limiter(htmlspecialchars($a->description), 50); ?></small>
								</td>
								<td>
									<span class="fw-bold text-primary"><?= htmlspecialchars($a->class_name); ?></span>
									<span class="badge bg-light-secondary text-secondary ms-1">Sec: <?= htmlspecialchars($a->section_name ?: 'All'); ?></span>
								</td>
								<td>
									<span class="fw-semibold"><?= htmlspecialchars($a->subject_name); ?></span>
								</td>
								<td>
									<small class="text-muted"><?= htmlspecialchars($a->teacher_first_name . ' ' . $a->teacher_last_name); ?></small>
								</td>
								<td>
									<span class="badge bg-light-warning text-warning fw-bold font-13"><?= date('d M Y', strtotime($a->due_date)); ?></span>
								</td>
								<td>
									<span class="badge bg-light-primary text-primary font-13"><?= $a->max_marks; ?> Marks</span>
								</td>
								<td>
									<a href="<?= site_url('lms/submissions/' . $a->id); ?>" class="badge bg-success text-decoration-none">
										<i class="bx bx-check-double me-1"></i> <?= $a->total_submissions; ?> Submissions
									</a>
								</td>
								<td class="text-end">
									<div class="btn-group">
										<a href="<?= site_url('lms/submissions/' . $a->id); ?>" class="btn btn-sm btn-outline-primary" title="View & Grade Submissions">
											<i class="bx bx-edit font-14"></i> Grade
										</a>
										<a href="<?= site_url('lms/delete_assignment/' . $a->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this assignment?');" title="Delete">
											<i class="bx bx-trash"></i>
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="8" class="text-center py-4 text-muted">
								No assignments created yet. Click "Create Assignment" to assign homework.
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Create Assignment Modal -->
<div class="modal fade" id="createAssignmentModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Create New Assignment / Homework</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('lms/store_assignment'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Assignment Title <span class="text-danger">*</span></label>
						<input type="text" name="title" class="form-control" placeholder="e.g. Chapter 2 Exercise 2.1 Problems" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
							<select name="class_id" class="form-select" required>
								<option value="">-- Class --</option>
								<?php foreach ($classes as $c): ?>
									<option value="<?= $c->id; ?>"><?= htmlspecialchars($c->name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
							<select name="subject_id" class="form-select" required>
								<option value="">-- Subject --</option>
								<?php foreach ($subjects as $sub): ?>
									<option value="<?= $sub->id; ?>"><?= htmlspecialchars($sub->name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Due Submission Date <span class="text-danger">*</span></label>
							<input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+7 days')); ?>" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Maximum Marks</label>
							<input type="number" name="max_marks" class="form-control" value="20" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Instructions / Homework Details</label>
						<textarea name="description" rows="4" class="form-control" placeholder="Explain the assignment tasks, requirements, formatting..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-send"></i> Publish Assignment</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
