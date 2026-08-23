<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Teacher Portal</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('teacher/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">My Assigned Classes</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('teacher/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
			<?php if (!empty($allocations)): ?>
				<?php foreach ($allocations as $al): ?>
					<div class="col">
						<div class="card radius-10 border-top border-0 border-4 border-primary h-100 shadow-sm">
							<div class="card-body">
								<div class="d-flex align-items-center mb-3">
									<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary me-3">
										<i class='bx bx-book-open'></i>
									</div>
									<div>
										<h5 class="mb-0 fw-bold"><?= htmlspecialchars($al->subject_name); ?></h5>
										<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($al->class_name); ?> - Sec <?= htmlspecialchars($al->section_name ?: 'A'); ?></span>
									</div>
								</div>
								
								<div class="d-flex justify-content-between py-2 border-bottom">
									<span class="text-muted">Subject Code:</span>
									<span class="fw-semibold"><?= htmlspecialchars($al->subject_code ?: 'MATH-101'); ?></span>
								</div>
								<div class="d-flex justify-content-between py-2 border-bottom">
									<span class="text-muted">Type:</span>
									<span class="fw-semibold text-capitalize"><?= htmlspecialchars($al->subject_type); ?></span>
								</div>
								<div class="d-flex justify-content-between py-2 border-bottom">
									<span class="text-muted">Academic Session:</span>
									<span class="fw-semibold"><?= htmlspecialchars($al->year_name ?: '2026-2027'); ?></span>
								</div>

								<div class="row g-2 mt-3">
									<div class="col-6">
										<a href="<?= site_url('teacher/students'); ?>" class="btn btn-sm btn-outline-primary w-100">
											<i class="bx bx-group"></i> Students
										</a>
									</div>
									<div class="col-6">
										<button class="btn btn-sm btn-primary w-100" onclick="alert('Attendance Module will be launched in Phase 2!')">
											<i class="bx bx-calendar-check"></i> Attendance
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php else: ?>
				<div class="col-12">
					<div class="card radius-10 p-4 text-center text-muted">
						<p class="mb-0">No classes assigned yet.</p>
					</div>
				</div>
			<?php endif; ?>
		</div>

	</div>
</div>
