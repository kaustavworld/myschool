<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Communication</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Notice Board & Announcements</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#postNoticeModal">
			<i class="bx bx-plus me-1"></i> Post Announcement
		</button>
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

<!-- Filter & Search Bar -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('notices'); ?>" class="row g-3 align-items-center">
			<div class="col-md-3">
				<label class="form-label small text-muted mb-1">Audience Filter</label>
				<select name="target_audience" class="form-select form-select-sm">
					<option value="">All Audiences</option>
					<option value="everyone" <?= (isset($filters['target_audience']) && $filters['target_audience'] == 'everyone') ? 'selected' : ''; ?>>Everyone (School Wide)</option>
					<option value="teachers" <?= (isset($filters['target_audience']) && $filters['target_audience'] == 'teachers') ? 'selected' : ''; ?>>Teachers Only</option>
					<option value="students" <?= (isset($filters['target_audience']) && $filters['target_audience'] == 'students') ? 'selected' : ''; ?>>Students Only</option>
					<option value="parents" <?= (isset($filters['target_audience']) && $filters['target_audience'] == 'parents') ? 'selected' : ''; ?>>Parents Only</option>
				</select>
			</div>
			<div class="col-md-6">
				<label class="form-label small text-muted mb-1">Search Notice / Keywords</label>
				<input type="text" name="search" class="form-control form-select-sm" placeholder="Title, keywords..." value="<?= htmlspecialchars(isset($filters['search']) ? $filters['search'] : ''); ?>">
			</div>
			<div class="col-md-3 d-flex align-items-end pt-3">
				<button type="submit" class="btn btn-sm btn-primary w-100 me-2"><i class="bx bx-filter-alt"></i> Filter</button>
				<a href="<?= site_url('notices'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-reset"></i></a>
			</div>
		</form>
	</div>
</div>

<!-- Notice Board Cards List -->
<div class="row row-cols-1 g-3">
	<?php if (!empty($notices)): ?>
		<?php foreach ($notices as $n): ?>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-4 <?= $n->is_pinned ? 'border-danger' : 'border-primary'; ?> mb-0 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-start justify-content-between">
							<div>
								<?php if ($n->is_pinned): ?>
									<span class="badge bg-danger mb-1"><i class="bx bx-pin me-1"></i> Pinned Announcement</span>
								<?php endif; ?>
								<?php if ($n->target_audience == 'everyone'): ?>
									<span class="badge bg-light-primary text-primary mb-1">🌐 Everyone</span>
								<?php elseif ($n->target_audience == 'teachers'): ?>
									<span class="badge bg-light-info text-info mb-1">👨‍🏫 Teachers Only</span>
								<?php elseif ($n->target_audience == 'students'): ?>
									<span class="badge bg-light-success text-success mb-1">🎓 Students Only</span>
								<?php elseif ($n->target_audience == 'parents'): ?>
									<span class="badge bg-light-warning text-warning mb-1">👨‍👩‍👧 Parents Only</span>
								<?php endif; ?>

								<h5 class="mb-1 fw-bold text-dark"><?= htmlspecialchars($n->title); ?></h5>
								<p class="text-muted font-13 mb-2">
									<i class="bx bx-calendar me-1"></i> Published on <strong><?= date('d M Y', strtotime($n->publish_date)); ?></strong> &bull; By <strong><?= htmlspecialchars($n->creator_name ?: 'Administration'); ?></strong>
								</p>
							</div>
							<div>
								<a href="<?= site_url('notices/delete/' . $n->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to remove this announcement?');" title="Delete Notice">
									<i class="bx bx-trash"></i>
								</a>
							</div>
						</div>
						<div class="text-secondary font-14 mt-2">
							<?= nl2br(htmlspecialchars($n->content)); ?>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else: ?>
		<div class="col">
			<div class="card radius-10 p-4 text-center text-muted">
				<i class="bx bx-bell-off fs-1 d-block mb-2"></i>
				No notices found on the bulletin board.
			</div>
		</div>
	<?php endif; ?>
</div>

<!-- Post Notice Modal -->
<div class="modal fade" id="postNoticeModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-broadcast text-primary me-1"></i> Post New Notice</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('notices/store'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Notice Title <span class="text-danger">*</span></label>
						<input type="text" name="title" class="form-control" placeholder="e.g. Mid-Term Examination Routine" required>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Target Audience <span class="text-danger">*</span></label>
						<select name="target_audience" class="form-select" required>
							<option value="everyone">Everyone (School Wide)</option>
							<option value="teachers">Teachers Only</option>
							<option value="students">Students Only</option>
							<option value="parents">Parents Only</option>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Notice Content <span class="text-danger">*</span></label>
						<textarea name="content" rows="4" class="form-control" placeholder="Detailed notice announcement description..." required></textarea>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Publish Date</label>
							<input type="date" name="publish_date" class="form-control" value="<?= date('Y-m-d'); ?>">
						</div>
						<div class="col-6 d-flex align-items-center pt-4">
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" name="is_pinned" value="1" id="pinSwitch">
								<label class="form-check-label fw-semibold" for="pinSwitch">Pin to Top</label>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-send"></i> Publish Announcement</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
