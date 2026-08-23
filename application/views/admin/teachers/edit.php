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
						<li class="breadcrumb-item active" aria-current="page">Edit Teacher</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('teachers/profile/' . $teacher->id); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back to Profile</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<?= form_open('teachers/update/' . $teacher->id); ?>

		<div class="row">
			<div class="col-xl-8">
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-briefcase me-2"></i>1. Professional & Academic Qualifications</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-4">
								<label class="form-label fw-semibold">Employee ID</label>
								<input type="text" class="form-control" value="<?= htmlspecialchars($teacher->employee_id); ?>" disabled>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Designation / Role</label>
								<input type="text" name="designation" class="form-control" value="<?= htmlspecialchars($teacher->designation ?: 'Teacher'); ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Joining Date</label>
								<input type="date" name="joining_date" class="form-control" value="<?= $teacher->joining_date; ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Educational Qualifications</label>
								<input type="text" name="qualification" class="form-control" value="<?= htmlspecialchars($teacher->qualification ?: ''); ?>">
							</div>
							<div class="col-md-3">
								<label class="form-label fw-semibold">Experience</label>
								<input type="text" name="experience_years" class="form-control" value="<?= htmlspecialchars($teacher->experience_years ?: ''); ?>">
							</div>
							<div class="col-md-3">
								<label class="form-label fw-semibold">Monthly Salary (₹)</label>
								<input type="number" step="0.01" name="salary" class="form-control" value="<?= $teacher->salary; ?>">
							</div>
							<div class="col-12">
								<label class="form-label fw-semibold">Subject Specialization</label>
								<input type="text" name="specialization" class="form-control" value="<?= htmlspecialchars($teacher->specialization ?: ''); ?>">
							</div>
						</div>
					</div>
				</div>

				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-user me-2"></i>2. Personal Information</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
								<input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($teacher->first_name); ?>" required>
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
								<input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($teacher->last_name); ?>" required>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Gender</label>
								<select name="gender" class="form-select">
									<option value="male" <?= ($teacher->gender == 'male') ? 'selected' : ''; ?>>Male</option>
									<option value="female" <?= ($teacher->gender == 'female') ? 'selected' : ''; ?>>Female</option>
									<option value="other" <?= ($teacher->gender == 'other') ? 'selected' : ''; ?>>Other</option>
								</select>
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Date of Birth</label>
								<input type="date" name="dob" class="form-control" value="<?= $teacher->dob; ?>">
							</div>
							<div class="col-md-4">
								<label class="form-label fw-semibold">Blood Group</label>
								<input type="text" name="blood_group" class="form-control" value="<?= htmlspecialchars($teacher->blood_group ?: ''); ?>">
							</div>
							<div class="col-md-6">
								<label class="form-label fw-semibold">Contact Phone Number</label>
								<input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($teacher->phone ?: ''); ?>">
							</div>
							<div class="col-12">
								<label class="form-label fw-semibold">Residential Address</label>
								<textarea name="address" rows="2" class="form-control"><?= htmlspecialchars($teacher->address ?: ''); ?></textarea>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-xl-4">
				<div class="card radius-10 mb-3">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold"><i class="bx bx-check-shield me-2 text-primary"></i>Status & Emergency</h6>
					</div>
					<div class="card-body">
						<div class="mb-3">
							<label class="form-label fw-semibold">Faculty Status</label>
							<select name="status" class="form-select">
								<option value="active" <?= ($teacher->status == 'active') ? 'selected' : ''; ?>>Active Faculty</option>
								<option value="on_leave" <?= ($teacher->status == 'on_leave') ? 'selected' : ''; ?>>On Leave</option>
								<option value="inactive" <?= ($teacher->status == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
							</select>
						</div>
						<div class="mb-3">
							<label class="form-label fw-semibold">Emergency Contact Number</label>
							<input type="text" name="emergency_contact" class="form-control" value="<?= htmlspecialchars($teacher->emergency_contact ?: ''); ?>">
						</div>
						<button type="submit" class="btn btn-primary w-100 py-2"><i class="bx bx-save me-1"></i> Save Changes</button>
					</div>
				</div>
			</div>
		</div>

		<?= form_close(); ?>
	</div>
</div>
