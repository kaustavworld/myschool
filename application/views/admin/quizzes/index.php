<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Quizzes & Tests</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Online Quiz Engine</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createQuizModal">
			<i class="bx bx-plus me-1"></i> Create Online Quiz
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

<!-- Quizzes Table List -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-help-circle text-primary me-1"></i> Online Quizzes & Tests (<?= count($quizzes); ?> records)</h6>
			</div>
		</div>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Quiz Title</th>
						<th>Class</th>
						<th>Subject</th>
						<th>Duration</th>
						<th>Questions</th>
						<th>Pass Marks</th>
						<th>Student Attempts</th>
						<th class="text-end">Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($quizzes)): ?>
						<?php foreach ($quizzes as $q): ?>
							<tr>
								<td>
									<h6 class="mb-0 font-14 fw-bold">
										<a href="<?= site_url('quizzes/questions/' . $q->id); ?>" class="text-dark">
											<?= htmlspecialchars($q->title); ?>
										</a>
									</h6>
									<small class="text-muted"><?= character_limiter(htmlspecialchars($q->description ?: 'Multiple choice questions assessment.'), 50); ?></small>
								</td>
								<td>
									<span class="fw-bold text-primary"><?= htmlspecialchars($q->class_name); ?></span>
								</td>
								<td>
									<span class="fw-semibold"><?= htmlspecialchars($q->subject_name); ?></span>
								</td>
								<td>
									<span class="badge bg-light-info text-info"><i class="bx bx-time"></i> <?= $q->duration_minutes; ?> Mins</span>
								</td>
								<td>
									<span class="badge bg-light-primary text-primary"><?= $q->total_questions; ?> Questions</span>
								</td>
								<td>
									<span class="font-13"><?= $q->pass_marks; ?> / <?= $q->total_marks; ?></span>
								</td>
								<td>
									<span class="badge bg-light-success text-success"><i class="bx bx-user-check"></i> <?= $q->total_attempts; ?> Attempts</span>
								</td>
								<td class="text-end">
									<div class="btn-group">
										<a href="<?= site_url('quizzes/questions/' . $q->id); ?>" class="btn btn-sm btn-outline-primary" title="Manage Question Bank">
											<i class="bx bx-list-plus me-1"></i> Questions
										</a>
										<a href="<?= site_url('quizzes/delete/' . $q->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this quiz?');" title="Delete">
											<i class="bx bx-trash"></i>
										</a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="8" class="text-center py-4 text-muted">
								No quizzes created yet. Click "Create Online Quiz" to add a new test.
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Create Quiz Modal -->
<div class="modal fade" id="createQuizModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Create Online Quiz</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('quizzes/store'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Quiz Title <span class="text-danger">*</span></label>
						<input type="text" name="title" class="form-control" placeholder="e.g. Science Chapter 1 MCQ Test" required>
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
					<div class="row g-3 mb-3">
						<div class="col-4">
							<label class="form-label fw-semibold">Duration (Mins)</label>
							<input type="number" name="duration_minutes" class="form-control" value="15" required>
						</div>
						<div class="col-4">
							<label class="form-label fw-semibold">Total Marks</label>
							<input type="number" name="total_marks" class="form-control" value="10" required>
						</div>
						<div class="col-4">
							<label class="form-label fw-semibold">Passing Marks</label>
							<input type="number" name="pass_marks" class="form-control" value="4" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Quiz Description</label>
						<textarea name="description" rows="3" class="form-control" placeholder="Topics covered, guidelines..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Create & Add Questions</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
