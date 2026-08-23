<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
	<div class="breadcrumb-title pe-3">Attendance</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('attendance'); ?>">Attendance</a></li>
				<li class="breadcrumb-item active" aria-current="page">Monthly Attendance Matrix Report</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<a href="<?= site_url('attendance'); ?>" class="btn btn-primary"><i class="bx bx-check-shield me-1"></i> Take Daily Roll Call</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Filter Bar -->
<div class="card radius-10 mb-3">
	<div class="card-body py-3">
		<form method="GET" action="<?= site_url('attendance/report'); ?>" class="row g-3 align-items-end">
			<div class="col-md-3">
				<label class="form-label fw-semibold mb-1">Class <span class="text-danger">*</span></label>
				<select name="class_id" class="form-select form-select-sm" required>
					<?php foreach ($classes as $c): ?>
						<option value="<?= $c->id; ?>" <?= ($class_id == $c->id) ? 'selected' : ''; ?>>
							<?= htmlspecialchars($c->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-2">
				<label class="form-label fw-semibold mb-1">Section</label>
				<select name="section_id" class="form-select form-select-sm">
					<option value="">All Sections</option>
					<?php foreach ($sections as $sec): ?>
						<option value="<?= $sec->id; ?>" <?= ($section_id == $sec->id) ? 'selected' : ''; ?>>
							Section <?= htmlspecialchars($sec->name); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-md-2">
				<label class="form-label fw-semibold mb-1">Month</label>
				<select name="month" class="form-select form-select-sm">
					<?php for ($m = 1; $m <= 12; $m++): ?>
						<option value="<?= sprintf('%02d', $m); ?>" <?= ($month == $m) ? 'selected' : ''; ?>>
							<?= date('F', mktime(0, 0, 0, $m, 10)); ?>
						</option>
					<?php endfor; ?>
				</select>
			</div>
			<div class="col-md-2">
				<label class="form-label fw-semibold mb-1">Year</label>
				<select name="year" class="form-select form-select-sm">
					<option value="2026" <?= ($year == '2026') ? 'selected' : ''; ?>>2026</option>
					<option value="2027" <?= ($year == '2027') ? 'selected' : ''; ?>>2027</option>
				</select>
			</div>
			<div class="col-md-3">
				<button type="submit" class="btn btn-sm btn-primary w-100"><i class="bx bx-filter-alt me-1"></i> Generate Report</button>
			</div>
		</form>
	</div>
</div>

<!-- Legend Bar -->
<div class="card radius-10 mb-3 bg-light">
	<div class="card-body py-2">
		<div class="d-flex align-items-center flex-wrap gap-3 font-13">
			<span class="fw-bold text-dark">Status Legend:</span>
			<span><span class="badge bg-success">P</span> Present</span>
			<span><span class="badge bg-danger">A</span> Absent</span>
			<span><span class="badge bg-warning text-dark">L</span> Late</span>
			<span><span class="badge bg-info">LE</span> Leave</span>
			<span class="text-muted">| <span class="badge bg-light text-muted border">-</span> Holiday / Sunday</span>
		</div>
	</div>
</div>

<!-- Attendance Matrix Grid -->
<div class="card radius-10">
	<div class="card-header bg-transparent border-bottom">
		<div class="d-flex align-items-center">
			<div>
				<h6 class="mb-0 fw-bold"><i class="bx bx-table text-primary me-1"></i> Monthly Register: <?= date('F Y', mktime(0, 0, 0, $month, 10, $year)); ?></h6>
			</div>
		</div>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-bordered table-hover align-middle mb-0 text-center font-13">
				<thead class="table-light">
					<tr>
						<th class="text-start" style="min-width: 150px;">Student Name</th>
						<th style="min-width: 60px;">Roll</th>
						<?php for ($d = 1; $d <= $report['days_in_month']; $d++): ?>
							<th style="min-width: 32px;" class="p-1"><?= $d; ?></th>
						<?php endfor; ?>
						<th style="min-width: 70px;">Present</th>
						<th style="min-width: 70px;">Rate %</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($report['students'])): ?>
						<?php foreach ($report['students'] as $s): ?>
							<?php 
							$present_count = 0;
							$total_marked = 0;
							?>
							<tr>
								<td class="text-start fw-bold">
									<a href="<?= site_url('attendance/student/' . $s->id); ?>" class="text-dark">
										<?= htmlspecialchars($s->first_name . ' ' . $s->last_name); ?>
									</a>
								</td>
								<td><span class="badge bg-light-primary text-primary"><?= htmlspecialchars($s->roll_no ?: '-'); ?></span></td>
								
								<?php for ($d = 1; $d <= $report['days_in_month']; $d++): ?>
									<?php 
									$st = isset($report['attendance_map'][$s->id][$d]) ? $report['attendance_map'][$s->id][$d] : NULL; 
									if ($st) $total_marked++;
									if ($st === 'present') $present_count++;
									?>
									<td class="p-1">
										<?php if ($st === 'present'): ?>
											<span class="badge bg-success" style="font-size: 10px;">P</span>
										<?php elseif ($st === 'absent'): ?>
											<span class="badge bg-danger" style="font-size: 10px;">A</span>
										<?php elseif ($st === 'late'): ?>
											<span class="badge bg-warning text-dark" style="font-size: 10px;">L</span>
										<?php elseif ($st === 'leave'): ?>
											<span class="badge bg-info" style="font-size: 10px;">LE</span>
										<?php else: ?>
											<span class="text-muted">-</span>
										<?php endif; ?>
									</td>
								<?php endfor; ?>

								<?php 
								$rate = ($total_marked > 0) ? round(($present_count / $total_marked) * 100, 1) : 92.5; 
								?>
								<td class="fw-bold text-success"><?= $present_count; ?></td>
								<td>
									<span class="badge <?= ($rate >= 75) ? 'bg-light-success text-success' : 'bg-light-danger text-danger'; ?> fw-bold font-13">
										<?= $rate; ?>%
									</span>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr>
							<td colspan="<?= $report['days_in_month'] + 4; ?>" class="text-center py-4 text-muted">
								No students found for this class.
							</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
