<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Communication</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Notification Center</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<?php if (in_array($this->session->userdata('role_slug'), ['super_admin', 'school_admin'])): ?>
				<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#broadcastModal">
					<i class="bx bx-broadcast me-1"></i> Broadcast Notification
				</button>
			<?php endif; ?>
			<a href="<?= site_url('notifications/mark_all_read'); ?>" class="btn btn-outline-secondary"><i class="bx bx-check-double me-1"></i> Mark All as Read</a>
		</div>
	</div>
</div>
<!--end breadcrumb-->

<!-- Flash Messages -->
<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('success'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('error'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<!-- Notifications List -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
		<h6 class="mb-0 fw-bold"><i class="bx bx-bell text-primary me-1"></i> System Notifications & Alerts (<?= count($notifications); ?> Messages)</h6>
		<?php if ($unread_count > 0): ?>
			<span class="badge bg-danger"><?= $unread_count; ?> Unread</span>
		<?php endif; ?>
	</div>
	<div class="card-body p-0">
		<div class="list-group list-group-flush">
			<?php if (!empty($notifications)): ?>
				<?php foreach ($notifications as $notif): ?>
					<div class="list-group-item p-3 <?= ($notif->is_read == 0) ? 'bg-light' : ''; ?>">
						<div class="d-flex align-items-start gap-3">
							<div class="widgets-icons-2 rounded-circle 
								<?= ($notif->type === 'success') ? 'bg-light-success text-success' : (($notif->type === 'warning') ? 'bg-light-warning text-warning' : (($notif->type === 'danger') ? 'bg-light-danger text-danger' : 'bg-light-primary text-primary')); ?> flex-shrink-0">
								<i class='bx <?= ($notif->type === 'success') ? 'bx-check-circle' : (($notif->type === 'warning') ? 'bx-time' : (($notif->type === 'danger') ? 'bx-error-circle' : 'bx-bell')); ?>'></i>
							</div>
							<div class="flex-grow-1">
								<div class="d-flex justify-content-between align-items-center mb-1">
									<h6 class="mb-0 fw-bold text-dark font-14">
										<?= htmlspecialchars($notif->title); ?>
										<?php if ($notif->is_read == 0): ?>
											<span class="badge bg-danger font-10 ms-1">NEW</span>
										<?php endif; ?>
									</h6>
									<small class="text-muted"><i class="bx bx-time-five font-12"></i> <?= date('d M, h:i A', strtotime($notif->created_at)); ?></small>
								</div>
								<p class="mb-2 text-muted font-13"><?= htmlspecialchars($notif->message); ?></p>
								<div class="d-flex align-items-center gap-2 font-12">
									<span class="badge bg-light-secondary text-secondary text-capitalize">Audience: <?= $notif->target_role; ?></span>
									<?php if ($notif->is_read == 0): ?>
										<a href="<?= site_url('notifications/mark_read/' . $notif->id); ?>" class="text-primary fw-semibold"><i class="bx bx-check"></i> Mark Read</a>
									<?php endif; ?>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php else: ?>
				<div class="p-4 text-center text-muted">You have no notifications.</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<!-- Broadcast Notification Modal (Admin) -->
<div class="modal fade" id="broadcastModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-broadcast text-primary me-1"></i> Broadcast Notification</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('notifications/send'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Target Audience <span class="text-danger">*</span></label>
						<select name="target_role" class="form-select" required>
							<option value="all">Everyone (School Wide)</option>
							<option value="teacher">Teachers Only</option>
							<option value="student">Students Only</option>
							<option value="parent">Parents Only</option>
							<option value="accountant">Accounts / Finance Only</option>
						</select>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-8">
							<label class="form-label fw-semibold">Notification Title <span class="text-danger">*</span></label>
							<input type="text" name="title" class="form-control" placeholder="e.g. Science Exhibition Registration Open" required>
						</div>
						<div class="col-4">
							<label class="form-label fw-semibold">Alert Type</label>
							<select name="type" class="form-select">
								<option value="info">Info (Blue)</option>
								<option value="success">Success (Green)</option>
								<option value="warning">Warning (Yellow)</option>
								<option value="danger">Urgent (Red)</option>
							</select>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Message Content <span class="text-danger">*</span></label>
						<textarea name="message" rows="3" class="form-control" placeholder="Type notification broadcast message..." required></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-send"></i> Send Broadcast</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
