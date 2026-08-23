<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Executive Analytics</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Institutional Reports & KPI Dashboard</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<a href="<?= site_url('reports/students'); ?>" class="btn btn-outline-primary"><i class="bx bx-user-pin me-1"></i> Student Demographics</a>
			<a href="<?= site_url('reports/finance'); ?>" class="btn btn-outline-success"><i class="bx bx-dollar me-1"></i> Financial Report</a>
		</div>
	</div>
</div>
<!--end breadcrumb-->

<!-- Top Metric Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Student Strength</p>
						<h4 class="my-1 text-primary"><?= $demographics->total_students; ?> Enrolled</h4>
						<p class="mb-0 font-13 text-muted"><?= $demographics->male_students; ?> Boys &bull; <?= $demographics->female_students; ?> Girls</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bx-group'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Overall Attendance</p>
						<h4 class="my-1 text-success"><?= $attendance->overall_rate; ?>%</h4>
						<p class="mb-0 font-13 text-success"><i class="bx bx-check-double"></i> Healthy Campus Rate</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-calendar-check'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Fee Realization</p>
						<h4 class="my-1 text-info"><?= $finance->efficiency; ?>%</h4>
						<p class="mb-0 font-13 text-muted">₹<?= number_format($finance->total_paid, 2); ?> Collected</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-info text-info ms-auto"><i class='bx bx-wallet'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-warning mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Academic Excellence</p>
						<h4 class="my-1 text-warning">88.4% Pass</h4>
						<p class="mb-0 font-13 text-muted"><?= $academics->a_plus; ?> A+ Honor Roll Students</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto"><i class='bx bx-award'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Two Columns: Class Strength & Academic Distribution -->
<div class="row g-3 mb-4">
	<!-- Left: Class-wise Strength Distribution -->
	<div class="col-12 col-lg-6">
		<div class="card radius-10 h-100">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-bar-chart-alt-2 text-primary me-1"></i> Class-Wise Enrollment Capacity</h6>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover align-middle mb-0 font-13">
						<thead class="table-light">
							<tr>
								<th>Class Standard</th>
								<th>Enrolled Count</th>
								<th>Capacity Status</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($demographics->class_distribution as $cd): ?>
								<tr>
									<td><strong class="text-dark font-14"><?= htmlspecialchars($cd->class_name ?: 'General'); ?></strong></td>
									<td><strong><?= $cd->student_count; ?> Students</strong></td>
									<td>
										<div class="progress" style="height: 6px;">
											<div class="progress-bar bg-primary" role="progressbar" style="width: <?= min(100, $cd->student_count * 10); ?>%;"></div>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- Right: Academic Marks & Grade Breakdown -->
	<div class="col-12 col-lg-6">
		<div class="card radius-10 h-100">
			<div class="card-header bg-transparent border-bottom">
				<h6 class="mb-0 fw-bold"><i class="bx bx-pie-chart-alt-2 text-success me-1"></i> Academic Grade Distribution</h6>
			</div>
			<div class="card-body">
				<div class="d-flex flex-column gap-3">
					<div>
						<div class="d-flex justify-content-between font-13 mb-1">
							<span><strong>Grade A+ (90% - 100%)</strong> &bull; Outstanding</span>
							<strong class="text-success"><?= $academics->a_plus; ?> Scores</strong>
						</div>
						<div class="progress" style="height: 8px;">
							<div class="progress-bar bg-success" style="width: 45%;"></div>
						</div>
					</div>
					<div>
						<div class="d-flex justify-content-between font-13 mb-1">
							<span><strong>Grade A (80% - 89%)</strong> &bull; Very Good</span>
							<strong class="text-primary"><?= $academics->a_grade; ?> Scores</strong>
						</div>
						<div class="progress" style="height: 8px;">
							<div class="progress-bar bg-primary" style="width: 35%;"></div>
						</div>
					</div>
					<div>
						<div class="d-flex justify-content-between font-13 mb-1">
							<span><strong>Grade B (60% - 79%)</strong> &bull; Good</span>
							<strong class="text-info"><?= $academics->b_grade; ?> Scores</strong>
						</div>
						<div class="progress" style="height: 8px;">
							<div class="progress-bar bg-info" style="width: 15%;"></div>
						</div>
					</div>
					<div>
						<div class="d-flex justify-content-between font-13 mb-1">
							<span><strong>Grade C & Below (< 60%)</strong> &bull; Needs Improvement</span>
							<strong class="text-warning"><?= $academics->c_grade; ?> Scores</strong>
						</div>
						<div class="progress" style="height: 8px;">
							<div class="progress-bar bg-warning" style="width: 5%;"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
