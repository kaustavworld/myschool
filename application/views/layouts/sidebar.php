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
				<li class="menu-label">SUPER ADMIN PORTAL</li>
				
				<!-- Dashboard -->
				<li class="<?= (isset($active_menu) && $active_menu == 'dashboard') ? 'mm-active' : ''; ?>">
					<a href="<?= site_url('dashboard'); ?>">
						<div class="parent-icon"><i class='bx bx-home-alt'></i></div>
						<div class="menu-title">Dashboard</div>
					</a>
				</li>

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

				<!-- User Management -->
				<li class="<?= (isset($active_menu) && ($active_menu == 'users' || $active_menu == 'roles')) ? 'mm-active' : ''; ?>">
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class="bx bx-group"></i></div>
						<div class="menu-title">User Management</div>
					</a>
					<ul>
						<li><a href="<?= site_url('users'); ?>"><i class='bx bx-radio-circle'></i>All Users Directory</a></li>
						<li><a href="<?= site_url('users/create'); ?>"><i class='bx bx-radio-circle'></i>Add New User</a></li>
						<li><a href="<?= site_url('users?role=school_admin'); ?>"><i class='bx bx-radio-circle'></i>School Principals</a></li>
						<li><a href="<?= site_url('users?role=teacher'); ?>"><i class='bx bx-radio-circle'></i>Teachers</a></li>
						<li><a href="<?= site_url('users?role=student'); ?>"><i class='bx bx-radio-circle'></i>Students</a></li>
						<li><a href="<?= site_url('users?role=parent'); ?>"><i class='bx bx-radio-circle'></i>Parents</a></li>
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

				<li class="menu-label">TEMPLATE UI & PREVIEWS</li>
				
				<!-- Converted Template Elements -->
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
