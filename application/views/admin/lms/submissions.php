<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">LMS</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('lms/assignments'); ?>">Assignments</a></li>
				<li class="breadcrumb-item active" aria-current="page">Student Submissions</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('lms/assignments'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Assignments</a>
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

<!-- Assignment Header Summary -->
<div class="card radius-10 border-start border-0 border-4 border-primary mb-3">
	<div class="card-body">
		<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
			<div>
				<span class="badge bg-light-primary text-primary mb-1"><?= htmlspecialchars($assignment->class_name); ?> &bull; <?= htmlspecialchars($assignment->subject_name); ?></span>
				<h5 class="mb-1 fw-bold text-dark"><?= htmlspecialchars($assignment->title); ?></h5>
				<p class="text-muted font-13 mb-0">Max Marks: <strong><?= $assignment->max_marks; ?></strong> &bull; Due Date: <strong><?= date('d M Y', strtotime($assignment->due_date)); ?></strong></p>
			</div>
			<div>
				<span class="badge bg-success fs-6 px-3 py-2"><i class="bx bx-file me-1"></i> <?= count($submissions); ?> Submissions</span>
			</div>
		</div>
	</div>
</div>

<!-- Submissions Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-check-double text-primary me-1"></i> Student Submissions & Evaluation Sheet</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Student</th>
						<th>Submitted On</th>
						<th>Submission Answer / File</th>
						<th>Status</th>
						<th>Marks (Max: <?= $assignment->max_marks; ?>)</th>
						<th>Teacher Feedback</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($submissions)): ?>
						<?php foreach ($submissions as $sub): ?>
							<tr>
								<td>
									<div class="d-flex align-items-center">
										<img src="<?= base_url($sub->student_photo ?: 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 border me-2" width="38" height="38" alt="Avatar">
										<div>
											<h6 class="mb-0 font-14 fw-bold"><?= htmlspecialchars($sub->student_first_name . ' ' . $sub->student_last_name); ?></h6>
											<small class="text-muted">Roll: <?= htmlspecialchars($sub->roll_no ?: '-'); ?></small>
										</div>
									</div>
								</td>
								<td>
									<span class="font-13 text-muted"><?= date('d M Y, h:i A', strtotime($sub->submission_date)); ?></span>
								</td>
								<td>
									<p class="mb-1 font-13"><?= htmlspecialchars($sub->submission_text ?: 'Uploaded file submission.'); ?></p>
									<?php if ($sub->file_path): ?>
										<a href="<?= base_url($sub->file_path); ?>" target="_blank" class="badge bg-light-primary text-primary text-decoration-none">
											<i class="bx bx-paperclip me-1"></i> Download File
										</a>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($sub->status === 'evaluated'): ?>
										<span class="badge bg-light-success text-success"><i class="bx bx-check-circle"></i> Evaluated</span>
									<?php else: ?>
										<span class="badge bg-light-warning text-warning"><i class="bx bx-time"></i> Pending Grading</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($sub->marks_obtained !== null): ?>
										<span class="badge bg-success font-13"><?= $sub->marks_obtained; ?> / <?= $assignment->max_marks; ?></span>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td>
									<small class="text-secondary"><?= htmlspecialchars($sub->teacher_feedback ?: 'No feedback yet.'); ?></small>
								</td>
								<td class="text-end">
									<button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#gradeModal<?= $sub->id; ?>">
										<i class="bx bx-edit me-1"></i> Grade
									</button>

									<!-- Grade Modal -->
									<div class="modal fade text-start" id="gradeModal<?= $sub->id; ?>" tabindex="-1">
										<div class="modal-dialog">
											<div class="modal-content">
												<div class="modal-header">
													<h6 class="modal-title fw-bold">Grade Submission: <?= htmlspecialchars($sub->student_first_name); ?></h6>
													<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
												</div>
												<?= form_open('lms/grade_submission'); ?>
													<input type="hidden" name="submission_id" value="<?= $sub->id; ?>">
													<input type="hidden" name="assignment_id" value="<?= $assignment->id; ?>">
													<div class="modal-body">
														<div class="mb-3">
															<label class="form-label fw-semibold">Marks Awarded (Out of <?= $assignment->max_marks; ?>) <span class="text-danger">*</span></label>
															<input type="number" step="0.5" max="<?= $assignment->max_marks; ?>" min="0" name="marks_obtained" class="form-control fw-bold" value="<?= $sub->marks_obtained !== null ? $sub->marks_obtained : $assignment->max_marks; ?>" required>
														</div>
														<div class="mb-3">
															<label class="form-label fw-semibold">Teacher Feedback & Remarks</label>
															<textarea name="teacher_feedback" rows="3" class="form-control" placeholder="Well written, accurate calculations, neat diagrams..."><?= htmlspecialchars($sub->teacher_feedback ?: ''); ?></textarea>
														</div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
														<button type="submit" class="btn btn-success btn-sm"><i class="bx bx-check"></i> Save Grade</button>
													</div>
												<?= form_close(); ?>
											</div>
										</div>
									</div>

								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="7" class="text-center py-4 text-muted">
								No student submissions received yet for this assignment.
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
