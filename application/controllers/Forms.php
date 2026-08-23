<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Forms extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function elements()
	{
		$data['title'] = 'Form Elements';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/input-tags/css/tagsinput.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/input-tags/js/tagsinput.js') . '"></script>';
		$this->render('forms/elements', $data);
	}

	public function input_group()
	{
		$data['title'] = 'Input Groups';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('forms/input_group', $data);
	}

	public function radios_checkboxes()
	{
		$data['title'] = 'Radios & Checkboxes';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('forms/radios_checkboxes', $data);
	}

	public function layouts()
	{
		$data['title'] = 'Form Layouts';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('forms/layouts', $data);
	}

	public function validations()
	{
		$data['title'] = 'Form Validations';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/validation/jquery.validate.min.js') . '"></script>
		<script src="' . base_url('assets/plugins/validation/validation-script.js') . '"></script>
		<script>
// Example starter JavaScript for disabling form submissions if there are invalid fields
			(function () {
			  \'use strict\'
	
			  // Fetch all the forms we want to apply custom Bootstrap validation styles to
			  var forms = document.querySelectorAll(\'.needs-validation\')
	
			  // Loop over them and prevent submission
			  Array.prototype.slice.call(forms)
				.forEach(function (form) {
				  form.addEventListener(\'submit\', function (event) {
					if (!form.checkValidity()) {
					  event.preventDefault()
					  event.stopPropagation()
					}
	
					form.classList.add(\'was-validated\')
				  }, false)
				})
			})()
</script>';
		$this->render('forms/validations', $data);
	}

	public function wizard()
	{
		$data['title'] = 'Form Wizard';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/bs-stepper/css/bs-stepper.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/bs-stepper/js/bs-stepper.min.js') . '"></script>
		<script src="' . base_url('assets/plugins/bs-stepper/js/main.js') . '"></script>';
		$this->render('forms/wizard', $data);
	}

	public function text_editor()
	{
		$data['title'] = 'Text Editor';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script>
var quill = new Quill(\'#editor\', {
		  theme: \'snow\'
		});
</script>';
		$this->render('forms/text_editor', $data);
	}

	public function file_upload()
	{
		$data['title'] = 'File Upload';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/fancy-file-uploader/fancy_fileupload.css') . '" rel="stylesheet" />
		<link href="' . base_url('assets/plugins/Drag-And-Drop/dist/imageuploadify.min.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/fancy-file-uploader/jquery.ui.widget.js') . '"></script>
		<script src="' . base_url('assets/plugins/fancy-file-uploader/jquery.fileupload.js') . '"></script>
		<script src="' . base_url('assets/plugins/fancy-file-uploader/jquery.iframe-transport.js') . '"></script>
		<script src="' . base_url('assets/plugins/fancy-file-uploader/jquery.fancy-fileupload.js') . '"></script>
		<script src="' . base_url('assets/plugins/Drag-And-Drop/dist/imageuploadify.min.js') . '"></script>
		<script>
$(\'#fancy-file-upload\').FancyFileUpload({
			params: {
				action: \'fileuploader\'
			},
			maxfilesize: 1000000
		});
</script>
		<script>
$(document).ready(function () {
			$(\'#image-uploadify\').imageuploadify();
		})
</script>';
		$this->render('forms/file_upload', $data);
	}

	public function date_time_pickers()
	{
		$data['title'] = 'Date Time Pickers';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script>
$(".datepicker").flatpickr();

		$(".time-picker").flatpickr({
				enableTime: true,
				noCalendar: true,
				dateFormat: "Y-m-d H:i",
			});

		$(".date-time").flatpickr({
				enableTime: true,
				dateFormat: "Y-m-d H:i",
		});

		$(".date-format").flatpickr({
			altInput: true,
			altFormat: "F j, Y",
			dateFormat: "Y-m-d",
		});

		$(".date-range").flatpickr({
			mode: "range",
			altInput: true,
			altFormat: "F j, Y",
			dateFormat: "Y-m-d",
		});

		$(".date-inline").flatpickr({
			inline: true,
			altInput: true,
			altFormat: "F j, Y",
			dateFormat: "Y-m-d",
		});
</script>';
		$this->render('forms/date_time_pickers', $data);
	}

	public function select2()
	{
		$data['title'] = 'Select2';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/select2/js/select2-custom.js') . '"></script>';
		$this->render('forms/select2', $data);
	}

	public function repeater()
	{
		$data['title'] = 'Form Repeater';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/form-repeater/repeater.js') . '"></script>
		<script>
/* Create Repeater */
        $("#repeater").createRepeater({
            showFirstItemToDefault: true,
        });
</script>';
		$this->render('forms/repeater', $data);
	}

	public function froala_editor()
	{
		$data['title'] = 'Froala Editor';
		$data['active_menu'] = 'forms';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script>
// init Froala Editor
        new FroalaEditor(\'#editor\');
</script>';
		$this->render('forms/froala_editor', $data);
	}

}
