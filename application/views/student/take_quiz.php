<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Online Assessment</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('student/quizzes'); ?>">Quizzes</a></li>
				<li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($quiz->title); ?></li>
			</ol>
		</nav>
	</div>
</div>
<!--end breadcrumb-->

<!-- Quiz Sticky Header & Timer -->
<div class="card radius-10 border-start border-0 border-4 border-primary mb-3 sticky-top shadow-sm" style="top: 70px; z-index: 1000; background: #fff;">
	<div class="card-body py-3">
		<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
			<div>
				<h5 class="mb-0 fw-bold text-dark"><?= htmlspecialchars($quiz->title); ?></h5>
				<small class="text-muted"><?= htmlspecialchars($quiz->subject_name); ?> &bull; <?= count($questions); ?> Questions &bull; Total Marks: <?= $quiz->total_marks; ?></small>
			</div>
			<div class="d-flex align-items-center gap-3">
				<div class="text-end">
					<span class="text-muted small d-block">Time Remaining</span>
					<h4 class="mb-0 fw-bold text-danger" id="quizTimerDisplay"><i class="bx bx-time me-1"></i> <span id="timeString"><?= $quiz->duration_minutes; ?>:00</span></h4>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Quiz Form -->
<?= form_open('student/submit_quiz/' . $quiz->id, ['id' => 'quizForm']); ?>

<div class="row row-cols-1 g-3 mb-4">
	<?php if (!empty($questions)): ?>
		<?php foreach ($questions as $idx => $q): ?>
			<div class="col">
				<div class="card radius-10 border shadow-sm mb-0">
					<div class="card-body">
						<div class="d-flex justify-content-between mb-3">
							<h6 class="fw-bold mb-0 text-dark font-15">
								<span class="badge bg-primary me-2">Q<?= ($idx + 1); ?></span>
								<?= htmlspecialchars($q->question_text); ?>
							</h6>
							<span class="badge bg-light-secondary text-secondary font-12"><?= $q->marks; ?> Mark</span>
						</div>

						<!-- Options Radio List -->
						<div class="row row-cols-1 row-cols-md-2 g-2">
							<div class="col">
								<label class="d-flex align-items-center p-3 rounded border bg-light option-label h-100" style="cursor: pointer;">
									<input type="radio" name="answers[<?= $q->id; ?>]" value="a" class="form-check-input me-3" style="transform: scale(1.3);">
									<span class="font-14"><strong>A)</strong> <?= htmlspecialchars($q->option_a); ?></span>
								</label>
							</div>
							<div class="col">
								<label class="d-flex align-items-center p-3 rounded border bg-light option-label h-100" style="cursor: pointer;">
									<input type="radio" name="answers[<?= $q->id; ?>]" value="b" class="form-check-input me-3" style="transform: scale(1.3);">
									<span class="font-14"><strong>B)</strong> <?= htmlspecialchars($q->option_b); ?></span>
								</label>
							</div>
							<div class="col">
								<label class="d-flex align-items-center p-3 rounded border bg-light option-label h-100" style="cursor: pointer;">
									<input type="radio" name="answers[<?= $q->id; ?>]" value="c" class="form-check-input me-3" style="transform: scale(1.3);">
									<span class="font-14"><strong>C)</strong> <?= htmlspecialchars($q->option_c); ?></span>
								</label>
							</div>
							<div class="col">
								<label class="d-flex align-items-center p-3 rounded border bg-light option-label h-100" style="cursor: pointer;">
									<input type="radio" name="answers[<?= $q->id; ?>]" value="d" class="form-check-input me-3" style="transform: scale(1.3);">
									<span class="font-14"><strong>D)</strong> <?= htmlspecialchars($q->option_d); ?></span>
								</label>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>

		<!-- Final Submit Section -->
		<div class="col">
			<div class="card radius-10 bg-light-primary border-primary">
				<div class="card-body text-center py-4">
					<h5 class="fw-bold mb-2">Completed All Questions?</h5>
					<p class="text-muted small mb-3">Review your selected answers. Once submitted, score and results will be generated immediately.</p>
					<button type="submit" class="btn btn-primary px-5 py-2 fw-semibold fs-6" onclick="return confirm('Are you sure you want to finish and submit the quiz?');">
						<i class="bx bx-check-double me-1"></i> Submit Quiz & Finish
					</button>
				</div>
			</div>
		</div>
	<?php else: ?>
		<div class="col">
			<div class="card radius-10 p-4 text-center text-muted">
				<p class="mb-0">No questions found in this quiz.</p>
			</div>
		</div>
	<?php endif; ?>
</div>

<?= form_close(); ?>

<script>
// Quiz Countdown Timer
document.addEventListener("DOMContentLoaded", function() {
	var totalSeconds = <?= $quiz->duration_minutes; ?> * 60;
	var timerDisplay = document.getElementById('timeString');
	var quizForm     = document.getElementById('quizForm');

	var interval = setInterval(function() {
		totalSeconds--;
		if (totalSeconds <= 0) {
			clearInterval(interval);
			timerDisplay.textContent = '00:00';
			alert('Time has expired! Submitting your answers automatically.');
			quizForm.submit();
			return;
		}

		var minutes = Math.floor(totalSeconds / 60);
		var seconds = totalSeconds % 60;
		timerDisplay.textContent = (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
	}, 1000);
});
</script>
