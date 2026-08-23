<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ecommerce extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function products()
	{
		$data['title'] = 'Products';
		$data['active_menu'] = 'ecommerce';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('ecommerce/products', $data);
	}

	public function products_details()
	{
		$data['title'] = 'Product Details';
		$data['active_menu'] = 'ecommerce';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('ecommerce/products_details', $data);
	}

	public function add_product()
	{
		$data['title'] = 'Add New Product';
		$data['active_menu'] = 'ecommerce';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/Drag-And-Drop/dist/imageuploadify.min.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/Drag-And-Drop/dist/imageuploadify.min.js') . '"></script>
		<script>
$(document).ready(function () {
			$(\'#image-uploadify\').imageuploadify();
		})
</script>';
		$this->render('ecommerce/add_product', $data);
	}

	public function orders()
	{
		$data['title'] = 'Orders';
		$data['active_menu'] = 'ecommerce';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('ecommerce/orders', $data);
	}

}
