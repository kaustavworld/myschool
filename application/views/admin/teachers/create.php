<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Faculty</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item"><a href="<?= site_url('teachers'); ?>">Teachers</a></li>
						<li class="breadcrumb-item active" aria-current="page">Add New Teacher</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('teachers'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Directory</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<?= form_open('teachers/store', ['class' => 'needs-validation']); ?>

		<div class="row">
			<div class="col-xl-8">
				<!-- Section 1: Professional Info -->
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-briefcase me-2"></i>1. Professional & Academic Qualifications</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-4">
								<label class="form-label fw-semibold">Employee ID <span class="text-danger">*</span></label>
								<input type="text" name="employee_id" class="form-control fw-bold text-primary <?= form_error('employee_id') ? 'is-invalid' : ''; ?>" value="<?= set_value('employee_id', $suggested_employee_id); ?>" required>
								<?= form_error('employee_id', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Designation / Role</label>
								<input type="text" name="designation" class="form-control" placeholder="e.g. Senior Math Teacher" value="<?= set_value('designation', 'Teacher'); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Joining Date</label>
								<input type="date" name="joining_date" class="form-control" value="<?= set_value('joining_date', date('Y-m-d')); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Educational Qualifications</label>
								<input type="text" name="qualification" class="form-control" placeholder="e.g. M.Sc (Mathematics), B.Ed" value="<?= set_value('qualification'); ?>">
							</div>
							<div class="col-md-3">
								<label class="form-label fw-semibold">Experience</label>
								<input type="text" name="experience_years" class="form-control" placeholder="e.g. 5 Years" value="<?= set_value('experience_years'); ?>">
							</div>
							<div class="col-md-3">
								<label class="form-label fw-semibold">Monthly Salary (₹)</label>
								<input type="number" step="0.01" name="salary" class="form-control" placeholder="50000.00" value="<?= set_value('salary'); ?>">
							</div>
							<div class="col-12">
								<label class="form-label fw-semibold">Subject Specialization / Bio</label>
								<input type="text" name="specialization" class="form-control" placeholder="e.g. Algebra, Calculus, Theoretical Physics" value="<?= set_value('specialization'); ?>">
							</div>
						</div>
					</div>
				</div>

				<!-- Section 2: Personal Details -->
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-user me-2"></i>2. Personal Information</h6>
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
								<label class="form-label fw-semibold">Teacher Email (Login ID) <span class="text-danger">*</span></label>
								<input type="email" name="email" class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" placeholder="teacher@myschool.com" value="<?= set_value('email'); ?>" required>
								<?= form_error('email', '<div class="invalid-feedback">', '</div>'); ?>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Contact Phone Number</label>
								<input type="text" name="phone" class="form-control" placeholder="+91 ..." value="<?= set_value('phone'); ?>">
							</div>
							<div class="col-12">
								<label class="form-label fw-semibold">Residential Address</label>
								<textarea name="address" rows="2" class="form-control" placeholder="Complete address"><?= set_value('address'); ?></textarea>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Sidebar / Actions -->
			<div class="col-xl-4">
				<div class="card radius-10 mb-3 border-start border-0 border-3 border-primary">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold"><i class="bx bx-key me-2 text-primary"></i>Teacher Portal Login</h6>
					</div>
					<div class="card-body">
						<p class="text-muted small">A user login account will be automatically created with the provided email address.</p>
						<div class="bg-light p-2 rounded small mb-2">
							<div><strong>Default Password:</strong> <code>12345678</code></div>
							<div><strong>Portal Access:</strong> Teacher Dashboard & LMS</div>
						</div>
					</div>
				</div>

				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold"><i class="bx bx-phone-call me-2 text-danger"></i>Emergency Details</h6>
					</div>
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label fw-semibold">Emergency Contact Number</label>
							<input type="text" name="emergency_contact" class="form-control" placeholder="+91 ...">
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Faculty Status</label>
							<select name="status" class="form-select">
								<option value="active">Active Faculty</option>
								<option value="on_leave">On Leave</option>
								<option value="inactive">Inactive</option>
							</select>
						</div>
					</div>
				</div>

				<div class="card radius-10 bg-light-primary border-primary">
					<div class="card-body text-center">
						<h6 class="fw-bold mb-2">Ready to Add Teacher?</h6>
						<p class="text-muted small mb-3">Teacher ID will be generated and login will be activated immediately.</p>
						<button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
							<i class="bx bx-check-double me-1"></i> Save Teacher Profile
						</button>
					</div>
				</div>
			</div>
		</div>

		<?= form_close(); ?>
	</div>
</div>
