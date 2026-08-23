		<!--start header -->
		<header>
			<div class="topbar d-flex align-items-center">
				<nav class="navbar navbar-expand gap-3">
					<div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
					</div>

					<div class="d-none d-sm-flex align-items-center">
						<span class="badge bg-light-primary text-primary px-3 py-2 fw-bold font-13">
							<i class="bx bxs-institution me-1"></i> Greenwood International School
						</span>
					</div>

					<div class="top-menu ms-auto">
						<ul class="navbar-nav align-items-center gap-2">
							<li class="nav-item dark-mode d-none d-sm-flex">
								<a class="nav-link dark-mode-icon" href="javascript:;" title="Toggle Dark Mode"><i class='bx bx-moon'></i></a>
							</li>

							<!-- Notification Bell -->
							<li class="nav-item">
								<a class="nav-link position-relative" href="<?= site_url('notifications'); ?>" title="Notification Center">
									<i class='bx bx-bell fs-5'></i>
								</a>
							</li>

							<!-- Notice Board Shortcut -->
							<li class="nav-item d-none d-sm-flex">
								<a class="nav-link position-relative" href="<?= site_url('notices'); ?>" title="School Notices">
									<i class='bx bx-broadcast fs-5'></i>
								</a>
							</li>
						</ul>
					</div>

					<!-- Portal Switcher Dropdown in Topbar -->
					<div class="dropdown">
						<button class="btn btn-sm btn-outline-primary dropdown-toggle d-flex align-items-center px-3 font-13 fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
							<i class="bx bx-transfer-alt me-1"></i> Switch Portal
						</button>
						<ul class="dropdown-menu dropdown-menu-end shadow">
							<li class="dropdown-header text-uppercase font-11 fw-bold text-muted">Select Role Portal</li>
							<li><a class="dropdown-item d-flex align-items-center py-2" href="<?= site_url('switch-portal/super_admin'); ?>"><i class="bx bx-shield-quarter text-primary fs-5 me-2"></i><span>Super Admin Portal</span></a></li>
							<li><a class="dropdown-item d-flex align-items-center py-2" href="<?= site_url('switch-portal/school_admin'); ?>"><i class="bx bx-building-house text-info fs-5 me-2"></i><span>Principal Portal</span></a></li>
							<li><a class="dropdown-item d-flex align-items-center py-2" href="<?= site_url('switch-portal/teacher'); ?>"><i class="bx bx-user-voice text-success fs-5 me-2"></i><span>Teacher Portal (Amit Roy)</span></a></li>
							<li><a class="dropdown-item d-flex align-items-center py-2" href="<?= site_url('switch-portal/student'); ?>"><i class="bx bx-book-reader text-warning fs-5 me-2"></i><span>Student Portal (Rahul Roy)</span></a></li>
							<li><a class="dropdown-item d-flex align-items-center py-2" href="<?= site_url('switch-portal/parent'); ?>"><i class="bx bx-heart text-danger fs-5 me-2"></i><span>Parent Portal (Subhash Roy)</span></a></li>
							<li><a class="dropdown-item d-flex align-items-center py-2" href="<?= site_url('switch-portal/accountant'); ?>"><i class="bx bx-dollar-circle text-secondary fs-5 me-2"></i><span>Accountant Portal</span></a></li>
						</ul>
					</div>

					<div class="user-box dropdown px-2">
						<a class="d-flex align-items-center nav-link dropdown-toggle gap-2 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
							<img src="<?= base_url(isset($user_avatar) && !empty($user_avatar) ? $user_avatar : 'assets/images/avatars/avatar-2.png'); ?>" class="user-img" alt="user avatar">
							<div class="user-info d-none d-md-block">
								<p class="user-name mb-0"><?= isset($user_name) ? $user_name : 'Admin User'; ?></p>
								<p class="designattion mb-0"><?= isset($user_role) ? $user_role : 'Administrator'; ?></p>
							</div>
						</a>
						<ul class="dropdown-menu dropdown-menu-end shadow">
							<li><a class="dropdown-item d-flex align-items-center" href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-circle fs-5 me-2"></i><span>Dashboard</span></a></li>
							<li>
								<div class="dropdown-divider mb-0"></div>
							</li>
							<li><a class="dropdown-item d-flex align-items-center text-danger" href="<?= site_url('auth/logout'); ?>"><i class="bx bx-log-out-circle fs-5 me-2 text-danger"></i><span>Logout</span></a></li>
						</ul>
					</div>
				</nav>
			</div>
		</header>
		<!--end header -->
