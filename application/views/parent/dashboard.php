<div class="page-wrapper">
	<div class="page-content">
		<!-- Parent Welcome Banner -->
		<div class="card radius-10 bg-gradient-deepblue text-white mb-4" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
			<div class="card-body p-4">
				<div class="d-flex align-items-center">
					<div class="widgets-icons-2 rounded-circle bg-white text-primary me-3">
						<i class='bx bx-heart'></i>
					</div>
					<div>
						<h4 class="mb-1 text-white fw-bold">Welcome, <?= htmlspecialchars($parent ? ($parent->guardian_name ?: ($parent->father_name ?: 'Mr. Subhash Roy')) : 'Parent'); ?>! 👋</h4>
						<p class="mb-0 text-white-50 font-14">Parent & Guardian Monitoring Hub &bull; Greenwood International School</p>
					</div>
					<div class="ms-auto d-none d-md-block">
						<span class="badge bg-light text-primary px-3 py-2 fs-6"><i class="bx bx-check-shield me-1"></i> Verified Guardian</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Child Profile Card & Selector -->
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-4">
			<div class="card-body">
				<div class="d-flex align-items-center flex-wrap gap-3">
					<img src="<?= base_url(!empty($selected_child) && !empty($selected_child->photo) ? $selected_child->photo : 'assets/images/avatars/avatar-4.png'); ?>" class="rounded-circle p-1 bg-primary" width="75" height="75" alt="Child Photo">
					<div>
						<span class="badge bg-light-primary text-primary mb-1">Enrolled Child</span>
						<h5 class="mb-0 fw-bold"><?= htmlspecialchars(!empty($selected_child) ? $selected_child->first_name . ' ' . $selected_child->last_name : 'Rahul Roy'); ?></h5>
						<p class="text-muted font-14 mb-0">
							Class: <strong><?= htmlspecialchars(!empty($selected_child) ? $selected_child->class_name : 'Class 8'); ?> - Section <?= htmlspecialchars(!empty($selected_child) ? $selected_child->section_name : 'A'); ?></strong> &bull; 
							Roll No: <strong><?= htmlspecialchars(!empty($selected_child) ? $selected_child->roll_no : '101'); ?></strong> &bull; 
							ADM: <strong><?= htmlspecialchars(!empty($selected_child) ? $selected_child->admission_no : 'ADM-2026-0101'); ?></strong>
						</p>
					</div>
					<div class="ms-auto d-flex gap-2">
						<a href="<?= site_url('parent/child/' . (!empty($selected_child) ? $selected_child->id : 1)); ?>" class="btn btn-primary btn-sm">
							<i class="bx bx-user me-1"></i> Full Child Profile
						</a>
					</div>
				</div>
			</div>
		</div>

		<!-- Child Key Performance Metrics -->
		<div class="row row-cols-1 row-cols-md-4 g-3 mb-4">
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-success mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Attendance Rate</p>
								<h4 class="my-1 text-success">92.5%</h4>
								<p class="mb-0 font-13 text-success"><i class="bx bx-check"></i> Present: 22 / 24 Days</p>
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
								<p class="mb-0 text-secondary">Average Marks</p>
								<h4 class="my-1 text-primary">84% (Grade A)</h4>
								<p class="mb-0 font-13 text-muted">Rank: 3rd in Class</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bx-award'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-warning mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Pending Fees</p>
								<h4 class="my-1 text-warning">₹800</h4>
								<p class="mb-0 font-13 text-muted">Tuition installment</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto"><i class='bx bx-credit-card'></i></div>
						</div>
					</div>
				</div>
			</div>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-3 border-info mb-0">
					<div class="card-body">
						<div class="d-flex align-items-center">
							<div>
								<p class="mb-0 text-secondary">Assignments</p>
								<h4 class="my-1 text-info">2 Active</h4>
								<p class="mb-0 font-13 text-muted">Due 30th Aug</p>
							</div>
							<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-task'></i></div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Quick Actions for Parents -->
		<div class="card radius-10 mb-4">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-grid-alt me-1 text-primary"></i> Parent Quick Services</h6>
			</div>
			<div class="card-body">
				<div class="row row-cols-2 row-cols-md-4 g-3 text-center">
					<div class="col">
						<button class="card radius-10 bg-light-primary border-0 p-3 h-100 w-100 text-primary" onclick="alert('Attendance Module will open in Phase 2!')">
							<i class="bx bx-calendar-check fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">View Attendance</h6>
							<small class="text-muted">Monthly breakdown</small>
						</button>
					</div>
					<div class="col">
						<button class="card radius-10 bg-light-success border-0 p-3 h-100 w-100 text-success" onclick="alert('Report Card & Results will open in LMS Phase!')">
							<i class="bx bx-file fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">View Results</h6>
							<small class="text-muted">Report cards & grades</small>
						</button>
					</div>
					<div class="col">
						<button class="card radius-10 bg-light-warning border-0 p-3 h-100 w-100 text-warning" onclick="alert('Fee Invoices & Online Payments will open in Phase 4!')">
							<i class="bx bx-dollar fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">Pay School Fees</h6>
							<small class="text-muted">Invoices & receipts</small>
						</button>
					</div>
					<div class="col">
						<button class="card radius-10 bg-light-info border-0 p-3 h-100 w-100 text-info" onclick="alert('Teacher Messaging will open in Communication module!')">
							<i class="bx bx-chat fs-1 mb-2"></i>
							<h6 class="mb-0 fw-bold">Teacher Chat</h6>
							<small class="text-muted">Direct messaging</small>
						</button>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
