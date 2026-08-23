<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Academic Setup</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Subjects & Curriculum</li>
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
	<!-- Add Subject Form -->
	<div class="col-12 col-lg-4">
		<div class="card radius-10 border-top border-0 border-4 border-primary">
			<div class="card-body p-4">
				<h5 class="card-title text-primary mb-3"><i class="bx bx-book-add"></i> Add New Subject</h5>
				<hr>
				<?= form_open('academic/subjects'); ?>
					<div class="mb-3">
						<label class="form-label">School / Branch</label>
						<select name="school_id" class="form-select">
							<option value="">All Branches / Global</option>
							<?php foreach ($schools as $sch): ?>
								<option value="<?= $sch->id; ?>"><?= htmlspecialchars($sch->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="mb-3">
						<label class="form-label">Associated Class</label>
						<select name="class_id" class="form-select">
							<option value="">General (All Classes)</option>
							<?php foreach ($classes as $cls): ?>
								<option value="<?= $cls->id; ?>"><?= htmlspecialchars($cls->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="mb-3">
						<label class="form-label">Subject Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control" placeholder="e.g. Advanced Biology" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Subject Code <span class="text-danger">*</span></label>
						<input type="text" name="code" class="form-control" placeholder="e.g. BIO-101" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Subject Type</label>
						<select name="type" class="form-select">
							<option value="theory">Theory Only</option>
							<option value="practical">Practical / Lab Only</option>
							<option value="both">Both (Theory + Practical)</option>
						</select>
					</div>

					<button type="submit" class="btn btn-primary w-100"><i class="bx bx-plus"></i> Save Subject</button>
				<?= form_close(); ?>
			</div>
		</div>
	</div>

	<!-- Subjects List -->
	<div class="col-12 col-lg-8">
		<div class="card radius-10">
			<div class="card-body">
				<h5 class="card-title mb-3">Curriculum Subjects List</h5>
				<hr>
				<div class="table-responsive">
					<table class="table table-striped table-bordered align-middle">
						<thead class="table-light">
							<tr>
								<th>#</th>
								<th>Subject Name</th>
								<th>Code</th>
								<th>Class</th>
								<th>Type</th>
								<th>Branch</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($subjects)): ?>
								<?php $i = 1; foreach ($subjects as $sb): ?>
									<tr>
										<td><?= $i++; ?></td>
										<td><strong><?= htmlspecialchars($sb->name); ?></strong></td>
										<td><span class="badge bg-light-primary text-primary fw-bold"><?= htmlspecialchars($sb->code); ?></span></td>
										<td><?= htmlspecialchars($sb->class_name ?: 'All Classes'); ?></td>
										<td>
											<span class="badge bg-light-info text-info text-capitalize"><?= $sb->type; ?></span>
										</td>
										<td><?= htmlspecialchars($sb->school_name ?: 'Global'); ?></td>
										<td>
											<a href="<?= site_url('academic/delete_subject/' . $sb->id); ?>" class="text-danger bg-light-danger border-0 p-2 rounded" onclick="return confirm('Delete this subject?');"><i class="bx bxs-trash"></i></a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="7" class="text-center py-4">No subjects registered yet.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
