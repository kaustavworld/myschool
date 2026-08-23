<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Schools & Branches</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">All Branches</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('schools/create'); ?>" class="btn btn-primary"><i class="bx bx-plus"></i> Add New Branch</a>
	</div>
</div>
<!--end breadcrumb-->

<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success border-0 bg-success alert-dismissible fade show">
		<div class="text-white"><?= $this->session->flashdata('success'); ?></div>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
	</div>
<?php endif; ?>

<div class="card radius-10">
	<div class="card-body">
		<div class="d-flex align-items-center mb-3">
			<div>
				<h5 class="mb-0">School Branches / Campuses</h5>
			</div>
		</div>
		<div class="table-responsive">
			<table class="table table-striped table-bordered align-middle">
				<thead class="table-light">
					<tr>
						<th>#</th>
						<th>School Name</th>
						<th>Code</th>
						<th>Contact Email</th>
						<th>Phone</th>
						<th>Address</th>
						<th>Status</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($schools)): ?>
						<?php $i = 1; foreach ($schools as $school): ?>
							<tr>
								<td><?= $i++; ?></td>
								<td>
									<strong><?= htmlspecialchars($school->name); ?></strong>
								</td>
								<td><span class="badge bg-light-primary text-primary fw-bold"><?= htmlspecialchars($school->code); ?></span></td>
								<td><?= htmlspecialchars($school->email ?: 'N/A'); ?></td>
								<td><?= htmlspecialchars($school->phone ?: 'N/A'); ?></td>
								<td><?= htmlspecialchars($school->address ?: 'N/A'); ?></td>
								<td>
									<?php if ($school->status === 'active'): ?>
										<span class="badge bg-light-success text-success"><i class="bx bx-check"></i> Active</span>
									<?php else: ?>
										<span class="badge bg-light-danger text-danger"><i class="bx bx-x"></i> Inactive</span>
									<?php endif; ?>
								</td>
								<td>
									<div class="d-flex order-actions gap-2">
										<a href="<?= site_url('schools/edit/' . $school->id); ?>" class="text-primary bg-light-primary border-0 p-2 rounded" title="Edit"><i class="bx bxs-edit"></i></a>
										<a href="<?= site_url('schools/delete/' . $school->id); ?>" class="text-danger bg-light-danger border-0 p-2 rounded" onclick="return confirm('Are you sure you want to delete this school branch?');" title="Delete"><i class="bx bxs-trash"></i></a>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="8" class="text-center py-4">No school branches found. Click "Add New Branch" to create one.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
