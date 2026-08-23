<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Role-Based Access Control</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Roles & Permissions</li>
			</ol>
		</nav>
	</div>
</div>
<!--end breadcrumb-->

<div class="card radius-10">
	<div class="card-body">
		<div class="d-flex align-items-center mb-3">
			<div>
				<h5 class="mb-0">System User Roles & Access Hierarchy</h5>
				<p class="text-secondary font-13 mb-0">Overview of all user portals and their responsibility levels across the LMS system.</p>
			</div>
		</div>
		<hr>
		<div class="table-responsive">
			<table class="table table-striped table-bordered align-middle">
				<thead class="table-light">
					<tr>
						<th>#</th>
						<th>Role Name</th>
						<th>Slug / Identifier</th>
						<th>Portal Scope & Permissions</th>
						<th>Total Users</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($roles)): ?>
						<?php $i = 1; foreach ($roles as $r): ?>
							<?php
							$badgeColor = 'bg-secondary';
							if ($r->slug === 'super_admin') $badgeColor = 'bg-danger';
							elseif ($r->slug === 'school_admin') $badgeColor = 'bg-primary';
							elseif ($r->slug === 'teacher') $badgeColor = 'bg-info text-dark';
							elseif ($r->slug === 'student') $badgeColor = 'bg-success';
							elseif ($r->slug === 'parent') $badgeColor = 'bg-warning text-dark';
							elseif ($r->slug === 'accountant') $badgeColor = 'bg-dark';
							elseif ($r->slug === 'librarian') $badgeColor = 'bg-secondary';
							?>
							<tr>
								<td><?= $i++; ?></td>
								<td>
									<strong><?= htmlspecialchars($r->name); ?></strong>
								</td>
								<td><span class="badge <?= $badgeColor; ?> font-13"><?= $r->slug; ?></span></td>
								<td><?= htmlspecialchars($r->description); ?></td>
								<td>
									<a href="<?= site_url('users?role=' . $r->slug); ?>" class="btn btn-sm btn-outline-primary">
										View Users
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
