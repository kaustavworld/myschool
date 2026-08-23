<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Student Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">My Homework & Assignments</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('student/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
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

<div class="row row-cols-1 g-3">
	<?php if (!empty($assignments)): ?>
		<?php foreach ($assignments as $a): ?>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-4 <?= (!empty($a->submission) && $a->submission->status === 'evaluated') ? 'border-success' : (!empty($a->submission) ? 'border-info' : 'border-warning'); ?> mb-0 shadow-sm">
					<div class="card-body">
						<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
							<div>
								<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($a->subject_name); ?></span>
								<h5 class="mb-1 fw-bold text-dark mt-1"><?= htmlspecialchars($a->title); ?></h5>
								<p class="text-muted font-13 mb-0">
									Teacher: <strong><?= htmlspecialchars($a->teacher_first_name . ' ' . $a->teacher_last_name); ?></strong> &bull; 
									Due Date: <strong class="text-danger"><?= date('d M Y', strtotime($a->due_date)); ?></strong> &bull; 
									Max Marks: <strong><?= $a->max_marks; ?></strong>
								</p>
							</div>
							<div>
								<?php if (!empty($a->submission) && $a->submission->status === 'evaluated'): ?>
									<span class="badge bg-success fs-6 px-3 py-2">
										<i class="bx bx-check-circle me-1"></i> Graded: <?= $a->submission->marks_obtained; ?> / <?= $a->max_marks; ?>
									</span>
								<?php elseif (!empty($a->submission)): ?>
									<span class="badge bg-info text-white fs-6 px-3 py-2">
										<i class="bx bx-time me-1"></i> Submitted (Awaiting Grade)
									</span>
								<?php else: ?>
									<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#submitModal<?= $a->id; ?>">
										<i class="bx bx-upload me-1"></i> Submit Homework
									</button>
								<?php endif; ?>
							</div>
						</div>

						<div class="bg-light p-3 rounded font-14 mb-2">
							<?= nl2br(htmlspecialchars($a->description)); ?>
						</div>

						<?php if (!empty($a->submission)): ?>
							<div class="border-top pt-2 mt-2">
								<div class="d-flex justify-content-between align-items-center">
									<small class="text-success"><i class="bx bx-check me-1"></i> Submitted on <?= date('d M Y, h:i A', strtotime($a->submission->submission_date)); ?></small>
									<?php if ($a->submission->teacher_feedback): ?>
										<small class="text-primary fw-bold">Teacher Feedback: "<?= htmlspecialchars($a->submission->teacher_feedback); ?>"</small>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<!-- Submit Homework Modal -->
						<div class="modal fade text-start" id="submitModal<?= $a->id; ?>" tabindex="-1">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
										<h6 class="modal-title fw-bold"><i class="bx bx-upload text-primary me-1"></i> Submit Homework: <?= htmlspecialchars($a->title); ?></h6>
										<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
									</div>
									<?= form_open_multipart('student/submit_assignment'); ?>
										<input type="hidden" name="assignment_id" value="<?= $a->id; ?>">
										<div class="modal-body">
											<div class="mb-3">
												<label class="form-label fw-semibold">Written Response / Explanation</label>
												<textarea name="submission_text" rows="4" class="form-control" placeholder="Type your homework answer or explanation here..."></textarea>
											</div>
											<div class="mb-3">
												<label class="form-label fw-semibold">Attach Homework File (PDF / Images / Docs)</label>
												<input type="file" name="submission_file" class="form-control">
												<small class="text-muted font-12">Supported: PDF, JPG, PNG, DOC, ZIP (Max 10MB)</small>
											</div>
										</div>
										<div class="modal-footer">
											<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
											<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Submit to Teacher</button>
										</div>
									<?= form_close(); ?>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else: ?>
		<div class="col">
			<div class="card radius-10 p-4 text-center text-muted">
				<i class="bx bx-task-x fs-1 d-block mb-2"></i>
				No homework tasks assigned at the moment.
			</div>
		</div>
	<?php endif; ?>
</div>
