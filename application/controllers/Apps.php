<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Apps extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function emailbox()
	{
		$data['title'] = 'Email Box';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('apps/emailbox', $data);
	}

	public function emailread()
	{
		$data['title'] = 'Read Email';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('apps/emailread', $data);
	}

	public function chat_box()
	{
		$data['title'] = 'Chat Box';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('apps/chat_box', $data);
	}

	public function file_manager()
	{
		$data['title'] = 'File Manager';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('apps/file_manager', $data);
	}

	public function contact_list()
	{
		$data['title'] = 'Contact List';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('apps/contact_list', $data);
	}

	public function to_do()
	{
		$data['title'] = 'Todo List';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_js'] = '<script>
// to do list 
		 var todos = [{
			text: "take out the trash",
			done: false,
			id: 0
		}];
		var currentTodo = {
			text: "",
			done: false,
			id: 0
		}
		document.getElementById("todo-input").oninput = function (e) {
			currentTodo.text = e.target.value;
		};
		/*
			//jQuery Version
			$(\'#todo-input\').on(\'input\',function(e){
				currentTodo.text = e.target.value;
			   });
			*/
		function DrawTodo(todo) {
			var newTodoHTML = `
			<div class="pb-3 todo-item" todo-id="${todo.id}">
				<div class="input-group">
					
						<div class="input-group-text">
							<input type="checkbox" onchange="TodoChecked(${todo.id})" aria-label="Checkbox for following text input" ${todo.done&& "checked"}>
						</div>
					
					<input type="text" readonly class="form-control ${todo.done&&" todo-done "} " aria-label="Text input with checkbox" value="${todo.text}">
					
						<button todo-id="${todo.id}" class="btn btn-outline-secondary bg-danger text-white" type="button" onclick="DeleteTodo(this);" id="button-addon2 ">X</button>
					
				</div>
			</div>
			  `;
			var dummy = document.createElement("DIV");
			dummy.innerHTML = newTodoHTML;
			document.getElementById("todo-container").appendChild(dummy.children[0]);
			/*
				//jQuery version
				 var newTodo = $.parseHTML(newTodoHTML);
				 $("#todo-container").append(newTodo);
				*/
		}

		function RenderAllTodos() {
			var container = document.getElementById("todo-container");
			while (container.firstChild) {
				container.removeChild(container.firstChild);
			}
			/*
				//jQuery version
				  $("todo-container").empty();
				*/
			for (var i = 0; i < todos.length; i++) {
				DrawTodo(todos[i]);
			}
		}
		RenderAllTodos();

		function DeleteTodo(button) {
			var deleteID = parseInt(button.getAttribute("todo-id"));
			/*
				//jQuery version
				  var deleteID = parseInt($(button).attr("todo-id"));
				*/
			for (let i = 0; i < todos.length; i++) {
				if (todos[i].id === deleteID) {
					todos.splice(i, 1);
					RenderAllTodos();
					break;
				}
			}
		}

		function TodoChecked(id) {
			todos[id].done = !todos[id].done;
			RenderAllTodos();
		}

		function CreateTodo() {
			newtodo = {
				text: currentTodo.text,
				done: false,
				id: todos.length
			}
			todos.push(newtodo);
			RenderAllTodos();
		}
</script>';
		$this->render('apps/to_do', $data);
	}

	public function invoice()
	{
		$data['title'] = 'Invoice';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$this->render('apps/invoice', $data);
	}

	public function calendar()
	{
		$data['title'] = 'Calendar';
		$data['active_menu'] = 'apps';
		$data['user_name'] = 'Admin';
		$data['user_role'] = 'School Administrator';
		$data['extra_css'] = '<link href="' . base_url('assets/plugins/fullcalendar/css/main.min.css') . '" rel="stylesheet" />';
		$data['extra_js'] = '<script src="' . base_url('assets/plugins/fullcalendar/js/main.min.js') . '"></script>
		<script>
document.addEventListener(\'DOMContentLoaded\', function () {
			var calendarEl = document.getElementById(\'calendar\');
			var calendar = new FullCalendar.Calendar(calendarEl, {
				headerToolbar: {
					left: \'prev,next today\',
					center: \'title\',
					right: \'dayGridMonth,timeGridWeek,timeGridDay,listWeek\'
				},
				initialView: \'dayGridMonth\',
				initialDate: \'2020-09-12\',
				navLinks: true, // can click day/week names to navigate views
				selectable: true,
				nowIndicator: true,
				dayMaxEvents: true, // allow "more" link when too many events
				editable: true,
				selectable: true,
				businessHours: true,
				dayMaxEvents: true, // allow "more" link when too many events
				events: [{
					title: \'All Day Event\',
					start: \'2020-09-01\',
				}, {
					title: \'Long Event\',
					start: \'2020-09-07\',
					end: \'2020-09-10\'
				}, {
					groupId: 999,
					title: \'Repeating Event\',
					start: \'2020-09-09T16:00:00\'
				}, {
					groupId: 999,
					title: \'Repeating Event\',
					start: \'2020-09-16T16:00:00\'
				}, {
					title: \'Conference\',
					start: \'2020-09-11\',
					end: \'2020-09-13\'
				}, {
					title: \'Meeting\',
					start: \'2020-09-12T10:30:00\',
					end: \'2020-09-12T12:30:00\'
				}, {
					title: \'Lunch\',
					start: \'2020-09-12T12:00:00\'
				}, {
					title: \'Meeting\',
					start: \'2020-09-12T14:30:00\'
				}, {
					title: \'Happy Hour\',
					start: \'2020-09-12T17:30:00\'
				}, {
					title: \'Dinner\',
					start: \'2020-09-12T20:00:00\'
				}, {
					title: \'Birthday Party\',
					start: \'2020-09-13T07:00:00\'
				}, {
					title: \'Click for Google\',
					url: \'http://google.com/\',
					start: \'2020-09-28\'
				}]
			});
			calendar.render();
		});
</script>';
		$this->render('apps/calendar', $data);
	}

}
