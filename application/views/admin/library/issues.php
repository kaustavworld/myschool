<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Library</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('library'); ?>">Library</a></li>
				<li class="breadcrumb-item active" aria-current="page">Book Issue & Return Registry</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<div class="btn-group">
			<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#issueBookModal">
				<i class="bx bx-book-add me-1"></i> Issue Book to Member
			</button>
			<a href="<?= site_url('library'); ?>" class="btn btn-outline-secondary"><i class="bx bx-arrow-back me-1"></i> Catalog</a>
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

<!-- Issues Table -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<h6 class="mb-0 fw-bold"><i class="bx bx-list-check text-primary me-1"></i> Lending Records & Circulation History (<?= count($issues); ?> Records)</h6>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover align-middle mb-0">
				<thead class="table-light">
					<tr>
						<th>Book Details</th>
						<th>Borrowed By (Member)</th>
						<th>Issue Date</th>
						<th>Return Due Date</th>
						<th>Return Date</th>
						<th>Status</th>
						<th>Late Fine</th>
						<th class="text-end">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($issues)): ?>
						<?php foreach ($issues as $iss): ?>
							<?php 
								$is_overdue = ($iss->status === 'issued' && strtotime($iss->due_date) < time());
							?>
							<tr>
								<td>
									<h6 class="mb-0 font-14 fw-bold text-dark"><?= htmlspecialchars($iss->book_title); ?></h6>
									<small class="text-muted">By <?= htmlspecialchars($iss->author); ?></small>
								</td>
								<td>
									<?php if ($iss->user_type === 'student'): ?>
										<div class="fw-bold text-primary"><?= htmlspecialchars($iss->student_first_name . ' ' . $iss->student_last_name); ?></div>
										<small class="text-muted">Student &bull; Adm: <?= htmlspecialchars($iss->admission_no); ?></small>
									<?php else: ?>
										<div class="fw-bold text-success"><?= htmlspecialchars($iss->teacher_first_name . ' ' . $iss->teacher_last_name); ?></div>
										<small class="text-muted">Faculty Teacher &bull; ID: <?= htmlspecialchars($iss->employee_id); ?></small>
									<?php endif; ?>
								</td>
								<td><span class="font-13"><?= date('d M Y', strtotime($iss->issue_date)); ?></span></td>
								<td>
									<span class="font-13 fw-bold <?= $is_overdue ? 'text-danger' : ''; ?>">
										<?= date('d M Y', strtotime($iss->due_date)); ?>
									</span>
								</td>
								<td>
									<?php if ($iss->return_date): ?>
										<span class="text-success font-13"><?= date('d M Y', strtotime($iss->return_date)); ?></span>
									<?php else: ?>
										<span class="text-muted">-</span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ($iss->status === 'returned'): ?>
										<span class="badge bg-success"><i class="bx bx-check"></i> Returned</span>
									<?php elseif ($is_overdue): ?>
										<span class="badge bg-danger"><i class="bx bx-time"></i> Overdue</span>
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
								<td class="text-end">
									<?php if ($iss->status !== 'returned'): ?>
										<button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#returnModal<?= $iss->id; ?>">
											<i class="bx bx-check-circle me-1"></i> Accept Return
										</button>
									<?php else: ?>
										<span class="badge bg-light-success text-success">Completed</span>
									<?php endif; ?>

									<!-- Return Book Modal -->
									<div class="modal fade text-start" id="returnModal<?= $iss->id; ?>" tabindex="-1">
										<div class="modal-dialog">
											<div class="modal-content">
												<div class="modal-header">
													<h6 class="modal-title fw-bold">Accept Book Return: <?= htmlspecialchars($iss->book_title); ?></h6>
													<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
												</div>
												<?= form_open('library/return_book'); ?>
													<input type="hidden" name="issue_id" value="<?= $iss->id; ?>">
													<div class="modal-body">
														<p class="font-13 text-muted mb-3">Due Date: <strong><?= date('d M Y', strtotime($iss->due_date)); ?></strong></p>
														<div class="mb-3">
															<label class="form-label fw-semibold">Overdue Fine (₹)</label>
															<input type="number" step="5" min="0" name="fine_amount" class="form-control" value="<?= $is_overdue ? '50.00' : '0.00'; ?>">
														</div>
														<div class="mb-3">
															<label class="form-label fw-semibold">Return Condition / Remarks</label>
															<textarea name="remarks" rows="2" class="form-control" placeholder="Book received in good condition..."></textarea>
														</div>
													</div>
													<div class="modal-footer">
														<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
														<button type="submit" class="btn btn-success btn-sm"><i class="bx bx-check"></i> Process Return</button>
													</div>
												<?= form_close(); ?>
											</div>
										</div>
									</div>

								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr><td colspan="8" class="text-center py-4 text-muted">No circulation records found.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<!-- Issue Book Modal -->
<div class="modal fade" id="issueBookModal" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title fw-bold"><i class="bx bx-book-add text-primary me-1"></i> Issue Library Book</h6>
				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<?= form_open('library/issue_book'); ?>
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label fw-semibold">Select Book <span class="text-danger">*</span></label>
						<select name="book_id" class="form-select" required>
							<option value="">-- Select Available Book --</option>
							<?php foreach ($books as $b): ?>
								<?php if ($b->available_copies > 0): ?>
									<option value="<?= $b->id; ?>"><?= htmlspecialchars($b->title); ?> (Available: <?= $b->available_copies; ?>)</option>
								<?php endif; ?>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Borrower Type <span class="text-danger">*</span></label>
						<select name="user_type" id="borrowerTypeSelect" class="form-select" required>
							<option value="student">Student</option>
							<option value="teacher">Teacher / Faculty</option>
						</select>
					</div>
					<div class="mb-3" id="studentSelectDiv">
						<label class="form-label fw-semibold">Select Student <span class="text-danger">*</span></label>
						<select name="student_id" class="form-select">
							<option value="">-- Choose Student --</option>
							<?php foreach ($students as $s): ?>
								<option value="<?= $s->id; ?>"><?= htmlspecialchars($s->first_name . ' ' . $s->last_name); ?> (<?= htmlspecialchars($s->admission_no); ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3 d-none" id="teacherSelectDiv">
						<label class="form-label fw-semibold">Select Teacher <span class="text-danger">*</span></label>
						<select name="teacher_id" class="form-select">
							<option value="">-- Choose Teacher --</option>
							<?php foreach ($teachers as $t): ?>
								<option value="<?= $t->id; ?>"><?= htmlspecialchars($t->first_name . ' ' . $t->last_name); ?> (<?= htmlspecialchars($t->employee_id); ?>)</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Return Due Date <span class="text-danger">*</span></label>
						<input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+14 days')); ?>" required>
					</div>
					<div class="mb-3">
						<label class="form-label fw-semibold">Issue Remarks / Purpose</label>
						<textarea name="remarks" rows="2" class="form-control" placeholder="Academic study, reference..."></textarea>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-check"></i> Issue Book</button>
				</div>
			<?= form_close(); ?>
		</div>
	</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
	var borrowerTypeSelect = document.getElementById('borrowerTypeSelect');
	var studentSelectDiv   = document.getElementById('studentSelectDiv');
	var teacherSelectDiv   = document.getElementById('teacherSelectDiv');

	if (borrowerTypeSelect) {
		borrowerTypeSelect.addEventListener('change', function() {
			if (this.value === 'teacher') {
				teacherSelectDiv.classList.remove('d-none');
				studentSelectDiv.classList.add('d-none');
			} else {
				teacherSelectDiv.classList.add('d-none');
				studentSelectDiv.classList.remove('d-none');
			}
		});
	}
});
</script>
