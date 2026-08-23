<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Students</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item"><a href="<?= site_url('students'); ?>">Students</a></li>
						<li class="breadcrumb-item active" aria-current="page">New Admission</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('students'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Directory</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<?= form_open('students/store', ['class' => 'needs-validation']); ?>

		<div class="row">
			<div class="col-xl-8">
				<!-- Section 1: Academic Allocation -->
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-book-open me-2"></i>1. Academic & Enrollment Details</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-4">
								<label class="form-label fw-semibold">Academic Session <span class="text-danger">*</span></label>
								<select name="academic_year_id" class="form-select" required>
									<?php foreach ($academic_years as $y): ?>
										<option value="<?= $y->id; ?>" <?= ($y->is_current) ? 'selected' : ''; ?>>
											<?= htmlspecialchars($y->year_name); ?> <?= ($y->is_current) ? '(Current)' : ''; ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Admission Number <span class="text-danger">*</span></label>
								<input type="text" name="admission_no" class="form-control fw-bold text-primary <?= form_error('admission_no') ? 'is-invalid' : ''; ?>" value="<?= set_value('admission_no', $suggested_admission_no); ?>" required>
								<?= form_error('admission_no', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Admission Date</label>
								<input type="date" name="admission_date" class="form-control" value="<?= set_value('admission_date', date('Y-m-d')); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
								<select name="class_id" id="classSelect" class="form-select <?= form_error('class_id') ? 'is-invalid' : ''; ?>" required>
									<option value="">-- Select Class --</option>
									<?php foreach ($classes as $c): ?>
										<option value="<?= $c->id; ?>" <?= set_select('class_id', $c->id); ?>>
											<?= htmlspecialchars($c->name); ?>
										</option>
									<?php endforeach; ?>
								</select>
								<?= form_error('class_id', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Section</label>
								<select name="section_id" id="sectionSelect" class="form-select">
									<option value="">-- Select Section --</option>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Roll Number</label>
								<input type="text" name="roll_no" class="form-control" placeholder="e.g. 101" value="<?= set_value('roll_no'); ?>">
							</div>
						</div>
					</div>
				</div>

				<!-- Section 2: Student Personal Info -->
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-user me-2"></i>2. Student Personal Information</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
								<input type="text" name="first_name" class="form-control <?= form_error('first_name') ? 'is-invalid' : ''; ?>" placeholder="First name" value="<?= set_value('first_name'); ?>" required>
								<?= form_error('first_name', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
								<input type="text" name="last_name" class="form-control <?= form_error('last_name') ? 'is-invalid' : ''; ?>" placeholder="Last name" value="<?= set_value('last_name'); ?>" required>
								<?= form_error('last_name', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
								<select name="gender" class="form-select" required>
									<option value="male" <?= set_select('gender', 'male', TRUE); ?>>Male</option>
									<option value="female" <?= set_select('gender', 'female'); ?>>Female</option>
									<option value="other" <?= set_select('gender', 'other'); ?>>Other</option>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Date of Birth</label>
								<input type="date" name="dob" class="form-control" value="<?= set_value('dob'); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Blood Group</label>
								<select name="blood_group" class="form-select">
									<option value="">-- Select --</option>
									<option value="A+">A+</option>
									<option value="A-">A-</option>
									<option value="B+">B+</option>
									<option value="B-">B-</option>
									<option value="O+">O+</option>
									<option value="O-">O-</option>
									<option value="AB+">AB+</option>
									<option value="AB-">AB-</option>
								</select>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Student Email (Optional)</label>
								<input type="email" name="email" class="form-control" placeholder="student@example.com" value="<?= set_value('email'); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Student Phone</label>
								<input type="text" name="phone" class="form-control" placeholder="+91 ..." value="<?= set_value('phone'); ?>">
							</div>
							<div class="col-12">
								<label class="form-label fw-semibold">Residential Address</label>
								<textarea name="address" rows="2" class="form-control" placeholder="Complete street address"><?= set_value('address'); ?></textarea>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">City</label>
								<input type="text" name="city" class="form-control" placeholder="City" value="<?= set_value('city'); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">State / Province</label>
								<input type="text" name="state" class="form-control" placeholder="State" value="<?= set_value('state'); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Postal / Zip Code</label>
								<input type="text" name="zip_code" class="form-control" placeholder="Zip code" value="<?= set_value('zip_code'); ?>">
							</div>
						</div>
					</div>
				</div>

				<!-- Section 3: Guardian / Parent Info -->
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-shield-quarter me-2"></i>3. Parents & Guardian Details</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">Father's Name</label>
								<input type="text" name="father_name" class="form-control" placeholder="Father's full name" value="<?= set_value('father_name'); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Father's Occupation</label>
								<input type="text" name="father_occupation" class="form-control" placeholder="Occupation" value="<?= set_value('father_occupation'); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Mother's Name</label>
								<input type="text" name="mother_name" class="form-control" placeholder="Mother's full name" value="<?= set_value('mother_name'); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Mother's Occupation</label>
								<input type="text" name="mother_occupation" class="form-control" placeholder="Occupation" value="<?= set_value('mother_occupation'); ?>">
							</div>

							<div class="col-12"><hr class="my-2 text-muted"></div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Primary Guardian Name <span class="text-danger">*</span></label>
								<input type="text" name="guardian_name" class="form-control <?= form_error('guardian_name') ? 'is-invalid' : ''; ?>" placeholder="Name of primary contact" value="<?= set_value('guardian_name'); ?>" required>
								<?= form_error('guardian_name', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Guardian Relation <span class="text-danger">*</span></label>
								<select name="guardian_relation" class="form-select" required>
									<option value="Father">Father</option>
									<option value="Mother">Mother</option>
									<option value="Brother">Brother</option>
									<option value="Sister">Sister</option>
									<option value="Other">Other Relative / Legal Guardian</option>
								</select>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Guardian Phone / Mobile <span class="text-danger">*</span></label>
								<input type="text" name="guardian_phone" class="form-control <?= form_error('guardian_phone') ? 'is-invalid' : ''; ?>" placeholder="+91 ..." value="<?= set_value('guardian_phone'); ?>" required>
								<?= form_error('guardian_phone', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Guardian Email (For Parent Portal)</label>
								<input type="email" name="guardian_email" class="form-control" placeholder="guardian@example.com" value="<?= set_value('guardian_email'); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Sidebar / Settings Column -->
			<div class="col-xl-4">
				<!-- Portal Login Account Creation -->
				<div class="card radius-10 mb-3 border-start border-0 border-3 border-primary">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold"><i class="bx bx-key me-2 text-primary"></i>Portal User Accounts</h6>
					</div>
					<div class="card-body">
						<p class="text-muted small">Automatically generate login credentials for student & guardian portals.</p>
						<div class="form-check form-switch mb-3">
							<input class="form-check-input" type="checkbox" name="create_student_account" value="1" id="switchStudentLogin" checked>
							<label class="form-check-label fw-semibold" for="switchStudentLogin">Create Student Portal Login</label>
							<div class="text-muted font-12">Login via Student Email (Password default: <code>12345678</code>)</div>
						</div>
						<div class="form-check form-switch mb-2">
							<input class="form-check-input" type="checkbox" name="create_parent_account" value="1" id="switchParentLogin" checked>
							<label class="form-check-label fw-semibold" for="switchParentLogin">Create Parent Portal Login</label>
							<div class="text-muted font-12">Login via Guardian Email (Password default: <code>12345678</code>)</div>
						</div>
					</div>
				</div>

				<!-- Emergency Contact & Previous School -->
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold"><i class="bx bx-phone-call me-2 text-danger"></i>Emergency & History</h6>
					</div>
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label fw-semibold">Emergency Contact Person</label>
							<input type="text" name="emergency_contact_name" class="form-control" placeholder="Contact person">
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Emergency Phone</label>
							<input type="text" name="emergency_contact_phone" class="form-control" placeholder="+91 ...">
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Previous School Attended</label>
							<input type="text" name="previous_school" class="form-control" placeholder="e.g. St. Peter Junior School">
						</div>
					</div>
				</div>

				<!-- Submit Card -->
				<div class="card radius-10 bg-light-primary border-primary">
					<div class="card-body text-center">
						<h6 class="fw-bold mb-2">Ready to Admit Student?</h6>
						<p class="text-muted small mb-3">Review all details before submitting. Student ID & Roll will be registered immediately.</p>
						<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
							<i class="bx bx-check-double me-1"></i> Submit & Complete Admission
						</button>
					</div>
				</div>
			</div>
		</div>

		<?= form_close(); ?>
	</div>
</div>

<!-- Dynamic Sections Script -->
<script>
document.addEventListener("DOMContentLoaded", function() {
	var classSelect = document.getElementById('classSelect');
	var sectionSelect = document.getElementById('sectionSelect');

	if (classSelect) {
		classSelect.addEventListener('change', function() {
			var classId = this.value;
			sectionSelect.innerHTML = '<option value="">Loading sections...</option>';

			if (!classId) {
				sectionSelect.innerHTML = '<option value="">-- Select Section --</option>';
				return;
			}

			fetch('<?= site_url("students/ajax_sections/"); ?>' + classId)
				.then(response => response.json())
				.then(data => {
					sectionSelect.innerHTML = '<option value="">-- Select Section --</option>';
					data.forEach(function(sec) {
						var opt = document.createElement('option');
						opt.value = sec.id;
						opt.textContent = 'Section ' + sec.name;
						sectionSelect.appendChild(opt);
					});
				})
				.catch(err => {
					sectionSelect.innerHTML = '<option value="">Section A</option>';
				});
		});

		// Trigger on page load if class already selected
		if (classSelect.value) {
			classSelect.dispatchEvent(new Event('change'));
		}
	}
});
</script>
