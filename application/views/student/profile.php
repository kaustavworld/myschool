<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Student Portal</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">My Profile</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('student/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<div class="container-fluid p-0">
			<div class="main-body">
				<div class="row">
					<div class="col-lg-4">
						<div class="card radius-10">
							<div class="card-body">
								<div class="d-flex flex-column align-items-center text-center">
									<img src="<?= base_url($student ? $student->photo : 'assets/images/avatars/avatar-4.png'); ?>" alt="Student Photo" class="rounded-circle p-1 bg-primary" width="110" height="110">
									<div class="mt-3">
										<h5 class="mb-1 fw-bold"><?= htmlspecialchars($student ? $student->first_name . ' ' . $student->last_name : 'Rahul Roy'); ?></h5>
										<p class="text-muted mb-2 font-14">
											<span class="badge bg-light-primary text-primary px-3 py-1 fs-6">
												<?= htmlspecialchars($student ? $student->class_name : 'Class 8'); ?> - Section <?= htmlspecialchars($student ? $student->section_name : 'A'); ?>
											</span>
										</p>
										<p class="text-secondary font-13 mb-3">Roll: <strong><?= htmlspecialchars($student ? $student->roll_no : '101'); ?></strong> | ADM: <strong><?= htmlspecialchars($student ? $student->admission_no : 'ADM-2026-0101'); ?></strong></p>
									</div>
								</div>
								<hr class="my-3" />
								<ul class="list-group list-group-flush">
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary">Academic Session:</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($student ? $student->year_name : '2026-2027'); ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary">School Branch:</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($student ? $student->school_name : 'Greenwood High'); ?></span>
									</li>
									<li class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
										<span class="text-secondary">Student ID:</span>
										<span class="fw-semibold text-dark"><?= htmlspecialchars($student ? $student->admission_no : 'ADM-2026-0101'); ?></span>
									</li>
								</ul>
							</div>
						</div>
					</div>

					<div class="col-lg-8">
						<div class="card radius-10">
							<div class="card-header bg-transparent border-bottom">
								<h6 class="mb-0 fw-bold text-primary"><i class="bx bx-user me-2"></i>My Student Profile Details</h6>
							</div>
							<div class="card-body">
								<div class="table-responsive">
									<table class="table table-borderless">
										<tbody>
											<tr>
												<th style="width: 25%;" class="text-muted">Full Name:</th>
												<td class="fw-semibold"><?= htmlspecialchars($student ? $student->first_name . ' ' . $student->last_name : 'Rahul Roy'); ?></td>
												<th style="width: 25%;" class="text-muted">Gender:</th>
												<td class="text-capitalize"><?= htmlspecialchars($student ? $student->gender : 'Male'); ?></td>
											</tr>
											<tr>
												<th class="text-muted">Date of Birth:</th>
												<td><?= $student && $student->dob ? date('d M Y', strtotime($student->dob)) : '14 Apr 2012'; ?></td>
												<th class="text-muted">Blood Group:</th>
												<td><span class="badge bg-light-danger text-danger fw-bold"><?= htmlspecialchars($student ? $student->blood_group : 'O+'); ?></span></td>
											</tr>
											<tr>
												<th class="text-muted">Class & Section:</th>
												<td class="fw-bold text-primary"><?= htmlspecialchars($student ? $student->class_name : 'Class 8'); ?> (Sec <?= htmlspecialchars($student ? $student->section_name : 'A'); ?>)</td>
												<th class="text-muted">Roll Number:</th>
												<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($student ? $student->roll_no : '101'); ?></span></td>
											</tr>
											<tr>
												<th class="text-muted">Guardian Name:</th>
												<td class="fw-semibold"><?= htmlspecialchars($student ? $student->emergency_contact_name : 'Subhash Roy'); ?></td>
												<th class="text-muted">Guardian Phone:</th>
												<td><i class="bx bx-phone text-success"></i> <?= htmlspecialchars($student ? $student->phone : '+91 98444 55501'); ?></td>
											</tr>
											<tr>
												<th class="text-muted">Address:</th>
												<td colspan="3"><?= htmlspecialchars($student ? $student->address : 'Flat 402, Sunshine Heights, Lake Road'); ?></td>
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
