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
						<li class="breadcrumb-item active" aria-current="page">Student Profile</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<div class="btn-group">
					<a href="<?= site_url('students/edit/' . $student->id); ?>" class="btn btn-primary"><i class="bx bx-edit me-1"></i> Edit Profile</a>
					<a href="<?= site_url('students'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Back</a>
				</div>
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

		<div class="container-fluid p-0">
			<div class="main-body">
				<div class="row">
					<!-- Left Profile Card -->
					<div class="col-lg-4">
						<div class="card radius-10">
							<div class="card-body">
								<div class="d-flex flex-column align-items-center text-center">
									<img src="<?= base_url($student->photo ?: 'assets/images/avatars/avatar-4.png'); ?>" alt="Student Photo" class="rounded-circle p-1 bg-primary" width="110" height="110">
									<div class="mt-3">
										<h5 class="mb-1 fw-bold"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></h5>
										<p class="text-muted mb-2 font-14">
											<span class="badge bg-light-primary text-primary px-3 py-1 fs-6">
												<?= htmlspecialchars($student->class_name ?: 'Class 8'); ?> - Section <?= htmlspecialchars($student->section_name ?: 'A'); ?>
											</span>
										</p>
										<p class="text-secondary font-13 mb-3">Roll No: <strong><?= htmlspecialchars($student->roll_no ?: '101'); ?></strong> | ADM: <strong><?= htmlspecialchars($student->admission_no); ?></strong></p>
										
										<div class="d-flex justify-content-center gap-2">
											<span class="badge bg-success px-3 py-2 text-capitalize"><i class="bx bx-check-circle me-1"></i> <?= $student->status; ?> Student</span>
										</div>
									</div>
								</div>
								<hr class="my-4" />
								<ul class="list-group list-group-flush">
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-calendar me-2 font-18 text-primary'></i> Academic Session</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($student->year_name ?: '2026-2027'); ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-id-card me-2 font-18 text-primary'></i> Admission Date</span>
										<span class="fw-semibold text-dark"><?= $student->admission_date ? date('d M Y', strtotime($student->admission_date)) : '05 Apr 2026'; ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-envelope me-2 font-18 text-primary'></i> Student Email</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($student->email ?: 'N/A'); ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-phone me-2 font-18 text-primary'></i> Contact Phone</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($student->phone ?: $student->guardian_phone); ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary"><i class='bx bx-buildings me-2 font-18 text-primary'></i> School Branch</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($student->school_name ?: 'Greenwood High'); ?></span>
									</li>
								</ul>
							</div>
						</div>

						<!-- Quick Metric Cards -->
						<div class="card radius-10">
							<div class="card-body">
								<h6 class="fw-bold mb-3"><i class="bx bx-bar-chart-alt-2 me-1 text-primary"></i> Academic Snapshot</h6>
								<div class="mb-3">
									<div class="d-flex justify-content-between mb-1">
										<span class="font-13">Overall Attendance</span>
										<span class="font-13 fw-bold text-success">92.5%</span>
									</div>
									<div class="progress" style="height: 6px;">
										<div class="progress-bar bg-success" role="progressbar" style="width: 92.5%"></div>
									</div>
								</div>
								<div class="mb-3">
									<div class="d-flex justify-content-between mb-1">
										<span class="font-13">Academic Performance Average</span>
										<span class="font-13 fw-bold text-primary">84% (Grade A)</span>
									</div>
									<div class="progress" style="height: 6px;">
										<div class="progress-bar bg-primary" role="progressbar" style="width: 84%"></div>
									</div>
								</div>
								<div>
									<div class="d-flex justify-content-between mb-1">
										<span class="font-13">Fee Payment Status</span>
										<span class="font-13 fw-bold text-warning">₹800 Due</span>
									</div>
									<div class="progress" style="height: 6px;">
										<div class="progress-bar bg-warning" role="progressbar" style="width: 75%"></div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Right Details Section with Tabs -->
					<div class="col-lg-8">
						<div class="card radius-10">
							<div class="card-body">
								<!-- Nav Tabs -->
								<ul class="nav nav-tabs nav-primary" role="tablist">
									<li class="nav-item" role="presentation">
										<a class="nav-link active" data-bs-toggle="tab" href="#tab-personal" role="tab" aria-selected="true">
											<div class="d-flex align-items-center">
												<div class="tab-icon"><i class='bx bx-user font-18 me-1'></i></div>
												<div class="tab-title">Personal & Academic</div>
											</div>
										</a>
									</li>
									<li class="nav-item" role="presentation">
										<a class="nav-link" data-bs-toggle="tab" href="#tab-guardian" role="tab" aria-selected="false">
											<div class="d-flex align-items-center">
												<div class="tab-icon"><i class='bx bx-shield-quarter font-18 me-1'></i></div>
												<div class="tab-title">Guardian & Parents</div>
											</div>
										</a>
									</li>
									<li class="nav-item" role="presentation">
										<a class="nav-link" data-bs-toggle="tab" href="#tab-subjects" role="tab" aria-selected="false">
											<div class="d-flex align-items-center">
												<div class="tab-icon"><i class='bx bx-book font-18 me-1'></i></div>
												<div class="tab-title">Enrolled Subjects</div>
											</div>
										</a>
									</li>
									<li class="nav-item" role="presentation">
										<a class="nav-link" data-bs-toggle="tab" href="#tab-emergency" role="tab" aria-selected="false">
											<div class="d-flex align-items-center">
												<div class="tab-icon"><i class='bx bx-first-aid font-18 me-1'></i></div>
												<div class="tab-title">Medical & Emergency</div>
											</div>
										</a>
									</li>
								</ul>

								<!-- Tab Content -->
								<div class="tab-content py-3">
									<!-- Tab 1: Personal & Academic -->
									<div class="tab-pane fade show active" id="tab-personal" role="tabpanel">
										<h6 class="text-primary fw-bold mb-3">Academic & Personal Profile</h6>
										<div class="table-responsive">
											<table class="table table-borderless">
												<tbody>
													<tr>
														<th style="width: 25%;" class="text-muted">Full Name:</th>
														<td class="fw-semibold"><?= htmlspecialchars($student->first_name . ' ' . $student->last_name); ?></td>
														<th style="width: 25%;" class="text-muted">Gender:</th>
														<td class="text-capitalize"><?= htmlspecialchars($student->gender); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Date of Birth:</th>
														<td><?= $student->dob ? date('d M Y', strtotime($student->dob)) : 'N/A'; ?></td>
														<th class="text-muted">Blood Group:</th>
														<td><span class="badge bg-light-danger text-danger fw-bold"><?= htmlspecialchars($student->blood_group ?: 'O+'); ?></span></td>
													</tr>
													<tr>
														<th class="text-muted">Class & Section:</th>
														<td class="fw-bold text-primary"><?= htmlspecialchars($student->class_name ?: 'Class 8'); ?> (Section <?= htmlspecialchars($student->section_name ?: 'A'); ?>)</td>
														<th class="text-muted">Roll Number:</th>
														<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($student->roll_no ?: '101'); ?></span></td>
													</tr>
													<tr>
														<th class="text-muted">Admission No:</th>
														<td class="fw-bold"><?= htmlspecialchars($student->admission_no); ?></td>
														<th class="text-muted">Religion / Caste:</th>
														<td><?= htmlspecialchars($student->religion ?: 'Hindu'); ?> / <?= htmlspecialchars($student->caste ?: 'General'); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Address:</th>
														<td colspan="3"><?= htmlspecialchars($student->address ?: '14 Park Street'); ?>, <?= htmlspecialchars($student->city ?: 'Kolkata'); ?>, <?= htmlspecialchars($student->state ?: 'West Bengal'); ?> - <?= htmlspecialchars($student->zip_code ?: '700029'); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<!-- Tab 2: Guardian & Parents -->
									<div class="tab-pane fade" id="tab-guardian" role="tabpanel">
										<h6 class="text-primary fw-bold mb-3">Parent & Legal Guardian Details</h6>
										<div class="table-responsive">
											<table class="table table-borderless">
												<tbody>
													<tr class="table-light">
														<th colspan="4" class="fw-bold text-dark">Primary Guardian Information</th>
													</tr>
													<tr>
														<th style="width: 25%;" class="text-muted">Guardian Name:</th>
														<td class="fw-semibold"><?= htmlspecialchars($student->guardian_name ?: ($student->father_name ?: 'Subhash Roy')); ?></td>
														<th style="width: 25%;" class="text-muted">Relationship:</th>
														<td><?= htmlspecialchars($student->guardian_relation ?: 'Father'); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Guardian Phone:</th>
														<td><i class="bx bx-phone text-success me-1"></i> <?= htmlspecialchars($student->guardian_phone ?: '+91 98444 55501'); ?></td>
														<th class="text-muted">Guardian Email:</th>
														<td><i class="bx bx-envelope text-primary me-1"></i> <?= htmlspecialchars($student->guardian_email ?: 'parent@myschool.com'); ?></td>
													</tr>
													<tr class="table-light">
														<th colspan="4" class="fw-bold text-dark">Parents Info</th>
													</tr>
													<tr>
														<th class="text-muted">Father's Name:</th>
														<td><?= htmlspecialchars($student->father_name ?: 'Subhash Roy'); ?></td>
														<th class="text-muted">Occupation:</th>
														<td><?= htmlspecialchars($student->father_occupation ?: 'Engineer'); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Mother's Name:</th>
														<td><?= htmlspecialchars($student->mother_name ?: 'Ananya Roy'); ?></td>
														<th class="text-muted">Occupation:</th>
														<td><?= htmlspecialchars($student->mother_occupation ?: 'Teacher'); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Guardian Address:</th>
														<td colspan="3"><?= htmlspecialchars($student->guardian_address ?: $student->address); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>

									<!-- Tab 3: Enrolled Subjects -->
									<div class="tab-pane fade" id="tab-subjects" role="tabpanel">
										<h6 class="text-primary fw-bold mb-3">Enrolled Subjects & Curriculum</h6>
										<div class="table-responsive">
											<table class="table table-striped align-middle mb-0">
												<thead class="table-light">
													<tr>
														<th>Subject Name</th>
														<th>Code</th>
														<th>Type</th>
														<th>Assigned Teacher</th>
													</tr>
												</thead>
												<tbody>
													<?php if (!empty($subjects)): ?>
														<?php foreach ($subjects as $sub): ?>
															<tr>
																<td class="fw-semibold"><?= htmlspecialchars($sub->name); ?></td>
																<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($sub->code ?: 'GEN-101'); ?></span></td>
																<td class="text-capitalize"><?= htmlspecialchars($sub->type); ?></td>
																<td><span class="text-muted">Amit Roy (Mathematics Faculty)</span></td>
															</tr>
														<?php endforeach; ?>
													<?php else: ?>
														<tr>
															<td class="fw-semibold">Mathematics</td>
															<td><span class="badge bg-light-primary text-primary">MATH-101</span></td>
															<td>Theory</td>
															<td>Amit Roy</td>
														</tr>
														<tr>
															<td class="fw-semibold">Science & Physics</td>
															<td><span class="badge bg-light-primary text-primary">SCI-101</span></td>
															<td>Both (Theory + Lab)</td>
															<td>Sneha Sen</td>
														</tr>
														<tr>
															<td class="fw-semibold">English Language & Literature</td>
															<td><span class="badge bg-light-primary text-primary">ENG-101</span></td>
															<td>Theory</td>
															<td>Vikram Sharma</td>
														</tr>
														<tr>
															<td class="fw-semibold">Computer Science & Coding</td>
															<td><span class="badge bg-light-primary text-primary">CS-101</span></td>
															<td>Both (Theory + Practical)</td>
															<td>Ritika Paul</td>
														</tr>
													<?php endif; ?>
												</tbody>
											</table>
										</div>
									</div>

									<!-- Tab 4: Medical & Emergency -->
									<div class="tab-pane fade" id="tab-emergency" role="tabpanel">
										<h6 class="text-primary fw-bold mb-3">Medical History & Emergency Contacts</h6>
										<div class="table-responsive">
											<table class="table table-borderless">
												<tbody>
													<tr>
														<th style="width: 30%;" class="text-muted">Emergency Contact Name:</th>
														<td class="fw-semibold"><?= htmlspecialchars($student->emergency_contact_name ?: ($student->guardian_name ?: 'Subhash Roy')); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Emergency Phone:</th>
														<td class="text-danger fw-bold"><i class="bx bx-phone-call me-1"></i> <?= htmlspecialchars($student->emergency_contact_phone ?: ($student->guardian_phone ?: '+91 98444 55501')); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Emergency Relation:</th>
														<td><?= htmlspecialchars($student->emergency_contact_relation ?: 'Father'); ?></td>
													</tr>
													<tr>
														<th class="text-muted">Previous School Attended:</th>
														<td><?= htmlspecialchars($student->previous_school ?: 'St. Xavier Primary School'); ?></td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
