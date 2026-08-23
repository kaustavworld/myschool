<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Parent Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('parent/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Child Class Routine</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('parent/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Header Banner -->
<div class="card radius-10 bg-light-primary border-primary mb-3">
	<div class="card-body py-3">
		<div class="d-flex align-items-center">
			<div class="font-35 text-primary"><i class='bx bx-calendar-week'></i></div>
			<div class="ms-3">
				<h6 class="mb-0 fw-bold text-primary"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name); ?>'s Weekly Class Routine</h6>
				<p class="mb-0 text-secondary font-13">Class: <strong><?= htmlspecialchars($student->class_name); ?> - Section <?= htmlspecialchars($student->section_name ?: 'A'); ?></strong></p>
			</div>
		</div>
	</div>
</div>

<!-- Weekly Days Grid -->
<div class="row row-cols-1 row-cols-lg-3 row-cols-xl-6 g-3">
	<?php 
	$days = ['monday' => 'Monday', 'tuesday' => 'Tuesday', 'wednesday' => 'Wednesday', 'thursday' => 'Thursday', 'friday' => 'Friday', 'saturday' => 'Saturday']; 
	?>
	<?php foreach ($days as $day_key => $day_title): ?>
		<div class="col">
			<div class="card radius-10 border-top border-0 border-4 border-primary h-100 mb-0 shadow-sm">
				<div class="card-header bg-transparent border-bottom py-2 text-center">
					<h6 class="mb-0 fw-bold text-primary"><?= $day_title; ?></h6>
				</div>
				<div class="card-body p-2">
					<?php if (!empty($timetable['grid'][$day_key])): ?>
						<?php foreach ($timetable['grid'][$day_key] as $slot): ?>
							<div class="card radius-10 bg-light p-2 mb-2 border">
								<div class="mb-1">
									<span class="badge bg-primary font-12"><?= date('h:i A', strtotime($slot->start_time)); ?> - <?= date('h:i A', strtotime($slot->end_time)); ?></span>
								</div>
								<h6 class="font-13 fw-bold mb-0 text-dark"><?= htmlspecialchars($slot->subject_name); ?></h6>
								<small class="text-muted d-block"><i class="bx bx-user font-12"></i> <?= htmlspecialchars($slot->teacher_first_name . ' ' . $slot->teacher_last_name); ?></small>
								<small class="text-secondary"><i class="bx bx-door-open font-12"></i> <?= htmlspecialchars($slot->room_no ?: 'Room 101'); ?></small>
							</div>
						<?php endforeach; ?>
					<?php else: ?>
						<div class="text-center py-4 text-muted">
							<small>No periods</small>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
