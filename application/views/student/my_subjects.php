<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">Student Portal</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
						<li class="breadcrumb-item active" aria-current="page">My Subjects & Curriculum</li>
					</ol>
				</nav>
			</div>
			<div class="ms-auto">
				<a href="<?= site_url('student/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
			</div>
		</div>
		<!--end breadcrumb-->

		<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
			<div class="col">
				<div class="card radius-10 border-top border-0 border-4 border-primary h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-3">
							<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary me-3">
								<i class='bx bx-math'></i>
							</div>
							<div>
								<h5 class="mb-0 fw-bold">Mathematics</h5>
								<span class="badge bg-light-primary text-primary">MATH-101</span>
							</div>
						</div>
						<p class="text-muted font-13 mb-3">Comprehensive algebra, geometry, trigonometry, and arithmetic problem-solving.</p>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Faculty Teacher:</span>
							<span class="fw-semibold">Amit Roy</span>
						</div>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Total Chapters:</span>
							<span class="fw-semibold">12 Chapters</span>
						</div>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Quizzes Available:</span>
							<span class="fw-semibold text-success">4 Live</span>
						</div>
						<button class="btn btn-primary btn-sm w-100 mt-3" onclick="alert('LMS Chapter Materials will be launched in Phase 3!')">
							<i class="bx bx-book-open me-1"></i> Open Study Materials
						</button>
					</div>
				</div>
			</div>

			<div class="col">
				<div class="card radius-10 border-top border-0 border-4 border-success h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-3">
							<div class="widgets-icons-2 rounded-circle bg-light-success text-success me-3">
								<i class='bx bx-atom'></i>
							</div>
							<div>
								<h5 class="mb-0 fw-bold">Science & Physics</h5>
								<span class="badge bg-light-success text-success">SCI-101</span>
							</div>
						</div>
						<p class="text-muted font-13 mb-3">Physics, Chemistry, and Biology fundamentals with virtual lab experiments.</p>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Faculty Teacher:</span>
							<span class="fw-semibold">Sneha Sen</span>
						</div>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Total Chapters:</span>
							<span class="fw-semibold">10 Chapters</span>
						</div>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Lab Notes:</span>
							<span class="fw-semibold text-info">6 PDF Notes</span>
						</div>
						<button class="btn btn-success btn-sm w-100 mt-3" onclick="alert('LMS Chapter Materials will be launched in Phase 3!')">
							<i class="bx bx-book-open me-1"></i> Open Study Materials
						</button>
					</div>
				</div>
			</div>

			<div class="col">
				<div class="card radius-10 border-top border-0 border-4 border-info h-100 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-3">
							<div class="widgets-icons-2 rounded-circle bg-light-info text-info me-3">
								<i class='bx bx-book-content'></i>
							</div>
							<div>
								<h5 class="mb-0 fw-bold">English Literature</h5>
								<span class="badge bg-light-info text-info">ENG-101</span>
							</div>
						</div>
						<p class="text-muted font-13 mb-3">Grammar, comprehension, poetry analysis, and formal essay composition.</p>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Faculty Teacher:</span>
							<span class="fw-semibold">Vikram Sharma</span>
						</div>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Total Units:</span>
							<span class="fw-semibold">8 Units</span>
						</div>
						<div class="d-flex justify-content-between py-2 border-bottom">
							<span class="text-muted">Assignments:</span>
							<span class="fw-semibold text-warning">1 Due</span>
						</div>
						<button class="btn btn-info text-white btn-sm w-100 mt-3" onclick="alert('LMS Chapter Materials will be launched in Phase 3!')">
							<i class="bx bx-book-open me-1"></i> Open Study Materials
						</button>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
