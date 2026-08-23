<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Library Management</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">Books Catalog & Inventory</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal">
				<i class="bx bx-plus me-1"></i> Add New Book
			</button>
			<a href="<?= site_url('library/issues'); ?>" class="btn btn-outline-primary"><i class="bx bx-book-reader me-1"></i> Issue / Return Registry</a>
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

<!-- Library Stat Cards -->
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-primary mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Book Titles</p>
						<h4 class="my-1 text-primary"><?= $stats->total_titles; ?> Titles</h4>
						<p class="mb-0 font-13 text-muted"><?= $stats->total_copies; ?> Total Inventory</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-primary text-primary ms-auto"><i class='bx bxs-book'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-success mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Available on Shelf</p>
						<h4 class="my-1 text-success"><?= $stats->total_available; ?> Copies</h4>
						<p class="mb-0 font-13 text-success">Ready for Lending</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-success text-success ms-auto"><i class='bx bx-check-shield'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-warning mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Currently Issued</p>
						<h4 class="my-1 text-warning"><?= $stats->currently_issued; ?> Books</h4>
						<p class="mb-0 font-13 text-muted">With Students / Faculty</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-warning text-warning ms-auto"><i class='bx bx-book-reader'></i></div>
				</div>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="card radius-10 border-start border-0 border-4 border-danger mb-0">
			<div class="card-body">
				<div class="d-flex align-items-center">
					<div>
						<p class="mb-0 text-secondary">Overdue Books</p>
						<h4 class="my-1 text-danger"><?= $stats->overdue_count; ?> Returns</h4>
						<p class="mb-0 font-13 text-danger">Subject to late fine</p>
					</div>
					<div class="widgets-icons-2 rounded-circle bg-light-danger text-danger ms-auto"><i class='bx bx-time'></i></div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Books Catalog Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-book-bookmark text-primary me-1"></i> Library Books Catalog (<?= count($books); ?> Titles)</h6>
			</div>
		</div>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Book Title & ISBN</th>
						<th>Author & Publisher</th>
						<th>Category</th>
						<th>Rack / Shelf</th>
						<th>Total Copies</th>
						<th>Available</th>
						<th>Status</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($books)): ?>
						<?php foreach ($books as $b): ?>
							<tr>
								<td>
									<h6 class="mb-0 font-14 fw-bold text-dark"><?= htmlspecialchars($b->title); ?></h6>
									<small class="text-muted">ISBN: <?= htmlspecialchars($b->isbn ?: 'N/A'); ?> &bull; <?= htmlspecialchars($b->edition ?: 'Standard'); ?></small>
								</td>
								<td>
									<div class="font-14 fw-semibold"><?= htmlspecialchars($b->author); ?></div>
									<small class="text-muted"><?= htmlspecialchars($b->publisher ?: 'Academic Press'); ?></small>
								</td>
								<td>
									<span class="badge bg-light-primary text-primary"><?= htmlspecialchars($b->category_name ?: 'General'); ?></span>
								</td>
								<td>
									<span class="badge bg-light-secondary text-secondary"><i class="bx bx-map-pin"></i> <?= htmlspecialchars($b->rack_no ?: 'Rack 1'); ?></span>
								</td>
								<td><strong><?= $b->quantity; ?></strong></td>
								<td>
									<strong class="<?= ($b->available_copies > 0) ? 'text-success' : 'text-danger'; ?>"><?= $b->available_copies; ?></strong>
								</td>
								<td>
									<?php if ($b->available_copies > 0): ?>
										<span class="badge bg-success">In Stock</span>
									<?php else: ?>
										<span class="badge bg-danger">All Issued</span>
									<?php endif; ?>
								</td>
								<td class="text-end">
									<a href="<?= site_url('library/delete_book/' . $b->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete book?');">
										<i class="bx bx-trash"></i>
									</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4 text-muted">No books found in catalog.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Add Book Modal -->
<div class="modal fade" id="addBookModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-plus-circle text-primary me-1"></i> Add Book to Library</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('library/store_book'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Book Title <span class="text-danger">*</span></label>
						<input type="text" name="title" class="form-control" placeholder="e.g. Concepts of Physics Vol 1" required>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
							<input type="text" name="author" class="form-control" placeholder="e.g. H.C. Verma" required>
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
							<select name="category_id" class="form-select" required>
								<?php foreach ($categories as $cat): ?>
									<option value="<?= $cat->id; ?>"><?= htmlspecialchars($cat->name); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="row g-2 mb-3">
						<div class="col-6">
							<label class="form-label fw-semibold">ISBN Number</label>
							<input type="text" name="isbn" class="form-control" placeholder="978-8177091878">
						</div>
						<div class="col-6">
							<label class="form-label fw-semibold">Publisher</label>
							<input type="text" name="publisher" class="form-control" placeholder="e.g. Bharati Bhawan">
						</div>
					</div>
					<div class="row g-3 mb-3">
						<div class="col-4">
							<label class="form-label fw-semibold">Rack / Shelf</label>
							<input type="text" name="rack_no" class="form-control" placeholder="Rack A-12">
						</div>
						<div class="col-4">
							<label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
							<input type="number" name="quantity" class="form-control" value="5" required>
						</div>
						<div class="col-4">
							<label class="form-label fw-semibold">Unit Price (₹)</label>
							<input type="number" step="10" name="price" class="form-control" placeholder="450.00">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Add to Inventory</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>
