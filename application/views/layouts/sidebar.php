		<!--sidebar wrapper -->
		<div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header">
				<div>
					<img src="<?= base_url('assets/images/logo-icon.png'); ?>" class="logo-icon" alt="logo icon">
				</div>
				<div>
					<h4 class="logo-text">My School</h4>
				</div>
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
				</div>
			 </div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
				
				<?php 
					$role = isset($role_slug) ? $role_slug : 'super_admin'; 
				?>

				<?php if ($role === 'super_admin' || $role === 'school_admin'): ?>
					<!-- ==================== SUPER ADMIN / SCHOOL ADMIN MENU ==================== -->
					<li class="menu-label"><?= ($role === 'super_admin') ? 'SUPER ADMIN PORTAL' : 'SCHOOL ADMIN PORTAL'; ?></li>
					
					<!-- Dashboard -->
					<li class="<?= (isset($active_menu) && $active_menu == 'dashboard') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('dashboard'); ?>">
							<div class="parent-icon"><i class='bx bx-home-alt'></i></div>
							<div class="menu-title">Admin Dashboard</div>
						</a>
					</li>

					<!-- Student Management -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['students', 'admissions'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-user-pin"></i></div>
							<div class="menu-title">Student Management</div>
						</a>
						<ul>
							<li><a href="<?= site_url('students'); ?>"><i class='bx bx-radio-circle'></i>Student Directory</a></li>
							<li><a href="<?= site_url('students/create'); ?>"><i class='bx bx-radio-circle'></i>New Admission</a></li>
							<li><a href="<?= site_url('students/applications'); ?>"><i class='bx bx-radio-circle'></i>Admission Applications</a></li>
						</ul>
					</li>

					<!-- Teacher Management -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['teachers', 'allocations'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-user-voice"></i></div>
							<div class="menu-title">Teacher Management</div>
						</a>
						<ul>
							<li><a href="<?= site_url('teachers'); ?>"><i class='bx bx-radio-circle'></i>Teacher Directory</a></li>
							<li><a href="<?= site_url('teachers/create'); ?>"><i class='bx bx-radio-circle'></i>Add New Teacher</a></li>
							<li><a href="<?= site_url('teachers/allocations'); ?>"><i class='bx bx-radio-circle'></i>Academic Allocations</a></li>
						</ul>
					</li>

					<!-- Non-Teaching Staff & HR (Phase 5) -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['staff_directory', 'staff_departments'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-id-card"></i></div>
							<div class="menu-title">Staff & HR</div>
						</a>
						<ul>
							<li><a href="<?= site_url('staff'); ?>"><i class='bx bx-radio-circle'></i>Staff Directory</a></li>
							<li><a href="<?= site_url('staff/departments'); ?>"><i class='bx bx-radio-circle'></i>Departments & Designations</a></li>
						</ul>
					</li>

					<!-- Attendance Management -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['attendance', 'attendance_report'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-calendar-check"></i></div>
							<div class="menu-title">Attendance Hub</div>
						</a>
						<ul>
							<li><a href="<?= site_url('attendance'); ?>"><i class='bx bx-radio-circle'></i>Daily Roll Call</a></li>
							<li><a href="<?= site_url('attendance/report'); ?>"><i class='bx bx-radio-circle'></i>Monthly Report Matrix</a></li>
						</ul>
					</li>

					<!-- Timetable Management -->
					<li class="<?= (isset($active_menu) && $active_menu == 'timetable') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('timetables'); ?>">
							<div class="parent-icon"><i class="bx bx-calendar-week"></i></div>
							<div class="menu-title">Timetable Schedule</div>
						</a>
					</li>

					<!-- Fee Management & Invoicing -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['fee_invoices', 'fee_structures', 'fee_defaulters'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-credit-card"></i></div>
							<div class="menu-title">Fee & Accounts</div>
						</a>
						<ul>
							<li><a href="<?= site_url('fees'); ?>"><i class='bx bx-radio-circle'></i>Invoices & Collections</a></li>
							<li><a href="<?= site_url('fees/structures'); ?>"><i class='bx bx-radio-circle'></i>Fee Structures</a></li>
							<li><a href="<?= site_url('fees/defaulters'); ?>"><i class='bx bx-radio-circle'></i>Dues & Defaulters</a></li>
						</ul>
					</li>

					<!-- Transport Fleet (Phase 5) -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['transport_vehicles', 'transport_routes', 'transport_allocations'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-bus"></i></div>
							<div class="menu-title">Transport Fleet</div>
						</a>
						<ul>
							<li><a href="<?= site_url('transport'); ?>"><i class='bx bx-radio-circle'></i>Vehicles & Drivers</a></li>
							<li><a href="<?= site_url('transport/routes'); ?>"><i class='bx bx-radio-circle'></i>Routes & Schedules</a></li>
							<li><a href="<?= site_url('transport/allocations'); ?>"><i class='bx bx-radio-circle'></i>Student Allocations</a></li>
						</ul>
					</li>

					<!-- Hostel Management (Phase 5) -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['hostel_list', 'hostel_rooms', 'hostel_allocations'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-building-house"></i></div>
							<div class="menu-title">Hostel & Dorms</div>
						</a>
						<ul>
							<li><a href="<?= site_url('hostel'); ?>"><i class='bx bx-radio-circle'></i>Hostel Buildings</a></li>
							<li><a href="<?= site_url('hostel/rooms'); ?>"><i class='bx bx-radio-circle'></i>Rooms & Beds</a></li>
							<li><a href="<?= site_url('hostel/allocations'); ?>"><i class='bx bx-radio-circle'></i>Resident Allocations</a></li>
						</ul>
					</li>

					<!-- Library Management -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['library_books', 'library_issues'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-library"></i></div>
							<div class="menu-title">Library Management</div>
						</a>
						<ul>
							<li><a href="<?= site_url('library'); ?>"><i class='bx bx-radio-circle'></i>Books Catalog</a></li>
							<li><a href="<?= site_url('library/issues'); ?>"><i class='bx bx-radio-circle'></i>Issue & Return Log</a></li>
						</ul>
					</li>

					<!-- Leave Management -->
					<li class="<?= (isset($active_menu) && $active_menu == 'leave_requests') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('leaves'); ?>">
							<div class="parent-icon"><i class="bx bx-calendar-x"></i></div>
							<div class="menu-title">Leave Requests</div>
						</a>
					</li>

					<!-- Certificate Generation (Phase 6) -->
					<li class="<?= (isset($active_menu) && $active_menu == 'certificates') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('certificates'); ?>">
							<div class="parent-icon"><i class="bx bx-certification"></i></div>
							<div class="menu-title">Certificates & TC</div>
						</a>
					</li>

					<!-- Executive Reports & Analytics (Phase 6) -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['reports', 'reports_students', 'reports_finance'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-line-chart"></i></div>
							<div class="menu-title">Reports & Analytics</div>
						</a>
						<ul>
							<li><a href="<?= site_url('reports'); ?>"><i class='bx bx-radio-circle'></i>Executive Analytics Hub</a></li>
							<li><a href="<?= site_url('reports/students'); ?>"><i class='bx bx-radio-circle'></i>Student Demographics</a></li>
							<li><a href="<?= site_url('reports/finance'); ?>"><i class='bx bx-radio-circle'></i>Financial Summary</a></li>
						</ul>
					</li>

					<!-- LMS & Academic Materials -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['lms_materials', 'lms_assignments'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-book-open"></i></div>
							<div class="menu-title">LMS & Curriculum</div>
						</a>
						<ul>
							<li><a href="<?= site_url('lms/materials'); ?>"><i class='bx bx-radio-circle'></i>Study Materials & Notes</a></li>
							<li><a href="<?= site_url('lms/assignments'); ?>"><i class='bx bx-radio-circle'></i>Assignments & Grading</a></li>
						</ul>
					</li>

					<!-- Online Quizzes & Tests -->
					<li class="<?= (isset($active_menu) && $active_menu == 'quizzes') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('quizzes'); ?>">
							<div class="parent-icon"><i class="bx bx-help-circle"></i></div>
							<div class="menu-title">Online Quiz Engine</div>
						</a>
					</li>

					<!-- Examinations & Results -->
					<li class="<?= (isset($active_menu) && in_array($active_menu, ['exams', 'exam_marks'])) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-award"></i></div>
							<div class="menu-title">Examinations & Marks</div>
						</a>
						<ul>
							<li><a href="<?= site_url('exams'); ?>"><i class='bx bx-radio-circle'></i>Exam Schedules</a></li>
							<li><a href="<?= site_url('exams/marks'); ?>"><i class='bx bx-radio-circle'></i>Enter Subject Marks</a></li>
							<li><a href="<?= site_url('exams/report_card/1/1'); ?>"><i class='bx bx-radio-circle'></i>Sample Report Card</a></li>
						</ul>
					</li>

					<!-- Academic Setup -->
					<li class="<?= (isset($active_menu) && $active_menu == 'academic') ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-book-bookmark"></i></div>
							<div class="menu-title">Academic Setup</div>
						</a>
						<ul>
							<li><a href="<?= site_url('academic/years'); ?>"><i class='bx bx-radio-circle'></i>Academic Sessions</a></li>
							<li><a href="<?= site_url('academic/classes'); ?>"><i class='bx bx-radio-circle'></i>Classes & Sections</a></li>
							<li><a href="<?= site_url('academic/subjects'); ?>"><i class='bx bx-radio-circle'></i>Subjects & Curriculum</a></li>
						</ul>
					</li>

					<!-- Notice Board -->
					<li class="<?= (isset($active_menu) && $active_menu == 'notices') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('notices'); ?>">
							<div class="parent-icon"><i class="bx bx-broadcast"></i></div>
							<div class="menu-title">Notice Board</div>
						</a>
					</li>

					<!-- Notification Center (Phase 6) -->
					<li class="<?= (isset($active_menu) && $active_menu == 'notifications') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('notifications'); ?>">
							<div class="parent-icon"><i class="bx bx-bell"></i></div>
							<div class="menu-title">Notification Center</div>
						</a>
					</li>

					<?php if ($role === 'super_admin'): ?>
						<!-- Schools / Branches -->
						<li class="<?= (isset($active_menu) && $active_menu == 'schools') ? 'mm-active' : ''; ?>">
							<a href="javascript:;" class="has-arrow">
								<div class="parent-icon"><i class="bx bx-buildings"></i></div>
								<div class="menu-title">Schools / Branches</div>
							</a>
							<ul>
								<li><a href="<?= site_url('schools'); ?>"><i class='bx bx-radio-circle'></i>All Branches</a></li>
								<li><a href="<?= site_url('schools/create'); ?>"><i class='bx bx-radio-circle'></i>Add Branch</a></li>
							</ul>
						</li>
					<?php endif; ?>

					<!-- User Management -->
					<li class="<?= (isset($active_menu) && ($active_menu == 'users' || $active_menu == 'roles')) ? 'mm-active' : ''; ?>">
						<a href="javascript:;" class="has-arrow">
							<div class="parent-icon"><i class="bx bx-group"></i></div>
							<div class="menu-title">User Directory</div>
						</a>
						<ul>
							<li><a href="<?= site_url('users'); ?>"><i class='bx bx-radio-circle'></i>All Users Directory</a></li>
							<li><a href="<?= site_url('users/create'); ?>"><i class='bx bx-radio-circle'></i>Add New User</a></li>
							<li><a href="<?= site_url('roles'); ?>"><i class='bx bx-radio-circle'></i>Roles & Permissions</a></li>
						</ul>
					</li>

					<!-- Global System Settings -->
					<li class="<?= (isset($active_menu) && $active_menu == 'settings') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('settings'); ?>">
							<div class="parent-icon"><i class="bx bx-cog"></i></div>
							<div class="menu-title">System Settings</div>
						</a>
					</li>

				<?php elseif ($role === 'teacher'): ?>
					<!-- ==================== TEACHER PORTAL MENU ==================== -->
					<li class="menu-label">TEACHER WORKSPACE</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_dashboard') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/dashboard'); ?>">
							<div class="parent-icon"><i class='bx bx-home-alt'></i></div>
							<div class="menu-title">Teacher Dashboard</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_classes') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/classes'); ?>">
							<div class="parent-icon"><i class='bx bx-door-open'></i></div>
							<div class="menu-title">My Classes & Sections</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_students') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/students'); ?>">
							<div class="parent-icon"><i class='bx bx-group'></i></div>
							<div class="menu-title">My Students</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_attendance') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/attendance'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-check'></i></div>
							<div class="menu-title">Take Attendance</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_timetable') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/timetable'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-week'></i></div>
							<div class="menu-title">My Schedule</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_materials') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/materials'); ?>">
							<div class="parent-icon"><i class='bx bx-cloud-upload'></i></div>
							<div class="menu-title">Upload Study Material</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_assignments') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/assignments'); ?>">
							<div class="parent-icon"><i class='bx bx-task'></i></div>
							<div class="menu-title">Assignments & Grading</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_quizzes') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/quizzes'); ?>">
							<div class="parent-icon"><i class='bx bx-help-circle'></i></div>
							<div class="menu-title">Quizzes & Tests</div>
						</a>
					</li>
					<li>
						<a href="<?= site_url('exams/marks'); ?>">
							<div class="parent-icon"><i class='bx bx-edit'></i></div>
							<div class="menu-title">Enter Exam Marks</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_library') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/library'); ?>">
							<div class="parent-icon"><i class='bx bx-library'></i></div>
							<div class="menu-title">Library Reference</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_leaves') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/leaves'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-x'></i></div>
							<div class="menu-title">My Leaves</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'teacher_notices') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('teacher/notices'); ?>">
							<div class="parent-icon"><i class='bx bx-broadcast'></i></div>
							<div class="menu-title">Notice Board</div>
						</a>
					</li>
					<li>
						<a href="<?= site_url('notifications'); ?>">
							<div class="parent-icon"><i class='bx bx-bell'></i></div>
							<div class="menu-title">Notifications</div>
						</a>
					</li>

				<?php elseif ($role === 'student'): ?>
					<!-- ==================== STUDENT PORTAL MENU ==================== -->
					<li class="menu-label">STUDENT PORTAL</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_dashboard') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/dashboard'); ?>">
							<div class="parent-icon"><i class='bx bx-home-alt'></i></div>
							<div class="menu-title">Student Dashboard</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_profile') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/profile'); ?>">
							<div class="parent-icon"><i class='bx bx-user'></i></div>
							<div class="menu-title">My Profile</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_subjects') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/subjects'); ?>">
							<div class="parent-icon"><i class='bx bx-book-reader'></i></div>
							<div class="menu-title">My Subjects & Lessons</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_materials') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/materials'); ?>">
							<div class="parent-icon"><i class='bx bx-download'></i></div>
							<div class="menu-title">Study Materials & Notes</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_assignments') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/assignments'); ?>">
							<div class="parent-icon"><i class='bx bx-task'></i></div>
							<div class="menu-title">Homework & Assignments</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_quizzes') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/quizzes'); ?>">
							<div class="parent-icon"><i class='bx bx-brain'></i></div>
							<div class="menu-title">Online Quizzes</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_results') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/results'); ?>">
							<div class="parent-icon"><i class='bx bx-award'></i></div>
							<div class="menu-title">Exam Results & Cards</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_fees') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/fees'); ?>">
							<div class="parent-icon"><i class='bx bx-credit-card'></i></div>
							<div class="menu-title">My Fees & Receipts</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_library') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/library'); ?>">
							<div class="parent-icon"><i class='bx bx-library'></i></div>
							<div class="menu-title">Borrowed Books</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_leaves') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/leaves'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-x'></i></div>
							<div class="menu-title">Leave Applications</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_attendance') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/attendance'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-check'></i></div>
							<div class="menu-title">My Attendance</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_timetable') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/timetable'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-week'></i></div>
							<div class="menu-title">Class Timetable</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'student_notices') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('student/notices'); ?>">
							<div class="parent-icon"><i class='bx bx-broadcast'></i></div>
							<div class="menu-title">Notice Board</div>
						</a>
					</li>
					<li>
						<a href="<?= site_url('notifications'); ?>">
							<div class="parent-icon"><i class='bx bx-bell'></i></div>
							<div class="menu-title">Notifications</div>
						</a>
					</li>

				<?php elseif ($role === 'parent'): ?>
					<!-- ==================== PARENT / GUARDIAN PORTAL MENU ==================== -->
					<li class="menu-label">PARENT / GUARDIAN PORTAL</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_dashboard') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/dashboard'); ?>">
							<div class="parent-icon"><i class='bx bx-home-alt'></i></div>
							<div class="menu-title">Parent Dashboard</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_assignments') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/assignments'); ?>">
							<div class="parent-icon"><i class='bx bx-task'></i></div>
							<div class="menu-title">Child Homework</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_results') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/results'); ?>">
							<div class="parent-icon"><i class='bx bx-award'></i></div>
							<div class="menu-title">Exam Results & Card</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_fees') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/fees'); ?>">
							<div class="parent-icon"><i class='bx bx-credit-card'></i></div>
							<div class="menu-title">Fee Dues & Receipts</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_leaves') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/leaves'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-x'></i></div>
							<div class="menu-title">Child Leaves</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_attendance') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/attendance'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-check'></i></div>
							<div class="menu-title">Child Attendance</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_timetable') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/timetable'); ?>">
							<div class="parent-icon"><i class='bx bx-calendar-week'></i></div>
							<div class="menu-title">Class Routine</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'parent_notices') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('parent/notices'); ?>">
							<div class="parent-icon"><i class='bx bx-broadcast'></i></div>
							<div class="menu-title">Notice Board</div>
						</a>
					</li>
					<li>
						<a href="<?= site_url('notifications'); ?>">
							<div class="parent-icon"><i class='bx bx-bell'></i></div>
							<div class="menu-title">Notifications</div>
						</a>
					</li>

				<?php elseif ($role === 'accountant'): ?>
					<!-- ==================== ACCOUNTANT PORTAL MENU ==================== -->
					<li class="menu-label">ACCOUNTANT PORTAL</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'accountant_dashboard') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('accountant/dashboard'); ?>">
							<div class="parent-icon"><i class='bx bx-home-alt'></i></div>
							<div class="menu-title">Finance Dashboard</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'fee_invoices') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('fees'); ?>">
							<div class="parent-icon"><i class='bx bx-receipt'></i></div>
							<div class="menu-title">Fee Invoices & Dues</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'fee_structures') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('fees/structures'); ?>">
							<div class="parent-icon"><i class='bx bx-cog'></i></div>
							<div class="menu-title">Fee Structures</div>
						</a>
					</li>
					<li class="<?= (isset($active_menu) && $active_menu == 'fee_defaulters') ? 'mm-active' : ''; ?>">
						<a href="<?= site_url('fees/defaulters'); ?>">
							<div class="parent-icon"><i class='bx bx-error-circle'></i></div>
							<div class="menu-title">Defaulters List</div>
						</a>
					</li>
					<li>
						<a href="<?= site_url('reports/finance'); ?>">
							<div class="parent-icon"><i class='bx bx-line-chart'></i></div>
							<div class="menu-title">Financial Reports</div>
						</a>
					</li>
				<?php endif; ?>

				<!-- ==================== ROLE SWITCHER (FOR EASY DEMO PREVIEW) ==================== -->
				<li class="menu-label">DEMO PORTAL SWITCHER</li>
				<li>
					<a href="javascript:;" class="has-arrow text-primary">
						<div class="parent-icon"><i class="bx bx-transfer-alt"></i></div>
						<div class="menu-title">Switch Role Portal</div>
					</a>
					<ul>
						<li><a href="<?= site_url('switch-portal/super_admin'); ?>"><i class='bx bx-shield-quarter text-primary'></i> Super Admin</a></li>
						<li><a href="<?= site_url('switch-portal/school_admin'); ?>"><i class='bx bx-building-house text-info'></i> Principal</a></li>
						<li><a href="<?= site_url('switch-portal/teacher'); ?>"><i class='bx bx-user-voice text-success'></i> Teacher (Amit Roy)</a></li>
						<li><a href="<?= site_url('switch-portal/student'); ?>"><i class='bx bx-book-reader text-warning'></i> Student (Rahul Roy)</a></li>
						<li><a href="<?= site_url('switch-portal/parent'); ?>"><i class='bx bx-heart text-danger'></i> Parent (Subhash Roy)</a></li>
						<li><a href="<?= site_url('switch-portal/accountant'); ?>"><i class='bx bx-dollar-circle text-secondary'></i> Accountant</a></li>
					</ul>
				</li>

				<li class="menu-label">TEMPLATE UI & PREVIEWS</li>
				<li>
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class="bx bx-layer"></i></div>
						<div class="menu-title">UI Components</div>
					</a>
					<ul>
						<li><a href="<?= site_url('components/alerts'); ?>"><i class='bx bx-radio-circle'></i>Alerts</a></li>
						<li><a href="<?= site_url('components/buttons'); ?>"><i class='bx bx-radio-circle'></i>Buttons</a></li>
						<li><a href="<?= site_url('components/cards'); ?>"><i class='bx bx-radio-circle'></i>Cards</a></li>
						<li><a href="<?= site_url('components/modals'); ?>"><i class='bx bx-radio-circle'></i>Modals</a></li>
						<li><a href="<?= site_url('forms/elements'); ?>"><i class='bx bx-radio-circle'></i>Forms</a></li>
						<li><a href="<?= site_url('tables/datatable'); ?>"><i class='bx bx-radio-circle'></i>Data Tables</a></li>
						<li><a href="<?= site_url('charts/apex_chart'); ?>"><i class='bx bx-radio-circle'></i>Charts</a></li>
					</ul>
				</li>

				<!-- Sign Out -->
				<li>
					<a href="<?= site_url('auth/logout'); ?>">
						<div class="parent-icon"><i class="bx bx-log-out-circle text-danger"></i></div>
						<div class="menu-title text-danger">Logout</div>
					</a>
				</li>
			</ul>
			<!--end navigation-->
		</div>
		<!--end sidebar wrapper -->
