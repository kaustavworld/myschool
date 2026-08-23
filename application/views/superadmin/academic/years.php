<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Academic Setup</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Academic Years & Sessions</li>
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
	<!-- Add Academic Year Form -->
	<div class="col-12 col-lg-4">
		<div class="card radius-10 border-top border-0 border-4 border-primary">
			<div class="card-body p-4">
				<h5 class="card-title text-primary mb-3"><i class="bx bx-calendar-plus"></i> Add Academic Session</h5>
				<hr>
				<?= form_open('academic/years'); ?>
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
						<label class="form-label">Session Name <span class="text-danger">*</span></label>
						<input type="text" name="year_name" class="form-control" placeholder="e.g. 2026-2027" required>
					</div>

					<div class="mb-3">
						<label class="form-label">Start Date</label>
						<input type="date" name="start_date" class="form-control" value="2026-04-01">
					</div>

					<div class="mb-3">
						<label class="form-label">End Date</label>
						<input type="date" name="end_date" class="form-control" value="2027-03-31">
					</div>

					<div class="mb-3 form-check form-switch">
						<input class="form-check-input" type="checkbox" name="is_current" id="is_current" value="1">
						<label class="form-check-label" for="is_current">Set as Current Active Session</label>
					</div>

					<button type="submit" class="btn btn-primary w-100"><i class="bx bx-plus"></i> Create Academic Session</button>
				<?= form_close(); ?>
			</div>
		</div>
	</div>

	<!-- Academic Years List -->
	<div class="col-12 col-lg-8">
		<div class="card radius-10">
			<div class="card-body">
				<h5 class="card-title mb-3">Academic Sessions List</h5>
				<hr>
				<div class="table-responsive">
					<table class="table table-striped table-bordered align-middle">
						<thead class="table-light">
							<tr>
								<th>Session Name</th>
								<th>Branch</th>
								<th>Date Range</th>
								<th>Status</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php if (!empty($years)): ?>
								<?php foreach ($years as $yr): ?>
									<tr>
										<td><strong><?= htmlspecialchars($yr->year_name); ?></strong></td>
										<td><?= htmlspecialchars($yr->school_name ?: 'Global (All Branches)'); ?></td>
										<td>
											<?= $yr->start_date ? date('M d, Y', strtotime($yr->start_date)) : 'N/A'; ?>
											-
											<?= $yr->end_date ? date('M d, Y', strtotime($yr->end_date)) : 'N/A'; ?>
										</td>
										<td>
											<?php if ($yr->is_current == 1): ?>
												<span class="badge bg-success"><i class="bx bx-check-circle"></i> Current Active</span>
											<?php else: ?>
												<a href="<?= site_url('academic/set_current_year/' . $yr->id); ?>" class="btn btn-xs btn-outline-secondary btn-sm">Set as Current</a>
											<?php endif; ?>
										</td>
										<td>
											<a href="<?= site_url('academic/delete_year/' . $yr->id); ?>" class="text-danger bg-light-danger border-0 p-2 rounded" onclick="return confirm('Delete this academic session?');"><i class="bx bxs-trash"></i></a>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php else: ?>
								<tr><td colspan="5" class="text-center py-3">No academic sessions found.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
