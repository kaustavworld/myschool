<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 d-print-none">
	<div class="breadcrumb-title pe-3">Certificates</div>
	<div class="ps-3">
		<nav aria-label="breadcrumb">
			<ol class="breadcrumb mb-0 p-0">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>"><i class="bx bx-home-alt"></i></a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('certificates'); ?>">Certificates</a></li>
				<li class="breadcrumb-item active" aria-current="page">Print Document</li>
			</ol>
		</nav>
	</div>
	<div class="ms-auto">
		<button type="button" class="btn btn-primary" onclick="window.print();">
			<i class="bx bx-printer me-1"></i> Print Certificate
		</button>
		<a href="<?= site_url('certificates'); ?>" class="btn btn-outline-secondary ms-1"><i class="bx bx-arrow-back me-1"></i> Back to Archive</a>
	</div>
</div>
<!--end breadcrumb-->

<!-- Official Certificate Printable Parchment -->
<div class="card radius-10 border shadow-sm bg-white p-5 mx-auto" style="max-width: 850px; border: 8px double #1a3a63 !important;" id="certificatePrintArea">
	<!-- School Header -->
	<div class="text-center border-bottom pb-4 mb-4">
		<div class="d-flex align-items-center justify-content-center gap-3 mb-2">
			<img src="<?= base_url('assets/images/logo-icon.png'); ?>" width="65" alt="School Crest">
			<div>
				<h2 class="mb-0 fw-bold text-uppercase" style="color: #1a3a63; letter-spacing: 1px;">Greenwood International School</h2>
				<p class="mb-0 text-muted font-13">Affiliated to Central Board of Secondary Education &bull; Affiliation No: CBSE-WB-982104</p>
				<p class="mb-0 text-muted font-12">12 Lake View Road, Kolkata - 700029 &bull; info@greenwood.edu &bull; +91 33 2244 5500</p>
			</div>
		</div>
	</div>

	<!-- Certificate Title Banner -->
	<div class="text-center mb-4">
		<div class="d-inline-block px-4 py-1 border-bottom border-top border-2 border-dark">
			<h4 class="mb-0 fw-bold text-uppercase text-dark" style="letter-spacing: 2px;">
				<?php if ($cert->certificate_type === 'transfer'): ?>
					TRANSFER & SCHOOL LEAVING CERTIFICATE
				<?php elseif ($cert->certificate_type === 'character'): ?>
					CHARACTER & CONDUCT CERTIFICATE
				<?php elseif ($cert->certificate_type === 'achievement'): ?>
					CERTIFICATE OF EXCELLENCE & ACHIEVEMENT
				<?php else: ?>
					BONAFIDE STUDENT CERTIFICATE
				<?php endif; ?>
			</h4>
		</div>
	</div>

	<!-- Meta Reference Info -->
	<div class="d-flex justify-content-between align-items-center font-13 mb-4 text-muted">
		<div>
			Certificate No: <strong class="text-dark font-14"><?= htmlspecialchars($cert->certificate_no); ?></strong>
		</div>
		<div>
			Date of Issue: <strong class="text-dark font-14"><?= date('d F, Y', strtotime($cert->issue_date)); ?></strong>
		</div>
	</div>

	<!-- Certificate Body Text -->
	<div class="px-3 mb-4" style="line-height: 2.2; font-size: 16px; color: #222;">
		<p class="mb-3 text-justify">
			This is to certify that 
			<strong class="text-primary font-18 text-decoration-underline"><?= strtoupper($cert->student_first_name . ' ' . $cert->student_last_name); ?></strong>, 
			<?= ($cert->gender === 'female') ? 'Daughter' : 'Son'; ?> of 
			<strong><?= htmlspecialchars($cert->father_name ?: ($cert->mother_name ?: 'Guardian')); ?></strong>, 
			bearing Student Admission Number <strong class="text-dark"><?= htmlspecialchars($cert->admission_no); ?></strong> 
			and Roll Number <strong class="text-dark"><?= htmlspecialchars($cert->roll_no ?: '-'); ?></strong>, 
			is / was a registered bona fide student of this institution in 
			<strong class="text-dark"><?= htmlspecialchars($cert->class_name); ?> (Section <?= htmlspecialchars($cert->section_name); ?>)</strong> 
			during the Academic Session <strong><?= htmlspecialchars($cert->academic_year_name ?: '2026-2027'); ?></strong>.
		</p>

		<?php if ($cert->dob): ?>
			<p class="mb-3">
				As per the institution's official admission register, <?= ($cert->gender === 'female') ? 'her' : 'his'; ?> recorded Date of Birth is 
				<strong><?= date('d F, Y', strtotime($cert->dob)); ?></strong>.
			</p>
		<?php endif; ?>

		<p class="mb-3">
			<strong>Purpose of Certificate:</strong> <?= htmlspecialchars($cert->reason); ?>.
		</p>

		<?php if ($cert->remarks): ?>
			<p class="mb-3">
				<strong>Conduct & General Remarks:</strong> <?= htmlspecialchars($cert->remarks); ?>
			</p>
		<?php else: ?>
			<p class="mb-3">
				During <?= ($cert->gender === 'female') ? 'her' : 'his'; ?> tenure at Greenwood International School, <?= ($cert->gender === 'female') ? 'she' : 'he'; ?> maintained exemplary moral character, regular attendance, and disciplined academic conduct.
			</p>
		<?php endif; ?>

		<p class="mb-0">
			We wish <?= ($cert->gender === 'female') ? 'her' : 'him'; ?> every success and bright accomplishments in all future academic pursuits.
		</p>
	</div>

	<!-- Signatures & Official Seal -->
	<div class="row text-center pt-5 mt-4">
		<div class="col-4">
			<div style="height: 40px;"></div>
			<div class="border-top border-dark pt-1 font-13 fw-bold text-dark">Class Teacher</div>
		</div>
		<div class="col-4">
			<div style="height: 40px;" class="d-flex align-items-center justify-content-center">
				<span class="badge bg-light text-muted border px-2 py-1 font-11">[ INSTITUTION SEAL ]</span>
			</div>
			<div class="border-top border-dark pt-1 font-13 fw-bold text-dark">Verified & Checked By</div>
		</div>
		<div class="col-4">
			<div style="height: 40px;"></div>
			<div class="border-top border-dark pt-1 font-13 fw-bold text-primary">Principal / Headmaster</div>
		</div>
	</div>
</div>

<style>
@media print {
	body * {
		visibility: hidden;
	}
	#certificatePrintArea, #certificatePrintArea * {
		visibility: visible;
	}
	#certificatePrintArea {
		position: absolute;
		left: 0;
		top: 0;
		width: 100%;
		box-shadow: none !important;
	}
	.d-print-none {
		display: none !important;
	}
}
</style>
