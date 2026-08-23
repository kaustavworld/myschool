<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Quizzes</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('quizzes'); ?>">Quizzes</a></li>
				<li class="breadcrumb-item active" aria-current="page">Question Bank</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('quizzes'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Quizzes</a>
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

<div class="row">
	<!-- Left: Add Question Form -->
	<div class="col-xl-5">
		<div class="card radius-10 border-start border-0 border-3 border-primary mb-3">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-plus-circle me-1"></i> Add MCQ Question</h6>
			</div>
			<div class="card-body">
				<?= form_open('quizzes/store_question/' . $quiz->id); ?>
					<div class="mb-3">
						<label class="form-label fw-semibold">Question Text <span class="text-danger">*</span></label>
						<textarea name="question_text" rows="3" class="form-control" placeholder="Write question statement..." required></textarea>
					</div>
					<div class="mb-2">
						<label class="form-label small fw-semibold">Option A <span class="text-danger">*</span></label>
						<input type="text" name="option_a" class="form-control form-control-sm" placeholder="Option A text" required>
					</div>
					<div class="mb-2">
						<label class="form-label small fw-semibold">Option B <span class="text-danger">*</span></label>
						<input type="text" name="option_b" class="form-control form-control-sm" placeholder="Option B text" required>
					</div>
					<div class="mb-2">
						<label class="form-label small fw-semibold">Option C <span class="text-danger">*</span></label>
						<input type="text" name="option_c" class="form-control form-control-sm" placeholder="Option C text" required>
					</div>
					<div class="mb-3">
						<label class="form-label small fw-semibold">Option D <span class="text-danger">*</span></label>
						<input type="text" name="option_d" class="form-control form-control-sm" placeholder="Option D text" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Correct Option <span class="text-danger">*</span></label>
							<select name="correct_option" class="form-select form-select-sm" required>
								<option value="a">Option A</option>
								<option value="b">Option B</option>
								<option value="c">Option C</option>
								<option value="d">Option D</option>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Marks</label>
							<input type="number" name="marks" class="form-control form-control-sm" value="1" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Explanation / Solution Note</label>
						<textarea name="explanation" rows="2" class="form-control form-control-sm" placeholder="Brief rationale shown after submission..."></textarea>
					</div>
					<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
						<i class="bx bx-plus me-1"></i> Add Question to Bank
					</button>
				<?= form_close(); ?>
			</div>
		</div>
	</div>

	<!-- Right: Questions List -->
	<div class="col-xl-7">
		<div class="card radius-10">
			<div class="card-header bg-transparent border-bottom">
				<div class="d-flex justify-content-between align-items-center">
					<div>
						<h6 class="mb-0 fw-bold"><i class="bx bx-list-ol text-primary me-1"></i> <?= htmlspecialchars($quiz->title); ?> (<?= count($questions); ?> Questions)</h6>
					</div>
					<div>
						<span class="badge bg-light-primary text-primary"><?= $quiz->duration_minutes; ?> Mins &bull; Pass: <?= $quiz->pass_marks; ?> Marks</span>
					</div>
				</div>
			</div>
			<div class="card-body">
				<?php if (!empty($questions)): ?>
					<?php foreach ($questions as $idx => $q): ?>
						<div class="card radius-10 bg-light p-3 mb-3 border">
							<div class="d-flex justify-content-between align-items-start mb-2">
								<h6 class="fw-bold mb-0 text-dark">Q<?= ($idx + 1); ?>. <?= htmlspecialchars($q->question_text); ?></h6>
								<div class="d-flex align-items-center gap-2">
									<span class="badge bg-primary"><?= $q->marks; ?> Mark</span>
									<a href="<?= site_url('quizzes/delete_question/' . $q->id . '/' . $quiz->id); ?>" class="text-danger" onclick="return confirm('Remove question?');">
										<i class="bx bx-trash"></i>
									</a>
								</div>
							</div>
							<div class="row row-cols-1 row-cols-md-2 g-2 font-13 mb-2">
								<div class="col p-2 rounded <?= ($q->correct_option == 'a') ? 'bg-light-success border border-success fw-bold text-success' : 'bg-white border'; ?>">
									A) <?= htmlspecialchars($q->option_a); ?> <?= ($q->correct_option == 'a') ? '✔ (Correct)' : ''; ?>
								</div>
								<div class="col p-2 rounded <?= ($q->correct_option == 'b') ? 'bg-light-success border border-success fw-bold text-success' : 'bg-white border'; ?>">
									B) <?= htmlspecialchars($q->option_b); ?> <?= ($q->correct_option == 'b') ? '✔ (Correct)' : ''; ?>
								</div>
								<div class="col p-2 rounded <?= ($q->correct_option == 'c') ? 'bg-light-success border border-success fw-bold text-success' : 'bg-white border'; ?>">
									C) <?= htmlspecialchars($q->option_c); ?> <?= ($q->correct_option == 'c') ? '✔ (Correct)' : ''; ?>
								</div>
								<div class="col p-2 rounded <?= ($q->correct_option == 'd') ? 'bg-light-success border border-success fw-bold text-success' : 'bg-white border'; ?>">
									D) <?= htmlspecialchars($q->option_d); ?> <?= ($q->correct_option == 'd') ? '✔ (Correct)' : ''; ?>
								</div>
							</div>
							<?php if ($q->explanation): ?>
								<small class="text-muted"><i class="bx bx-info-circle me-1"></i> <?= htmlspecialchars($q->explanation); ?></small>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php else: ?>
					<div class="text-center py-4 text-muted">
						<i class="bx bx-help-circle fs-1 d-block mb-2"></i>
						No questions in this quiz yet. Use the form on the left to add questions.
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
