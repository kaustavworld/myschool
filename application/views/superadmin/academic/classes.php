<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Academic Setup</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Classes & Sections</li>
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
	<!-- Add Class & Section Forms -->
	<div class="col-12 col-lg-4">
		<!-- Add Class -->
		<div class="card radius-10 border-top border-0 border-4 border-primary mb-3">
			<div class="card-body p-4">
				<h5 class="card-title text-primary mb-3"><i class="bx bx-plus-circle"></i> Create New Class</h5>
				<hr>
				<?= form_open('academic/classes'); ?>
					<div class="mb-3">
						<label class="form-label">School Branch</label>
						<select name="school_id" class="form-select">
							<option value="">All Branches / Global</option>
							<?php foreach ($schools as $sch): ?>
								<option value="<?= $sch->id; ?>"><?= htmlspecialchars($sch->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="mb-3">
						<label class="form-label">Class Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control" placeholder="e.g. Grade 11" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Numeric Code / Level</label>
						<input type="number" name="numeric_value" class="form-control" placeholder="e.g. 11">
					</div>

					<button type="submit" class="btn btn-primary w-100"><i class="bx bx-plus"></i> Save Class</button>
				<?= form_close(); ?>
			</div>
		</div>

		<!-- Add Section -->
		<div class="card radius-10 border-top border-0 border-4 border-warning">
			<div class="card-body p-4">
				<h5 class="card-title text-warning mb-3"><i class="bx bx-layer-plus"></i> Add Section to Class</h5>
				<hr>
				<?= form_open('academic/add_section'); ?>
					<div class="mb-3">
						<label class="form-label">Select Class <span class="text-danger">*</span></label>
						<select name="class_id" class="form-select" required>
							<option value="">-- Choose Class --</option>
							<?php foreach ($classes as $cls): ?>
								<option value="<?= $cls->id; ?>"><?= htmlspecialchars($cls->name); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="mb-3">
						<label class="form-label">Section Name <span class="text-danger">*</span></label>
						<input type="text" name="name" class="form-control" placeholder="e.g. Section C" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Student Capacity</label>
						<input type="number" name="capacity" class="form-control" value="40">
					</div>

					<button type="submit" class="btn btn-warning w-100"><i class="bx bx-plus"></i> Add Section</button>
				<?= form_close(); ?>
			</div>
		</div>
	</div>

	<!-- Classes & Sections Table -->
	<div class="col-12 col-lg-8">
		<div class="card radius-10">
			<div class="card-body">
				<h5 class="card-title mb-3">All Classes & Assigned Sections</h5>
				<hr>
				<div class="table-responsive">
					<table class="table table-striped table-bordered align-middle">
						<thead class="table-light">
							<tr>
								<th>#</th>
								<th>Class Name</th>
								<th>Numeric Level</th>
								<th>Sections</th>
								<th>Branch</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($classes)): ?>
								<?php $i = 1; foreach ($classes as $cls): ?>
									<tr>
										<td><?= $i++; ?></td>
										<td><strong><?= htmlspecialchars($cls->name); ?></strong></td>
										<td><span class="badge bg-light-primary text-primary"><?= $cls->numeric_value ?: 'N/A'; ?></span></td>
										<td>
											<?php 
											$classSections = array_filter($sections, function($s) use ($cls) {
												return $s->class_id == $cls->id;
											});
											?>
											<?php if (!empty($classSections)): ?>
												<div class="d-flex flex-wrap gap-1">
													<?php foreach ($classSections as $sec): ?>
														<span class="badge bg-light-success text-success border border-success d-inline-flex align-items-center gap-1">
															<?= htmlspecialchars($sec->name); ?> (Cap: <?= $sec->capacity; ?>)
															<a href="<?= site_url('academic/delete_section/' . $sec->id); ?>" onclick="return confirm('Delete this section?');" class="text-danger ms-1" title="Delete section">&times;</a>
														</span>
													<?php endforeach; ?>
												</div>
											<?php else: ?>
												<span class="text-muted font-13">No sections assigned</span>
											<?php endif; ?>
										</td>
										<td><?= htmlspecialchars($cls->school_name ?: 'Global'); ?></td>
										<td>
											<a href="<?= site_url('academic/delete_class/' . $cls->id); ?>" class="text-danger bg-light-danger border-0 p-2 rounded" onclick="return confirm('Delete this class and all associated sections?');"><i class="bx bxs-trash"></i></a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="6" class="text-center py-4">No classes created yet.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
