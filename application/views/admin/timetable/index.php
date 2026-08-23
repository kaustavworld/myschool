<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Timetable</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Class Weekly Timetable</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSlotModal">
			<i class="bx bx-plus me-1"></i> Add Timetable Period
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

<!-- Class Selector -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('timetables'); ?>" class="row g-3 align-items-end">
			<div class="col-md-4">
				<label class="form-label fw-semibold mb-1">Select Class <span class="text-danger">*</span></label>
				<select name="class_id" id="ttClassSelect" class="form-select form-select-sm" required>
					<?php foreach ($classes as $c): ?>
						<option value="<?= $c->id; ?>" <?= ($class_id == $c->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($c->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-4">
				<label class="form-label fw-semibold mb-1">Section</label>
				<select name="section_id" id="ttSectionSelect" class="form-select form-select-sm">
					<option value="">All Sections</option>
					<?php foreach ($sections as $sec): ?>
						<option value="<?= $sec->id; ?>" <?= ($section_id == $sec->id) ? 'selected' : ''; ?>>
							Section <?= htmlspecialchars($sec->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-4">
				<button type="submit" class="btn btn-sm btn-primary w-100"><i class="bx bx-calendar-week me-1"></i> Load Class Schedule</button>
			</div>
		</form>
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
							<div class="card radius-10 bg-light p-2 mb-2 border position-relative">
								<div class="d-flex justify-content-between align-items-start mb-1">
									<span class="badge bg-primary font-12"><?= date('h:i A', strtotime($slot->start_time)); ?> - <?= date('h:i A', strtotime($slot->end_time)); ?></span>
									<a href="<?= site_url('timetables/delete/' . $slot->id . '?class_id=' . $class_id . '&section_id=' . $section_id); ?>" class="text-danger font-14" onclick="return confirm('Delete this period?');" title="Delete">
										<i class="bx bx-x"></i>
									</a>
								</div>
								<h6 class="font-13 fw-bold mb-0 text-dark"><?= htmlspecialchars($slot->subject_name); ?></h6>
								<small class="text-muted d-block"><i class="bx bx-user font-12"></i> <?= htmlspecialchars($slot->teacher_first_name . ' ' . $slot->teacher_last_name); ?></small>
								<small class="text-secondary"><i class="bx bx-door-open font-12"></i> <?= htmlspecialchars($slot->room_no ?: 'Room 101'); ?></small>
							</div>
						<?php endforeach; ?>
					<?php else: ?>
						<div class="text-center py-4 text-muted">
							<small>No periods scheduled</small>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<!-- Add Period Modal -->
<div class="modal fade" id="addSlotModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Add Timetable Period Slot</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('timetables/store'); ?>
				<input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id); ?>">
				<input type="hidden" name="section_id" value="<?= htmlspecialchars($section_id); ?>">

				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Day of Week <span class="text-danger">*</span></label>
						<select name="day" class="form-select" required>
							<option value="monday">Monday</option>
							<option value="tuesday">Tuesday</option>
							<option value="wednesday">Wednesday</option>
							<option value="thursday">Thursday</option>
							<option value="friday">Friday</option>
							<option value="saturday">Saturday</option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
						<select name="subject_id" class="form-select" required>
							<option value="">-- Select Subject --</option>
							<?php foreach ($subjects as $sub): ?>
								<option value="<?= $sub->id; ?>">
									<?= htmlspecialchars($sub->name); ?> (<?= htmlspecialchars($sub->code ?: 'General'); ?>)
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Assigned Teacher <span class="text-danger">*</span></label>
						<select name="teacher_id" class="form-select" required>
							<option value="">-- Select Teacher --</option>
							<?php foreach ($teachers as $t): ?>
								<option value="<?= $t->id; ?>">
									<?= htmlspecialchars($t->first_name . ' ' . $t->last_name); ?> (<?= htmlspecialchars($t->employee_id); ?>)
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Start Time <span class="text-danger">*</span></label>
							<input type="time" name="start_time" class="form-control" value="09:00" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">End Time <span class="text-danger">*</span></label>
							<input type="time" name="end_time" class="form-control" value="10:00" required>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Classroom / Room No</label>
						<input type="text" name="room_no" class="form-control" placeholder="e.g. Room 201, Lab 2" value="Room 201">
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-save"></i> Save Period</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
	var ttClassSelect = document.getElementById('ttClassSelect');
	var ttSectionSelect = document.getElementById('ttSectionSelect');

	if (ttClassSelect) {
		ttClassSelect.addEventListener('change', function() {
			var classId = this.value;
			ttSectionSelect.innerHTML = '<option value="">Loading sections...</option>';

			if (!classId) return;

			fetch('<?= site_url("students/ajax_sections/"); ?>' + classId)
				.then(response => response.json())
				.then(data => {
					ttSectionSelect.innerHTML = '<option value="">All Sections</option>';
					data.forEach(function(sec) {
						var opt = document.createElement('option');
						opt.value = sec.id;
						opt.textContent = 'Section ' + sec.name;
						ttSectionSelect.appendChild(opt);
					});
				});
		});
	}
});
</script>
