<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Parent Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('parent/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Child Homework & Assignments</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('parent/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Child Selector if multiple -->
<?php if (count($children) > 1): ?>
	<div class="card radius-10 mb-3">
		<div class="card-body py-2">
			<div class="d-flex align-items-center gap-2">
				<span class="fw-bold text-dark me-2">Select Child:</span>
				<?php foreach ($children as $c): ?>
					<a href="<?= site_url('parent/assignments/' . $c->id); ?>" class="btn btn-sm <?= ($student->id == $c->id) ? 'btn-primary' : 'btn-outline-secondary'; ?>">
						<?= htmlspecialchars($c->first_name . ' ' . $c->last_name); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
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
									Due Date: <strong class="text-danger"><?= date('d M Y', strtotime($a->due_date)); ?></strong>
								</p>
							</div>
							<div>
								<?php if (!empty($a->submission) && $a->submission->status === 'evaluated'): ?>
									<span class="badge bg-success fs-6 px-3 py-2">
										<i class="bx bx-check-circle me-1"></i> Marks: <?= $a->submission->marks_obtained; ?> / <?= $a->max_marks; ?>
									</span>
								<?php elseif (!empty($a->submission)): ?>
									<span class="badge bg-info text-white fs-6 px-3 py-2">
										<i class="bx bx-time me-1"></i> Submitted by Child
									</span>
								<?php else: ?>
									<span class="badge bg-warning text-dark fs-6 px-3 py-2">
										<i class="bx bx-error-circle me-1"></i> Pending Submission
									</span>
								<?php endif; ?>
							</div>
						</div>

						<div class="bg-light p-3 rounded font-14">
							<?= nl2br(htmlspecialchars($a->description)); ?>
						</div>

						<?php if (!empty($a->submission) && $a->submission->teacher_feedback): ?>
							<div class="border-top pt-2 mt-2">
								<small class="text-primary fw-bold"><i class="bx bx-comment-detail me-1"></i> Teacher Remarks: "<?= htmlspecialchars($a->submission->teacher_feedback); ?>"</small>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else: ?>
		<div class="col">
			<div class="card radius-10 p-4 text-center text-muted">
				<i class="bx bx-task-x fs-1 d-block mb-2"></i>
				No active assignments assigned for your child.
			</div>
		</div>
	<?php endif; ?>
</div>
