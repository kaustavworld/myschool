<!doctype html>
<html lang="en">

<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--favicon-->
	<link rel="icon" href="<?= base_url('assets/images/favicon-32x32.png'); ?>" type="image/png" />
	<!--plugins-->
	<link href="<?= base_url('assets/plugins/simplebar/css/simplebar.css'); ?>" rel="stylesheet" />
	<link href="<?= base_url('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css'); ?>" rel="stylesheet" />
	<link href="<?= base_url('assets/plugins/metismenu/css/metisMenu.min.css'); ?>" rel="stylesheet" />
	<!-- loader-->
	<link href="<?= base_url('assets/css/pace.min.css'); ?>" rel="stylesheet" />
	<script src="<?= base_url('assets/js/pace.min.js'); ?>"></script>
	<!-- Bootstrap CSS -->
	<link href="<?= base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet">
	<link href="<?= base_url('assets/css/bootstrap-extended.css'); ?>" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600&amp;display=swap" rel="stylesheet">
	<link href="<?= base_url('assets/css/app.css'); ?>" rel="stylesheet">
	<link href="<?= base_url('assets/css/icons.css'); ?>" rel="stylesheet">
	<title><?= isset($title) ? $title : 'Login - My School LMS'; ?></title>
</head>

<body class="">
	<!--wrapper-->
	<div class="wrapper">
		<div class="section-authentication-cover">
			<div class="">
				<div class="row g-0">

					<div class="col-12 col-xl-7 col-xxl-8 auth-cover-left align-items-center justify-content-center d-none d-xl-flex">
                        <div class="card shadow-none bg-transparent rounded-0 mb-0">
							<div class="card-body text-center">
                                 <img src="<?= base_url('assets/images/login-images/login-cover.svg'); ?>" class="img-fluid auth-img-cover-login" width="650" alt="My School Login Cover"/>
							</div>
						</div>
					</div>

					<div class="col-12 col-xl-5 col-xxl-4 auth-cover-right align-items-center justify-content-center">
						<div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
							<div class="card-body p-sm-4 p-md-5">
								<div class="">
									<div class="mb-3 text-center">
										<img src="<?= base_url('assets/images/logo-icon.png'); ?>" width="55" alt="My School Logo">
									</div>
									<div class="text-center mb-4">
										<h4 class="fw-bold">My School Management & LMS</h4>
										<p class="mb-0 text-secondary">Unified Multi-Role Portal Sign In</p>
									</div>

									<?php if ($this->session->flashdata('error')): ?>
										<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
											<div class="text-white small"><?= $this->session->flashdata('error'); ?></div>
											<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
										</div>
									<?php endif; ?>

									<?php if ($this->session->flashdata('success')): ?>
										<div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
											<div class="text-white small"><?= $this->session->flashdata('success'); ?></div>
											<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
										</div>
									<?php endif; ?>

									<div class="form-body">
										<?= form_open('auth/login', ['class' => 'row g-3']); ?>
											<div class="col-12">
												<label for="inputEmailAddress" class="form-label fw-semibold">Email Address</label>
												<div class="input-group">
													<span class="input-group-text"><i class='bx bx-envelope'></i></span>
													<input type="email" name="email" class="form-control <?= form_error('email') ? 'is-invalid' : ''; ?>" id="inputEmailAddress" placeholder="admin@myschool.com" value="<?= set_value('email', 'admin@myschool.com'); ?>" required>
												</div>
												<?= form_error('email', '<div class="invalid-feedback d-block">', '</div>'); ?>
											</div>
											<div class="col-12">
												<label for="inputChoosePassword" class="form-label fw-semibold">Password</label>
												<div class="input-group" id="show_hide_password">
													<span class="input-group-text"><i class='bx bx-lock-alt'></i></span>
													<input type="password" name="password" class="form-control border-end-0 <?= form_error('password') ? 'is-invalid' : ''; ?>" id="inputChoosePassword" placeholder="Enter Password" value="12345678" required> 
													<a href="javascript:;" class="input-group-text bg-transparent"><i class="bx bx-hide"></i></a>
												</div>
												<?= form_error('password', '<div class="invalid-feedback d-block">', '</div>'); ?>
											</div>
											<div class="col-md-6">
												<div class="form-check form-switch">
													<input class="form-check-input" type="checkbox" name="remember" id="flexSwitchCheckChecked" checked>
													<label class="form-check-label small" for="flexSwitchCheckChecked">Remember Me</label>
												</div>
											</div>
											<div class="col-md-6 text-end">
												<a href="javascript:;" class="small text-decoration-none">Forgot Password?</a>
											</div>
											<div class="col-12">
												<div class="d-grid">
													<button type="submit" class="btn btn-primary shadow-sm"><i class="bx bxs-lock-open me-1"></i> Sign In to Portal</button>
												</div>
											</div>
										<?= form_close(); ?>
									</div>

									<div class="login-separater text-center my-3"> <span>DEMO QUICK LOGIN ACCOUNTS</span>
										<hr>
									</div>

									<!-- Quick Demo Switcher Buttons -->
									<div class="row g-2">
										<div class="col-6">
											<button type="button" class="btn btn-outline-primary btn-sm w-100 text-start d-flex align-items-center demo-fill-btn" data-email="admin@myschool.com" data-pass="12345678">
												<i class='bx bx-shield-quarter me-1 text-primary'></i> Super Admin
											</button>
										</div>
										<div class="col-6">
											<button type="button" class="btn btn-outline-info btn-sm w-100 text-start d-flex align-items-center demo-fill-btn" data-email="principal@myschool.com" data-pass="12345678">
												<i class='bx bx-building-house me-1 text-info'></i> Principal
											</button>
										</div>
										<div class="col-6">
											<button type="button" class="btn btn-outline-success btn-sm w-100 text-start d-flex align-items-center demo-fill-btn" data-email="teacher@myschool.com" data-pass="12345678">
												<i class='bx bx-user-voice me-1 text-success'></i> Teacher
											</button>
										</div>
										<div class="col-6">
											<button type="button" class="btn btn-outline-warning btn-sm w-100 text-start d-flex align-items-center demo-fill-btn" data-email="student@myschool.com" data-pass="12345678">
												<i class='bx bx-book-reader me-1 text-warning'></i> Student
											</button>
										</div>
										<div class="col-6">
											<button type="button" class="btn btn-outline-danger btn-sm w-100 text-start d-flex align-items-center demo-fill-btn" data-email="parent@myschool.com" data-pass="12345678">
												<i class='bx bx-heart me-1 text-danger'></i> Parent
											</button>
										</div>
										<div class="col-6">
											<button type="button" class="btn btn-outline-secondary btn-sm w-100 text-start d-flex align-items-center demo-fill-btn" data-email="accountant@myschool.com" data-pass="12345678">
												<i class='bx bx-dollar-circle me-1 text-secondary'></i> Accountant
											</button>
										</div>
									</div>

									<p class="text-center text-muted small mt-3 mb-0">Default Password for all accounts: <code>12345678</code></p>

								</div>
							</div>
						</div>
					</div>

				</div>
				<!--end row-->
			</div>
		</div>
	</div>
	<!--end wrapper-->

	<!-- Bootstrap JS -->
	<script src="<?= base_url('assets/js/bootstrap.bundle.min.js'); ?>"></script>
	<!--plugins-->
	<script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
	<script src="<?= base_url('assets/plugins/simplebar/js/simplebar.min.js'); ?>"></script>
	<script src="<?= base_url('assets/plugins/metismenu/js/metisMenu.min.js'); ?>"></script>
	<script src="<?= base_url('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js'); ?>"></script>
	
	<!--Password show & hide js -->
	<script>
		$(document).ready(function () {
			$("#show_hide_password a").on('click', function (event) {
				event.preventDefault();
				if ($('#show_hide_password input').attr("type") == "text") {
					$('#show_hide_password input').attr('type', 'password');
					$('#show_hide_password i').addClass("bx-hide");
					$('#show_hide_password i').removeClass("bx-show");
				} else if ($('#show_hide_password input').attr("type") == "password") {
					$('#show_hide_password input').attr('type', 'text');
					$('#show_hide_password i').removeClass("bx-hide");
					$('#show_hide_password i').addClass("bx-show");
				}
			});

			$('.demo-fill-btn').on('click', function() {
				var email = $(this).data('email');
				var pass = $(this).data('pass');
				$('#inputEmailAddress').val(email);
				$('#inputChoosePassword').val(pass);
			});
		});
	</script>
	<!--app JS-->
	<script src="<?= base_url('assets/js/app.js'); ?>"></script>
</body>
</html>
