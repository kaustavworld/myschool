<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">LMS & Curriculum</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Study Materials & Notes</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadMaterialModal">
			<i class="bx bx-cloud-upload me-1"></i> Upload Study Material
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

<!-- Search & Filter Bar -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('lms/materials'); ?>" class="row g-3 align-items-center">
			<div class="col-md-3">
				<label class="form-label small text-muted mb-1">Class</label>
				<select name="class_id" class="form-select form-select-sm">
					<option value="">All Classes</option>
					<?php foreach ($classes as $c): ?>
						<option value="<?= $c->id; ?>" <?= (isset($filters['class_id']) && $filters['class_id'] == $c->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($c->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-3">
				<label class="form-label small text-muted mb-1">Subject</label>
				<select name="subject_id" class="form-select form-select-sm">
					<option value="">All Subjects</option>
					<?php foreach ($subjects as $sub): ?>
						<option value="<?= $sub->id; ?>" <?= (isset($filters['subject_id']) && $filters['subject_id'] == $sub->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($sub->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-2">
				<label class="form-label small text-muted mb-1">Type</label>
				<select name="material_type" class="form-select form-select-sm">
					<option value="">All Types</option>
					<option value="pdf" <?= (isset($filters['material_type']) && $filters['material_type'] == 'pdf') ? 'selected' : ''; ?>>PDF Notes</option>
					<option value="video" <?= (isset($filters['material_type']) && $filters['material_type'] == 'video') ? 'selected' : ''; ?>>Video Lecture</option>
					<option value="document" <?= (isset($filters['material_type']) && $filters['material_type'] == 'document') ? 'selected' : ''; ?>>Document</option>
				</select>
			</div>
			<div class="col-md-4 d-flex align-items-end pt-3">
				<button type="submit" class="btn btn-sm btn-primary w-100 me-2"><i class="bx bx-filter-alt"></i> Filter</button>
				<a href="<?= site_url('lms/materials'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-reset"></i></a>
			</div>
		</form>
	</div>
</div>

<!-- Study Materials Cards -->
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
								<span class="badge bg-light-secondary text-secondary font-11 ms-1"><?= htmlspecialchars($m->class_name); ?></span>
							</div>
							<div class="ms-auto">
								<a href="<?= site_url('lms/delete_material/' . $m->id); ?>" class="text-danger font-16" onclick="return confirm('Delete this study material?');" title="Delete">
									<i class="bx bx-trash"></i>
								</a>
							</div>
						</div>
						<h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($m->title); ?></h6>
						<p class="text-primary font-13 fw-semibold mb-1"><?= htmlspecialchars($m->subject_name); ?> <?= $m->chapter_title ? '&bull; ' . htmlspecialchars($m->chapter_title) : ''; ?></p>
						<p class="text-muted font-13 mb-3"><?= htmlspecialchars($m->description ?: 'Comprehensive course material & revision notes.'); ?></p>
						
						<div class="d-flex justify-content-between align-items-center pt-2 border-top">
							<small class="text-muted"><i class="bx bx-calendar font-12"></i> <?= date('d M Y', strtotime($m->created_at)); ?></small>
							<?php if ($m->material_type == 'video' && $m->video_url): ?>
								<a href="<?= htmlspecialchars($m->video_url); ?>" target="_blank" class="btn btn-sm btn-outline-danger">
									<i class="bx bx-play-circle me-1"></i> Watch Video
								</a>
							<?php else: ?>
								<a href="<?= base_url($m->file_path ?: 'uploads/materials/sample.pdf'); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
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
				No study materials uploaded for the selected filter.
			</div>
		</div>
	<?php endif; ?>
</div>

<!-- Upload Material Modal -->
<div class="modal fade" id="uploadMaterialModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-cloud-upload text-primary me-1"></i> Upload Study Material</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open_multipart('lms/upload_material'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Material Title <span class="text-danger">*</span></label>
						<input type="text" name="title" class="form-control" placeholder="e.g. Chapter 1 Notes & Formulas" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
							<select name="class_id" class="form-select" required>
								<option value="">-- Class --</option>
								<?php foreach ($classes as $c): ?>
									<option value="<?= $c->id; ?>"><?= htmlspecialchars($c->name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
							<select name="subject_id" class="form-select" required>
								<option value="">-- Subject --</option>
								<?php foreach ($subjects as $sub): ?>
									<option value="<?= $sub->id; ?>"><?= htmlspecialchars($sub->name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Material Type <span class="text-danger">*</span></label>
						<select name="material_type" id="matTypeSelect" class="form-select" required>
							<option value="pdf">PDF Document / Notes</option>
							<option value="video">Video Lecture (YouTube / Vimeo / MP4)</option>
							<option value="document">Word Doc / Presentation</option>
							<option value="image">Diagram / Image</option>
						</select>
					</div>
					<div class="mb-3" id="fileUploadDiv">
						<label class="form-label fw-semibold">Upload File (PDF / DOC / PPT / Image)</label>
						<input type="file" name="material_file" class="form-control">
					</div>
					<div class="mb-3 d-none" id="videoUrlDiv">
						<label class="form-label fw-semibold">Video URL (YouTube / Video Link)</label>
						<input type="url" name="video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Description / Instructions</label>
						<textarea name="description" rows="3" class="form-control" placeholder="Key topics covered, reading guidance..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Upload & Publish</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
	var matTypeSelect = document.getElementById('matTypeSelect');
	var fileUploadDiv = document.getElementById('fileUploadDiv');
	var videoUrlDiv = document.getElementById('videoUrlDiv');

	if (matTypeSelect) {
		matTypeSelect.addEventListener('change', function() {
			if (this.value === 'video') {
				videoUrlDiv.classList.remove('d-none');
				fileUploadDiv.classList.add('d-none');
			} else {
				videoUrlDiv.classList.add('d-none');
				fileUploadDiv.classList.remove('d-none');
			}
		});
	}
});
</script>
