<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">User Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">All Users</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('users/create'); ?>" class="btn btn-primary"><i class="bx bx-user-plus"></i> Add New User</a>
	</div>
</div>
<!--end breadcrumb-->

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('success'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<!-- Filter Bar -->
<div class="card radius-10">
	<div class="card-body">
		<form method="GET" action="<?= site_url('users'); ?>" class="row g-3 align-items-end">
			<div class="col-md-3">
				<label class="form-label font-13">Filter by Role</label>
				<select name="role" class="form-select">
					<option value="">All Roles</option>
					<?php foreach ($roles as $r): ?>
						<option value="<?= $r->slug; ?>" <?= ($selected_role === $r->slug) ? 'selected' : ''; ?>><?= htmlspecialchars($r->name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label font-13">Filter by School Branch</label>
				<select name="school_id" class="form-select">
					<option value="">All Branches</option>
					<?php foreach ($schools as $sch): ?>
						<option value="<?= $sch->id; ?>" <?= ($selected_school == $sch->id) ? 'selected' : ''; ?>><?= htmlspecialchars($sch->name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label font-13">Filter by Status</label>
				<select name="status" class="form-select">
					<option value="">All Statuses</option>
					<option value="active" <?= ($selected_status === 'active') ? 'selected' : ''; ?>>Active</option>
					<option value="inactive" <?= ($selected_status === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
					<option value="banned" <?= ($selected_status === 'banned') ? 'selected' : ''; ?>>Banned</option>
				</select>
			</div>
			<div class="col-md-3 d-flex gap-2">
				<button type="submit" class="btn btn-primary flex-grow-1"><i class="bx bx-filter-alt"></i> Apply Filter</button>
				<a href="<?= site_url('users'); ?>" class="btn btn-outline-secondary">Reset</a>
			</div>
		</form>
	</div>
</div>

<!-- Users List -->
<div class="card radius-10">
	<div class="card-body">
		<div class="table-responsive">
			<table class="table table-striped table-bordered align-middle">
				<thead class="table-light">
					<tr>
						<th>#</th>
						<th>User Name</th>
						<th>Email</th>
						<th>Role</th>
						<th>Campus / Branch</th>
						<th>Phone</th>
						<th>Status</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($users)): ?>
						<?php $i = 1; foreach ($users as $usr): ?>
							<tr>
								<td><?= $i++; ?></td>
								<td>
									<div class="d-flex align-items-center">
										<img src="<?= base_url($usr->avatar ?: 'assets/images/avatars/avatar-2.png'); ?>" class="rounded-circle" width="38" height="38" alt="avatar">
										<div class="ms-2">
											<h6 class="mb-0 font-14"><?= htmlspecialchars($usr->name); ?></h6>
											<small class="text-secondary font-12">ID: #<?= $usr->id; ?></small>
										</div>
									</div>
								</td>
								<td><?= htmlspecialchars($usr->email); ?></td>
								<td>
									<?php
									$badgeColor = 'bg-secondary';
									if ($usr->role === 'super_admin') $badgeColor = 'bg-danger';
									elseif ($usr->role === 'school_admin') $badgeColor = 'bg-primary';
									elseif ($usr->role === 'teacher') $badgeColor = 'bg-info text-dark';
									elseif ($usr->role === 'student') $badgeColor = 'bg-success';
									elseif ($usr->role === 'parent') $badgeColor = 'bg-warning text-dark';
									elseif ($usr->role === 'accountant') $badgeColor = 'bg-dark';
									elseif ($usr->role === 'librarian') $badgeColor = 'bg-secondary';
									?>
									<span class="badge <?= $badgeColor; ?> text-capitalize"><?= str_replace('_', ' ', $usr->role); ?></span>
								</td>
								<td><?= htmlspecialchars($usr->school_name ?: 'Global / Multi-Campus'); ?></td>
								<td><?= htmlspecialchars($usr->phone ?: 'N/A'); ?></td>
								<td>
									<?php if ($usr->status === 'active'): ?>
										<span class="badge bg-light-success text-success"><i class="bx bx-check"></i> Active</span>
									<?php else: ?>
										<span class="badge bg-light-danger text-danger"><?= ucfirst($usr->status); ?></span>
									<?php endif; ?>
								</td>
								<td>
									<div class="d-flex order-actions gap-2">
										<a href="<?= site_url('users/edit/' . $usr->id); ?>" class="text-primary bg-light-primary border-0 p-2 rounded" title="Edit Profile"><i class="bx bxs-edit"></i></a>
										<?php if ($usr->role !== 'super_admin' || $usr->id != $this->session->userdata('user')['id']): ?>
											<a href="<?= site_url('users/delete/' . $usr->id); ?>" class="text-danger bg-light-danger border-0 p-2 rounded" onclick="return confirm('Are you sure you want to delete this user?');" title="Delete User"><i class="bx bxs-trash"></i></a>
										<?php endif; ?>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4">No users found matching the filter criteria.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
