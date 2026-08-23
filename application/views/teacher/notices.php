<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Teacher Workspace</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('teacher/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Notice Board</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('teacher/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<div class="row row-cols-1 g-3">
	<?php if (!empty($notices)): ?>
		<?php foreach ($notices as $n): ?>
			<div class="col">
				<div class="card radius-10 border-start border-0 border-4 <?= $n->is_pinned ? 'border-danger' : 'border-primary'; ?> mb-0 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-1">
							<?php if ($n->is_pinned): ?>
								<span class="badge bg-danger me-2"><i class="bx bx-pin me-1"></i> Pinned Announcement</span>
							<?php endif; ?>
							<span class="badge bg-light-primary text-primary"><?= ($n->target_audience == 'teachers') ? '👨‍🏫 Faculty Only' : '🌐 School Wide'; ?></span>
						</div>
						<h5 class="mb-1 fw-bold text-dark"><?= htmlspecialchars($n->title); ?></h5>
						<p class="text-muted font-13 mb-2">
							<i class="bx bx-calendar me-1"></i> Published: <strong><?= date('d M Y', strtotime($n->publish_date)); ?></strong> &bull; By: <strong><?= htmlspecialchars($n->creator_name ?: 'Administration'); ?></strong>
						</p>
						<div class="text-secondary font-14">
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
				No notices found on the teacher bulletin board.
			</div>
		</div>
	<?php endif; ?>
</div>
