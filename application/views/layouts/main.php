<?php $this->load->view('layouts/header'); ?>

<body>
	<!--wrapper-->
	<div class="wrapper">
		<?php $this->load->view('layouts/sidebar'); ?>
		<?php $this->load->view('layouts/topbar'); ?>

		<!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
				<?php 
				if (isset($content_view)) {
					$this->load->view($content_view);
				}
				?>
			</div>
		</div>
		<!--end page wrapper -->

		<?php $this->load->view('layouts/footer'); ?>
	</div>
	<!--end wrapper-->

	<?php $this->load->view('layouts/scripts'); ?>
</body>
</html>
