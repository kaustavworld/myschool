<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">System Settings</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Global Settings</li>
			</ol>
		</nav>
	</div>
</div>
<!--end breadcrumb-->

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('success'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<div class="row">
	<div class="col-xl-9 mx-auto">
		<div class="card border-top border-0 border-4 border-primary">
			<div class="card-body p-5">
				<div class="card-title d-flex align-items-center mb-4">
					<div><i class="bx bxs-cog me-1 font-22 text-primary"></i></div>
					<h5 class="mb-0 text-primary">Global School LMS Configuration</h5>
				</div>
				<hr>

				<?= form_open('settings', ['class' => 'row g-3']); ?>
					<div class="col-md-6">
						<label for="system_name" class="form-label">System / Portal Name <span class="text-danger">*</span></label>
						<input type="text" name="system_name" class="form-control" id="system_name" value="<?= isset($settings['system_name']) ? htmlspecialchars($settings['system_name']) : 'My School LMS'; ?>" required>
					</div>

					<div class="col-md-6">
						<label for="system_title" class="form-label">System Page Title</label>
						<input type="text" name="system_title" class="form-control" id="system_title" value="<?= isset($settings['system_title']) ? htmlspecialchars($settings['system_title']) : 'My School - Advanced School Management System'; ?>">
					</div>

					<div class="col-md-6">
						<label for="system_email" class="form-label">System Notification Email</label>
						<input type="email" name="system_email" class="form-control" id="system_email" value="<?= isset($settings['system_email']) ? htmlspecialchars($settings['system_email']) : 'admin@myschool.com'; ?>">
					</div>

					<div class="col-md-6">
						<label for="phone" class="form-label">Contact Phone</label>
						<input type="text" name="phone" class="form-control" id="phone" value="<?= isset($settings['phone']) ? htmlspecialchars($settings['phone']) : '+1 (555) 123-4567'; ?>">
					</div>

					<div class="col-12">
						<label for="address" class="form-label">Headquarters / Main Campus Address</label>
						<textarea name="address" class="form-control" id="address" rows="2"><?= isset($settings['address']) ? htmlspecialchars($settings['address']) : '123 Education Boulevard, Knowledge City'; ?></textarea>
					</div>

					<div class="col-md-4">
						<label for="currency_symbol" class="form-label">Currency Symbol</label>
						<input type="text" name="currency_symbol" class="form-control" id="currency_symbol" value="<?= isset($settings['currency_symbol']) ? htmlspecialchars($settings['currency_symbol']) : '$'; ?>">
					</div>

					<div class="col-md-4">
						<label for="currency_code" class="form-label">Currency Code</label>
						<input type="text" name="currency_code" class="form-control" id="currency_code" value="<?= isset($settings['currency_code']) ? htmlspecialchars($settings['currency_code']) : 'USD'; ?>">
					</div>

					<div class="col-md-4">
						<label for="timezone" class="form-label">Default Timezone</label>
						<select name="timezone" id="timezone" class="form-select">
							<option value="UTC" <?= (isset($settings['timezone']) && $settings['timezone'] === 'UTC') ? 'selected' : ''; ?>>UTC</option>
							<option value="Asia/Kolkata" <?= (isset($settings['timezone']) && $settings['timezone'] === 'Asia/Kolkata') ? 'selected' : ''; ?>>Asia/Kolkata (+05:30)</option>
							<option value="America/New_York" <?= (isset($settings['timezone']) && $settings['timezone'] === 'America/New_York') ? 'selected' : ''; ?>>America/New York (EST)</option>
							<option value="Europe/London" <?= (isset($settings['timezone']) && $settings['timezone'] === 'Europe/London') ? 'selected' : ''; ?>>Europe/London (GMT)</option>
						</select>
					</div>

					<div class="col-12 mt-4">
						<button type="submit" class="btn btn-primary px-5"><i class="bx bx-save"></i> Save Settings</button>
					</div>
				<?= form_close(); ?>
			</div>
		</div>
	</div>
</div>
