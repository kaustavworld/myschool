<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Student Portal</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('student/dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item active" aria-current="page">My Borrowed Books</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('student/dashboard'); ?>" class="btn btn-sm btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Dashboard</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Issued Books Table -->
<div class="card radius-10 mb-4">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-book-reader text-primary me-1"></i> My Active Book Loans & History</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Book Title</th>
						<th>Author</th>
						<th>Issue Date</th>
						<th>Return Due Date</th>
						<th>Status</th>
						<th>Late Fine</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($issues)): ?>
						<?php foreach ($issues as $iss): ?>
							<?php $is_overdue = ($iss->status === 'issued' && strtotime($iss->due_date) < time()); ?>
							<tr>
								<td><strong class="font-14 text-dark"><?= htmlspecialchars($iss->book_title); ?></strong></td>
								<td><span class="text-muted"><?= htmlspecialchars($iss->author); ?></span></td>
								<td><span><?= date('d M Y', strtotime($iss->issue_date)); ?></span></td>
								<td><strong class="<?= $is_overdue ? 'text-danger' : ''; ?>"><?= date('d M Y', strtotime($iss->due_date)); ?></strong></td>
								<td>
									<?php if ($iss->status === 'returned'): ?>
										<span class="badge bg-success">Returned</span>
									<?php elseif ($is_overdue): ?>
										<span class="badge bg-danger">Overdue</span>
									<?php else: ?>
										<span class="badge bg-primary">Active Loan</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($iss->fine_amount > 0): ?>
										<strong class="text-danger">₹<?= number_format($iss->fine_amount, 2); ?></strong>
									<?php else: ?>
										<span class="text-muted">₹0.00</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="6" class="text-center py-4 text-muted">You have no borrowed books from the library.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Library Catalog Search Explorer -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-book-bookmark text-primary me-1"></i> Available Library Catalog Explorer</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0 font-13">
				<thead class="table-light">
					<tr>
						<th>Book Title</th>
						<th>Author</th>
						<th>Category</th>
						<th>Shelf Location</th>
						<th>Availability</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($books)): ?>
						<?php foreach ($books as $b): ?>
							<tr>
								<td><strong class="text-dark"><?= htmlspecialchars($b->title); ?></strong></td>
								<td><?= htmlspecialchars($b->author); ?></td>
								<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($b->category_name ?: 'General'); ?></span></td>
								<td><span class="badge bg-light-secondary text-secondary"><?= htmlspecialchars($b->rack_no ?: 'Rack 1'); ?></span></td>
								<td>
									<?php if ($b->available_copies > 0): ?>
										<span class="badge bg-success"><?= $b->available_copies; ?> Copies Available</span>
									<?php else: ?>
										<span class="badge bg-danger">Currently Unavailable</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="5" class="text-center py-3 text-muted">No books in catalog.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
