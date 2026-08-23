<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Super Admin</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">System Overview</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<a href="<?= site_url('schools/create'); ?>" class="btn btn-primary"><i class="bx bx-plus"></i> Add New Branch</a>
			<a href="<?= site_url('users/create'); ?>" class="btn btn-outline-primary"><i class="bx bx-user-plus"></i> Add User</a>
		</div>
	</div>
</div>
<!--end breadcrumb-->

<!-- Stat Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-info">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Branches / Schools</p>
						<h4 class="my-1 text-info"><?= $total_schools; ?></h4>
						<p class="mb-0 font-13"><span class="text-success"><i class="bx bx-check-circle"></i> Active</span> Multi-Campus</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto">
						<i class='bx bxs-institution'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Total Students</p>
						<h4 class="my-1 text-success"><?= $total_students; ?></h4>
						<p class="mb-0 font-13">Enrolled in classes</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto">
						<i class='bx bxs-graduation'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-warning">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Teaching Faculty</p>
						<h4 class="my-1 text-warning"><?= $total_teachers; ?></h4>
						<p class="mb-0 font-13">Active teachers</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-gradient-orange text-white ms-auto">
						<i class='bx bxs-user-badge'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-danger">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Classes & Curriculum</p>
						<h4 class="my-1 text-danger"><?= $total_classes; ?> Classes / <?= $total_subjects; ?> Subjects</h4>
						<p class="mb-0 font-13">Session: <strong><?= $current_year ? $current_year->year_name : '2026-2027'; ?></strong></p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto">
						<i class='bx bxs-book-bookmark'></i>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--end Stat Cards-->

<!-- School Branches & Quick Setup -->
<div class="row">
	<div class="col-12 col-lg-8">
		<div class="card radius-10">
			<div class="card-header bg-transparent">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold">School Branches / Campuses</h6>
					</div>
					<div class="ms-auto">
						<a href="<?= site_url('schools'); ?>" class="btn btn-sm btn-outline-primary">View All</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>School / Branch Name</th>
								<th>Code</th>
								<th>Phone</th>
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($recent_schools)): ?>
								<?php foreach ($recent_schools as $school): ?>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<div class="recent-product-img bg-light-primary text-primary rounded-circle p-2 me-2">
													<i class="bx bx-buildings fs-4"></i>
												</div>
												<div class="ms-2">
													<h6 class="mb-1 font-14"><?= htmlspecialchars($school->name); ?></h6>
													<p class="mb-0 font-13 text-secondary"><?= htmlspecialchars($school->email ?: 'N/A'); ?></p>
												</div>
											</div>
										</td>
										<td><span class="badge bg-light-primary text-primary fw-bold"><?= htmlspecialchars($school->code); ?></span></td>
										<td><?= htmlspecialchars($school->phone ?: 'N/A'); ?></td>
										<td>
											<?php if ($school->status === 'active'): ?>
												<span class="badge bg-light-success text-success"><i class="bx bx-check"></i> Active</span>
											<?php else: ?>
												<span class="badge bg-light-danger text-danger">Inactive</span>
											<?php endif; ?>
										</td>
										<td>
											<a href="<?= site_url('schools/edit/' . $school->id); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-edit"></i></a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="5" class="text-center py-3">No school branches found.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="col-12 col-lg-4">
		<div class="card radius-10">
			<div class="card-header bg-transparent">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold">Super Admin Shortcuts</h6>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="list-group list-group-flush">
					<a href="<?= site_url('schools/create'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-plus-circle text-primary fs-5"></i> Add New Branch</span>
						<i class="bx bx-chevron-right text-secondary"></i>
					</a>
					<a href="<?= site_url('academic/years'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-calendar text-success fs-5"></i> Academic Sessions</span>
						<span class="badge bg-success rounded-pill"><?= $current_year ? $current_year->year_name : '2026-2027'; ?></span>
					</a>
					<a href="<?= site_url('academic/classes'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-book-open text-warning fs-5"></i> Classes & Sections</span>
						<span class="badge bg-warning text-dark rounded-pill"><?= $total_classes; ?></span>
					</a>
					<a href="<?= site_url('users'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-group text-info fs-5"></i> Manage Users</span>
						<i class="bx bx-chevron-right text-secondary"></i>
					</a>
					<a href="<?= site_url('roles'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-shield-quarter text-danger fs-5"></i> Roles & Permissions</span>
						<span class="badge bg-danger rounded-pill">7 Roles</span>
					</a>
					<a href="<?= site_url('settings'); ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
						<span class="d-flex align-items-center gap-2"><i class="bx bx-cog text-secondary fs-5"></i> System Settings</span>
						<i class="bx bx-chevron-right text-secondary"></i>
					</a>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- System User Accounts Breakdown -->
<div class="row">
	<div class="col-12">
		<div class="card radius-10">
			<div class="card-header bg-transparent">
				<div class="d-flex align-items-center">
					<div>
						<h6 class="mb-0 fw-bold">Recent System Users</h6>
					</div>
					<div class="ms-auto">
						<a href="<?= site_url('users'); ?>" class="btn btn-sm btn-outline-primary">Manage All Users</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table align-middle mb-0">
						<thead class="table-light">
							<tr>
								<th>User</th>
								<th>Email</th>
								<th>Assigned Role</th>
								<th>School / Branch</th>
								<th>Status</th>
								<th>Registered</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($recent_users)): ?>
								<?php foreach ($recent_users as $usr): ?>
									<tr>
										<td>
											<div class="d-flex align-items-center">
												<img src="<?= base_url($usr->avatar ?: 'assets/images/avatars/avatar-2.png'); ?>" class="rounded-circle" width="35" height="35" alt="avatar">
												<div class="ms-2">
													<h6 class="mb-0 font-14"><?= htmlspecialchars($usr->name); ?></h6>
												</div>
											</div>
										</td>
										<td><?= htmlspecialchars($usr->email); ?></td>
										<td><span class="badge bg-primary text-capitalize"><?= str_replace('_', ' ', $usr->role); ?></span></td>
										<td><?= htmlspecialchars($usr->school_name ?: 'Global / Super'); ?></td>
										<td>
											<?php if ($usr->status === 'active'): ?>
												<span class="badge bg-light-success text-success">Active</span>
											<?php else: ?>
												<span class="badge bg-light-danger text-danger"><?= ucfirst($usr->status); ?></span>
											<?php endif; ?>
										</td>
										<td><?= date('M d, Y', strtotime($usr->created_at)); ?></td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="6" class="text-center py-3">No users registered yet.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
