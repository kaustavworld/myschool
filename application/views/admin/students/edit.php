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
						<li class="breadcrumb-item active" aria-current="page">Edit Student</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('students/profile/' . $student->id); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Profile</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<?= form_open('students/update/' . $student->id); ?>

		<div class="row">
			<div class="col-xl-8">
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-book-open me-2"></i>1. Academic & Enrollment Details</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-4">
								<label class="form-label fw-semibold">Academic Session</label>
								<select name="academic_year_id" class="form-select">
									<?php foreach ($academic_years as $y): ?>
										<option value="<?= $y->id; ?>" <?= ($student->academic_year_id == $y->id) ? 'selected' : ''; ?>>
											<?= htmlspecialchars($y->year_name); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Admission Number</label>
								<input type="text" class="form-control" value="<?= htmlspecialchars($student->admission_no); ?>" disabled>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Admission Date</label>
								<input type="date" name="admission_date" class="form-control" value="<?= $student->admission_date; ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
								<select name="class_id" id="classSelect" class="form-select" required>
									<?php foreach ($classes as $c): ?>
										<option value="<?= $c->id; ?>" <?= ($student->class_id == $c->id) ? 'selected' : ''; ?>>
											<?= htmlspecialchars($c->name); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Section</label>
								<select name="section_id" id="sectionSelect" class="form-select">
									<?php foreach ($sections as $sec): ?>
										<option value="<?= $sec->id; ?>" <?= ($student->section_id == $sec->id) ? 'selected' : ''; ?>>
											Section <?= htmlspecialchars($sec->name); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Roll Number</label>
								<input type="text" name="roll_no" class="form-control" value="<?= htmlspecialchars($student->roll_no ?: ''); ?>">
							</div>
						</div>
					</div>
				</div>

				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-user me-2"></i>2. Student Personal Information</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
								<input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($student->first_name); ?>" required>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
								<input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($student->last_name); ?>" required>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Gender</label>
								<select name="gender" class="form-select">
									<option value="male" <?= ($student->gender == 'male') ? 'selected' : ''; ?>>Male</option>
									<option value="female" <?= ($student->gender == 'female') ? 'selected' : ''; ?>>Female</option>
									<option value="other" <?= ($student->gender == 'other') ? 'selected' : ''; ?>>Other</option>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Date of Birth</label>
								<input type="date" name="dob" class="form-control" value="<?= $student->dob; ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Blood Group</label>
								<input type="text" name="blood_group" class="form-control" value="<?= htmlspecialchars($student->blood_group ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Student Email</label>
								<input type="email" name="email" class="form-control" value="<?= htmlspecialchars($student->email ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Student Phone</label>
								<input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student->phone ?: ''); ?>">
							</div>
							<div class="col-12">
								<label class="form-label fw-semibold">Address</label>
								<textarea name="address" rows="2" class="form-control"><?= htmlspecialchars($student->address ?: ''); ?></textarea>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">City</label>
								<input type="text" name="city" class="form-control" value="<?= htmlspecialchars($student->city ?: ''); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">State</label>
								<input type="text" name="state" class="form-control" value="<?= htmlspecialchars($student->state ?: ''); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Zip Code</label>
								<input type="text" name="zip_code" class="form-control" value="<?= htmlspecialchars($student->zip_code ?: ''); ?>">
							</div>
						</div>
					</div>
				</div>

				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-shield-quarter me-2"></i>3. Parents & Guardian Details</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">Father's Name</label>
								<input type="text" name="father_name" class="form-control" value="<?= htmlspecialchars($student->father_name ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Father's Occupation</label>
								<input type="text" name="father_occupation" class="form-control" value="<?= htmlspecialchars($student->father_occupation ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Mother's Name</label>
								<input type="text" name="mother_name" class="form-control" value="<?= htmlspecialchars($student->mother_name ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Guardian Name</label>
								<input type="text" name="guardian_name" class="form-control" value="<?= htmlspecialchars($student->guardian_name ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Guardian Phone</label>
								<input type="text" name="guardian_phone" class="form-control" value="<?= htmlspecialchars($student->guardian_phone ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Guardian Email</label>
								<input type="email" name="guardian_email" class="form-control" value="<?= htmlspecialchars($student->guardian_email ?: ''); ?>">
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-xl-4">
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold"><i class="bx bx-check-shield me-2 text-primary"></i>Status & Settings</h6>
					</div>
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label fw-semibold">Enrollment Status</label>
							<select name="status" class="form-select">
								<option value="active" <?= ($student->status == 'active') ? 'selected' : ''; ?>>Active</option>
								<option value="inactive" <?= ($student->status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
								<option value="transferred" <?= ($student->status == 'transferred') ? 'selected' : ''; ?>>Transferred</option>
								<option value="graduated" <?= ($student->status == 'graduated') ? 'selected' : ''; ?>>Graduated</option>
							</select>
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Emergency Contact Person</label>
							<input type="text" name="emergency_contact_name" class="form-control" value="<?= htmlspecialchars($student->emergency_contact_name ?: ''); ?>">
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Emergency Phone</label>
							<input type="text" name="emergency_contact_phone" class="form-control" value="<?= htmlspecialchars($student->emergency_contact_phone ?: ''); ?>">
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Previous School</label>
							<input type="text" name="previous_school" class="form-control" value="<?= htmlspecialchars($student->previous_school ?: ''); ?>">
						</div>
						<button type="submit" class="btn btn-primary w-100 py-2"><i class="bx bx-save me-1"></i> Update Student Profile</button>
					</div>
				</div>
			</div>
		</div>

		<?= form_close(); ?>
	</div>
</div>
