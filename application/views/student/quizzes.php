<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Student Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Online Quizzes & Assessments</li>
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
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('error'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<!-- Active Quizzes Grid -->
<div class="row row-cols-1 row-cols-md-2 g-3 mb-4">
	<?php if (!empty($quizzes)): ?>
		<?php foreach ($quizzes as $q): ?>
			<div class="col">
				<div class="card radius-10 border-top border-0 border-4 border-primary h-100 mb-0 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-2">
							<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary me-3">
								<i class='bx bx-brain'></i>
							</div>
							<div>
								<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($q->subject_name); ?></span>
								<h5 class="mb-0 fw-bold text-dark mt-1"><?= htmlspecialchars($q->title); ?></h5>
							</div>
						</div>
						<p class="text-muted font-13 mb-3"><?= htmlspecialchars($q->description ?: 'Multiple choice questions testing core subject concepts.'); ?></p>
						
						<div class="row g-2 text-center py-2 mb-3 bg-light rounded font-13">
							<div class="col-4">
								<span class="text-muted d-block">Duration</span>
								<strong><i class="bx bx-time text-info"></i> <?= $q->duration_minutes; ?> Mins</strong>
							</div>
							<div class="col-4">
								<span class="text-muted d-block">Questions</span>
								<strong><i class="bx bx-help-circle text-primary"></i> <?= $q->total_questions; ?> MCQs</strong>
							</div>
							<div class="col-4">
								<span class="text-muted d-block">Pass Score</span>
								<strong><i class="bx bx-check text-success"></i> <?= $q->pass_marks; ?> / <?= $q->total_marks; ?></strong>
							</div>
						</div>

						<a href="<?= site_url('student/take_quiz/' . $q->id); ?>" class="btn btn-primary w-100 py-2 fw-semibold">
							<i class="bx bx-play me-1"></i> Start Online Quiz
						</a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else: ?>
		<div class="col-12">
			<div class="card radius-10 p-4 text-center text-muted">
				<i class="bx bx-help-circle fs-1 d-block mb-2"></i>
				No online quizzes scheduled at this time.
			</div>
		</div>
	<?php endif; ?>
</div>

<!-- Attempt Score History Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-history text-primary me-1"></i> My Past Quiz Attempt History</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Quiz Title</th>
						<th>Subject</th>
						<th>Score Obtained</th>
						<th>Result</th>
						<th>Attempted Date</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($attempts)): ?>
						<?php foreach ($attempts as $att): ?>
							<tr>
								<td class="fw-bold font-14"><?= htmlspecialchars($att->quiz_title); ?></td>
								<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($att->subject_name); ?></span></td>
								<td><strong class="text-primary font-14"><?= $att->score; ?> / <?= $att->total_marks; ?></strong></td>
								<td>
									<?php if ($att->status === 'passed'): ?>
										<span class="badge bg-success"><i class="bx bx-check-circle me-1"></i> PASSED</span>
									<?php else: ?>
										<span class="badge bg-danger"><i class="bx bx-x-circle me-1"></i> FAILED</span>
									<?php endif; ?>
								</td>
								<td><span class="text-muted font-13"><?= date('d M Y, h:i A', strtotime($att->attempted_at)); ?></span></td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="5" class="text-center py-4 text-muted">No past quiz attempts found.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
