<div class="page-wrapper">
	<div class="page-content">
		<!-- Student Welcome Banner -->
		<div class="card radius-10 bg-gradient-cosmic text-white mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
			<div class="card-body p-4">
				<div class="d-flex align-items-center">
					<img src="<?= base_url($student ? $student->photo : 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 bg-white" width="75" height="75" alt="Avatar">
					<div class="ms-3">
						<h4 class="mb-1 text-white fw-bold">Hello, <?= htmlspecialchars($student ? $student->first_name : 'Student'); ?>! 🎓</h4>
						<p class="mb-0 text-white-50 font-14">
							Class: <strong><?= htmlspecialchars($student ? $student->class_name : 'Class 8'); ?> - Section <?= htmlspecialchars($student ? $student->section_name : 'A'); ?></strong> &bull; 
							Roll No: <strong><?= htmlspecialchars($student ? $student->roll_no : '101'); ?></strong> &bull; 
							ADM: <strong><?= htmlspecialchars($student ? $student->admission_no : 'ADM-2026-0101'); ?></strong>
						</p>
					</div>
					<div class="ms-auto d-none d-lg-block">
						<a href="<?= site_url('student/profile'); ?>" class="btn btn-light btn-sm text-primary fw-semibold"><i class="bx bx-user me-1"></i> My Profile</a>
					</div>
				</div>
			</div>
		</div>

		<!-- Quick Metric Cards -->
		<div class="row row-cols-1 row-cols-md-4 g-3 mb-4">
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-success mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">My Attendance</p>
								<h4 class="my-1 text-success">92.5%</h4>
								<p class="mb-0 font-13 text-success"><i class="bx bx-check-circle"></i> Excellent Attendance</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-calendar-check'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-primary mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Enrolled Subjects</p>
								<h4 class="my-1 text-primary">5 Subjects</h4>
								<p class="mb-0 font-13 text-muted"><a href="<?= site_url('student/subjects'); ?>" class="text-primary text-decoration-none">View Curriculum &rarr;</a></p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bx-book-reader'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-warning mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Pending Homework</p>
								<h4 class="my-1 text-warning">2 Active</h4>
								<p class="mb-0 font-13 text-muted">Algebra & Physics Lab</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto"><i class='bx bx-task'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-info mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Upcoming Exam</p>
								<h4 class="my-1 text-info">Mid-Term</h4>
								<p class="mb-0 font-13 text-muted">Starts 10 Sept 2026</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-award'></i></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Main Two Column Grid -->
		<div class="row">
			<!-- Enrolled Subjects Table -->
			<div class="col-lg-8">
				<div class="card radius-10">
					<div class="card-header bg-transparent border-bottom">
						<div class="d-flex align-items-center">
							<div>
								<h6 class="mb-0 fw-bold"><i class="bx bx-book-open me-1 text-primary"></i> My Subjects & Lessons</h6>
							</div>
							<div class="ms-auto">
								<a href="<?= site_url('student/subjects'); ?>" class="btn btn-sm btn-outline-primary">View Full Curriculum</a>
							</div>
						</div>
					</div>
					<div class="card-body p-0">
						<div class="table-responsive">
							<table class="table table-hover align-middle mb-0">
								<thead class="table-light">
									<tr>
										<th>Subject Name</th>
										<th>Code</th>
										<th>Faculty Teacher</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<div class="widgets-icons-2 rounded bg-light-primary text-primary me-2"><i class='bx bx-math'></i></div>
												<div>
													<h6 class="mb-0 font-14 fw-bold">Mathematics</h6>
													<small class="text-muted">Chapter 1: Real Numbers & Polynomials</small>
												</div>
											</div>
										</td>
										<td><span class="badge bg-light-primary text-primary">MATH-101</span></td>
										<td>Amit Roy</td>
										<td>
											<button class="btn btn-sm btn-primary" onclick="alert('LMS Chapter materials will be available in Phase 3!')">
												<i class="bx bx-play-circle"></i> Study
											</button>
										</td>
									</tr>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<div class="widgets-icons-2 rounded bg-light-success text-success me-2"><i class='bx bx-atom'></i></div>
												<div>
													<h6 class="mb-0 font-14 fw-bold">Science & Physics</h6>
													<small class="text-muted">Chapter 1: Motion & Force Laws</small>
												</div>
											</div>
										</td>
										<td><span class="badge bg-light-success text-success">SCI-101</span></td>
										<td>Sneha Sen</td>
										<td>
											<button class="btn btn-sm btn-success" onclick="alert('LMS Chapter materials will be available in Phase 3!')">
												<i class="bx bx-play-circle"></i> Study
											</button>
										</td>
									</tr>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<div class="widgets-icons-2 rounded bg-light-info text-info me-2"><i class='bx bx-book-content'></i></div>
												<div>
													<h6 class="mb-0 font-14 fw-bold">English Language</h6>
													<small class="text-muted">Unit 1: Prose & Creative Writing</small>
												</div>
											</div>
										</td>
										<td><span class="badge bg-light-info text-info">ENG-101</span></td>
										<td>Vikram Sharma</td>
										<td>
											<button class="btn btn-sm btn-info text-white" onclick="alert('LMS Chapter materials will be available in Phase 3!')">
												<i class="bx bx-play-circle"></i> Study
											</button>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<!-- Notice & Announcements -->
			<div class="col-lg-4">
				<div class="card radius-10">
					<div class="card-header bg-transparent border-bottom">
						<h6 class="mb-0 fw-bold"><i class="bx bx-bell me-1 text-danger"></i> School Notice Board</h6>
					</div>
					<div class="card-body">
						<div class="border-start border-3 border-danger ps-3 mb-3">
							<span class="badge bg-light-danger text-danger font-12 mb-1">📢 Important</span>
							<h6 class="mb-1 font-14 fw-bold">Mid-Term Examination Schedule Published</h6>
							<p class="text-muted font-13 mb-0">Examinations start from 10th September 2026. Hall tickets available next week.</p>
						</div>
						<div class="border-start border-3 border-primary ps-3 mb-3">
							<span class="badge bg-light-primary text-primary font-12 mb-1">📅 Academic</span>
							<h6 class="mb-1 font-14 fw-bold">Science Exhibition 2026 Registration</h6>
							<p class="text-muted font-13 mb-0">Submit your working model topics to your science teacher by Friday.</p>
						</div>
						<div class="border-start border-3 border-success ps-3">
							<span class="badge bg-light-success text-success font-12 mb-1">🏅 Sports</span>
							<h6 class="mb-1 font-14 fw-bold">Annual Sports Meet Trials</h6>
							<p class="text-muted font-13 mb-0">Athletics trials will be held after class 3:30 PM on the main ground.</p>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
