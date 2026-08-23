<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Schools & Branches</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('schools'); ?>">Schools</a></li>
				<li class="breadcrumb-item active" aria-current="page"><?= isset($school) ? 'Edit Branch' : 'Add New Branch'; ?></li>
			</ol>
		</nav>
	</div>
</div>
<!--end breadcrumb-->

<div class="row">
	<div class="col-xl-8 mx-auto">
		<div class="card border-top border-0 border-4 border-primary">
			<div class="card-body p-5">
				<div class="card-title d-flex align-items-center mb-4">
					<div><i class="bx bxs-institution me-1 font-22 text-primary"></i></div>
					<h5 class="mb-0 text-primary"><?= isset($school) ? 'Edit School Branch: ' . htmlspecialchars($school->name) : 'Create New School Branch / Campus'; ?></h5>
				</div>
				<hr>

				<?= form_open(isset($school) ? 'schools/edit/' . $school->id : 'schools/create', ['class' => 'row g-3']); ?>
					<div class="col-md-8">
						<label for="name" class="form-label">School / Branch Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control <?= form_error('name') ? 'is-invalid' : ''; ?>" id="name" placeholder="e.g. My School North Campus" value="<?= set_value('name', isset($school) ? $school->name : ''); ?>" required>
						<?= form_error('name', '<div class="invalid-feedback">', '</div>'); ?>
					</div>

					<div class="col-md-4">
						<label for="code" class="form-label">Branch Code <span class="text-danger">*</span></label>
						<input type="text" name="code" class="form-control <?= form_error('code') ? 'is-invalid' : ''; ?>" id="code" placeholder="e.g. SCH-02" value="<?= set_value('code', isset($school) ? $school->code : ''); ?>" <?= isset($school) ? 'readonly' : 'required'; ?>>
						<?= form_error('code', '<div class="invalid-feedback">', '</div>'); ?>
					</div>

					<div class="col-md-6">
						<label for="email" class="form-label">Contact Email</label>
						<input type="email" name="email" class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" id="email" placeholder="contact@campus.myschool.com" value="<?= set_value('email', isset($school) ? $school->email : ''); ?>">
						<?= form_error('email', '<div class="invalid-feedback">', '</div>'); ?>
					</div>

					<div class="col-md-6">
						<label for="phone" class="form-label">Contact Phone</label>
						<input type="text" name="phone" class="form-control" id="phone" placeholder="+1 (555) 000-0000" value="<?= set_value('phone', isset($school) ? $school->phone : ''); ?>">
					</div>

					<div class="col-12">
						<label for="address" class="form-label">Campus Address</label>
						<textarea name="address" class="form-control" id="address" rows="3" placeholder="Full address of the school branch..."><?= set_value('address', isset($school) ? $school->address : ''); ?></textarea>
					</div>

					<div class="col-12">
						<div class="form-check form-switch">
							<input class="form-check-input" type="checkbox" name="status" id="status" value="1" <?= (isset($school) && $school->status === 'inactive') ? '' : 'checked'; ?>>
							<label class="form-check-label" for="status">Active Status (Allow operations and student enrollments)</label>
						</div>
					</div>

					<div class="col-12 mt-4">
						<button type="submit" class="btn btn-primary px-5"><i class="bx bx-save"></i> <?= isset($school) ? 'Update Branch' : 'Save Branch'; ?></button>
						<a href="<?= site_url('schools'); ?>" class="btn btn-outline-secondary px-4 ms-2">Cancel</a>
					</div>
				<?= form_close(); ?>
			</div>
		</div>
	</div>
</div>
