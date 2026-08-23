<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Student Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Study Materials & Notes</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('student/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">
	<?php if (!empty($materials)): ?>
		<?php foreach ($materials as $m): ?>
			<div class="col">
				<div class="card radius-10 border-top border-0 border-4 <?= ($m->material_type == 'video') ? 'border-danger' : (($m->material_type == 'pdf') ? 'border-primary' : 'border-info'); ?> h-100 mb-0 shadow-sm">
					<div class="card-body">
						<div class="d-flex align-items-center mb-2">
							<div class="widgets-icons-2 rounded-circle <?= ($m->material_type == 'video') ? 'bg-light-danger text-danger' : (($m->material_type == 'pdf') ? 'bg-light-primary text-primary' : 'bg-light-info text-info'); ?> me-3">
								<i class='bx <?= ($m->material_type == 'video') ? 'bxs-video' : (($m->material_type == 'pdf') ? 'bxs-file-pdf' : 'bxs-file-doc'); ?>'></i>
							</div>
							<div>
								<span class="badge <?= ($m->material_type == 'video') ? 'bg-danger' : 'bg-primary'; ?> text-uppercase font-11"><?= $m->material_type; ?></span>
								<span class="badge bg-light-primary text-primary font-11 ms-1"><?= htmlspecialchars($m->subject_name); ?></span>
							</div>
						</div>
						<h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($m->title); ?></h6>
						<p class="text-muted font-13 mb-3"><?= htmlspecialchars($m->description ?: 'Comprehensive lecture notes & study guidelines.'); ?></p>
						
						<div class="d-flex justify-content-between align-items-center pt-2 border-top">
							<small class="text-muted"><i class="bx bx-calendar font-12"></i> <?= date('d M Y', strtotime($m->created_at)); ?></small>
							<?php if ($m->material_type == 'video' && $m->video_url): ?>
								<a href="<?= htmlspecialchars($m->video_url); ?>" target="_blank" class="btn btn-sm btn-outline-danger">
									<i class="bx bx-play-circle me-1"></i> Watch Video
								</a>
							<?php else: ?>
								<a href="<?= base_url($m->file_path ?: 'uploads/materials/sample.pdf'); ?>" target="_blank" class="btn btn-sm btn-primary">
									<i class="bx bx-download me-1"></i> View / Download
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	<?php else: ?>
		<div class="col-12">
			<div class="card radius-10 p-4 text-center text-muted">
				<i class="bx bx-folder-open fs-1 d-block mb-2"></i>
				No study materials uploaded for your class yet.
			</div>
		</div>
	<?php endif; ?>
</div>
