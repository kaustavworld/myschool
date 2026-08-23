<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">User Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('users'); ?>">Users</a></li>
				<li class="breadcrumb-item active" aria-current="page"><?= isset($user_data) ? 'Edit User' : 'Create User'; ?></li>
			</ol>
		</nav>
	</div>
</div>
<!--end breadcrumb-->

<div class="row">
	<div class="col-xl-9 mx-auto">
		<div class="card border-top border-0 border-4 border-primary">
			<div class="card-body p-5">
				<div class="card-title d-flex align-items-center mb-4">
					<div><i class="bx bxs-user-account me-1 font-22 text-primary"></i></div>
					<h5 class="mb-0 text-primary"><?= isset($user_data) ? 'Edit User Account: ' . htmlspecialchars($user_data->name) : 'Create New User Account'; ?></h5>
				</div>
				<hr>

				<?= form_open(isset($user_data) ? 'users/edit/' . $user_data->id : 'users/create', ['class' => 'row g-3']); ?>
					<div class="col-md-6">
						<label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control <?= form_error('name') ? 'is-invalid' : ''; ?>" id="name" placeholder="e.g. John Doe" value="<?= set_value('name', isset($user_data) ? $user_data->name : ''); ?>" required>
						<?= form_error('name', '<div class="invalid-feedback">', '</div>'); ?>
					</div>

					<div class="col-md-6">
						<label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
						<input type="email" name="email" class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" id="email" placeholder="john@myschool.com" value="<?= set_value('email', isset($user_data) ? $user_data->email : ''); ?>" <?= isset($user_data) ? 'readonly' : 'required'; ?>>
						<?= form_error('email', '<div class="invalid-feedback">', '</div>'); ?>
					</div>

					<div class="col-md-6">
						<label for="role_id" class="form-label">User Role <span class="text-danger">*</span></label>
						<select name="role_id" id="role_id" class="form-select" required>
							<?php foreach ($roles as $r): ?>
								<option value="<?= $r->id; ?>" <?= (isset($user_data) && $user_data->role_id == $r->id) ? 'selected' : ''; ?>>
									<?= htmlspecialchars($r->name); ?> (<?= $r->slug; ?>)
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="col-md-6">
						<label for="school_id" class="form-label">School / Branch</label>
						<select name="school_id" id="school_id" class="form-select">
							<option value="">All Branches / Global (Super Admin)</option>
							<?php foreach ($schools as $sch): ?>
								<option value="<?= $sch->id; ?>" <?= (isset($user_data) && $user_data->school_id == $sch->id) ? 'selected' : ''; ?>>
									<?= htmlspecialchars($sch->name); ?> (<?= $sch->code; ?>)
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="col-md-6">
						<label for="password" class="form-label"><?= isset($user_data) ? 'Change Password (Leave blank to keep current)' : 'Password <span class="text-danger">*</span>'; ?></label>
						<input type="password" name="password" class="form-control <?= form_error('password') ? 'is-invalid' : ''; ?>" id="password" placeholder="Minimum 6 characters" <?= isset($user_data) ? '' : 'required'; ?>>
						<?= form_error('password', '<div class="invalid-feedback">', '</div>'); ?>
					</div>

					<div class="col-md-6">
						<label for="phone" class="form-label">Phone Number</label>
						<input type="text" name="phone" class="form-control" id="phone" placeholder="+1 (555) 123-4567" value="<?= set_value('phone', isset($user_data) ? $user_data->phone : ''); ?>">
					</div>

					<div class="col-md-6">
						<label for="gender" class="form-label">Gender</label>
						<select name="gender" id="gender" class="form-select">
							<option value="male" <?= (isset($user_data) && $user_data->gender === 'male') ? 'selected' : ''; ?>>Male</option>
							<option value="female" <?= (isset($user_data) && $user_data->gender === 'female') ? 'selected' : ''; ?>>Female</option>
							<option value="other" <?= (isset($user_data) && $user_data->gender === 'other') ? 'selected' : ''; ?>>Other</option>
						</select>
					</div>

					<div class="col-md-6">
						<label class="form-label">Account Status</label>
						<div class="form-check form-switch mt-2">
							<input class="form-check-input" type="checkbox" name="status" id="status" value="1" <?= (isset($user_data) && $user_data->status === 'inactive') ? '' : 'checked'; ?>>
							<label class="form-check-label" for="status">Active Account</label>
						</div>
					</div>

					<div class="col-12">
						<label for="address" class="form-label">Address</label>
						<textarea name="address" class="form-control" id="address" rows="2" placeholder="Street, City, Postal code..."><?= set_value('address', isset($user_data) ? $user_data->address : ''); ?></textarea>
					</div>

					<div class="col-12 mt-4">
						<button type="submit" class="btn btn-primary px-5"><i class="bx bx-save"></i> <?= isset($user_data) ? 'Update User' : 'Save User Account'; ?></button>
						<a href="<?= site_url('users'); ?>" class="btn btn-outline-secondary px-4 ms-2">Cancel</a>
					</div>
				<?= form_close(); ?>
			</div>
		</div>
	</div>
</div>
