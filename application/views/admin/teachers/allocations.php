<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Academic Management</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item"><a href="<?= site_url('teachers'); ?>">Teachers</a></li>
						<li class="breadcrumb-item active" aria-current="page">Subject Allocations</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('teachers'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Teachers Directory</a>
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

		<div class="row">
			<!-- Allocation Assignment Card (Form) -->
			<div class="col-xl-4">
				<div class="card radius-10 border-start border-0 border-3 border-primary">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-plus-circle me-1"></i> Allocate Subject to Teacher</h6>
					</div>
					<div class="card-body">
						<?= form_open('teachers/assign_allocation'); ?>
							<div class="mb-3">
								<label class="form-label fw-semibold">Select Teacher <span class="text-danger">*</span></label>
								<select name="teacher_id" class="form-select" required>
									<option value="">-- Choose Teacher --</option>
									<?php foreach ($teachers as $t): ?>
										<option value="<?= $t->id; ?>" <?= (isset($filters['teacher_id']) && $filters['teacher_id'] == $t->id) ? 'selected' : ''; ?>>
											<?= htmlspecialchars($t->first_name . ' ' . $t->last_name); ?> (<?= htmlspecialchars($t->employee_id); ?>)
										</option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="mb-3">
								<label class="form-label fw-semibold">Select Class <span class="text-danger">*</span></label>
								<select name="class_id" id="allocClassSelect" class="form-select" required>
									<option value="">-- Choose Class --</option>
									<?php foreach ($classes as $c): ?>
										<option value="<?= $c->id; ?>">
											<?= htmlspecialchars($c->name); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="mb-3">
								<label class="form-label fw-semibold">Section (Optional)</label>
								<select name="section_id" id="allocSectionSelect" class="form-select">
									<option value="">All Sections</option>
								</select>
								<small class="text-muted font-12">Leave as "All Sections" if teacher teaches the whole class.</small>
							</div>

							<div class="mb-3">
								<label class="form-label fw-semibold">Select Subject <span class="text-danger">*</span></label>
								<select name="subject_id" class="form-select" required>
									<option value="">-- Choose Subject --</option>
									<?php foreach ($subjects as $sub): ?>
										<option value="<?= $sub->id; ?>">
											<?= htmlspecialchars($sub->name); ?> (<?= htmlspecialchars($sub->code ?: 'General'); ?>)
										</option>
									<?php endforeach; ?>
								</select>
							</div>

							<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
								<i class="bx bx-check me-1"></i> Save Subject Allocation
							</button>
						<?= form_close(); ?>
					</div>
				</div>
			</div>

			<!-- Allocation Matrix Table -->
			<div class="col-xl-8">
				<div class="card radius-10">
					<div class="card-header bg-transparent border-bottom">
						<div class="d-flex align-items-center">
							<div>
								<h6 class="mb-0 fw-bold"><i class="bx bx-grid-alt me-1 text-primary"></i> Current Academic Allocations Matrix (<?= count($allocations); ?> records)</h6>
							</div>
						</div>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive">
							<table class="table table-hover align-middle mb-0">
								<thead class="table-light">
									<tr>
										<th>Teacher</th>
										<th>Class & Section</th>
										<th>Subject</th>
										<th>Subject Code</th>
										<th class="text-end">Action</th>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($allocations)): ?>
										<?php foreach ($allocations as $al): ?>
											<tr>
												<td>
													<div class="d-flex align-items-center">
														<img src="<?= base_url($al->teacher_photo ?: 'assets/images/avatars/avatar-2.png'); ?>" class="rounded-circle p-1 border" width="40" height="40" alt="Avatar">
														<div class="ms-2">
															<h6 class="mb-0 font-14 fw-bold">
																<a href="<?= site_url('teachers/profile/' . $al->teacher_id); ?>" class="text-dark">
																	<?= htmlspecialchars($al->first_name . ' ' . $al->last_name); ?>
																</a>
															</h6>
															<small class="text-muted"><?= htmlspecialchars($al->employee_id); ?></small>
														</div>
													</div>
												</td>
												<td>
													<span class="fw-bold text-primary"><?= htmlspecialchars($al->class_name); ?></span>
													<span class="badge bg-light-secondary text-secondary ms-1">Sec: <?= htmlspecialchars($al->section_name ?: 'All'); ?></span>
												</td>
												<td>
													<div class="fw-semibold"><?= htmlspecialchars($al->subject_name); ?></div>
													<small class="text-muted text-capitalize"><?= htmlspecialchars($al->subject_type); ?></small>
												</td>
												<td>
													<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($al->subject_code ?: 'N/A'); ?></span>
												</td>
												<td class="text-end">
													<a href="<?= site_url('teachers/delete_allocation/' . $al->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to remove this teacher subject allocation?');" title="Remove">
														<i class="bx bx-trash"></i>
													</a>
												</td>
											</tr>
										<?php endforeach; ?>
									<?php else: ?>
										<tr>
											<td colspan="5" class="text-center py-4 text-muted">
												No allocations assigned yet. Use the form on the left to map teachers to classes and subjects.
											</td>
										</tr>
									<?php endif; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>

<!-- Dynamic Sections Script for Allocations -->
<script>
document.addEventListener("DOMContentLoaded", function() {
	var allocClassSelect = document.getElementById('allocClassSelect');
	var allocSectionSelect = document.getElementById('allocSectionSelect');

	if (allocClassSelect) {
		allocClassSelect.addEventListener('change', function() {
			var classId = this.value;
			allocSectionSelect.innerHTML = '<option value="">All Sections</option>';

			if (!classId) return;

			fetch('<?= site_url("students/ajax_sections/"); ?>' + classId)
				.then(response => response.json())
				.then(data => {
					data.forEach(function(sec) {
						var opt = document.createElement('option');
						opt.value = sec.id;
						opt.textContent = 'Section ' + sec.name;
						allocSectionSelect.appendChild(opt);
					});
				});
		});
	}
});
</script>
