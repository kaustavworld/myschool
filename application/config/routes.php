<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
*/
$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Role Portals
$route['admin'] = 'dashboard';
$route['admin/dashboard'] = 'dashboard';

$route['teacher'] = 'teacher/dashboard';
$route['teacher/dashboard'] = 'teacher/dashboard';
$route['teacher/classes'] = 'teacher/my_classes';
$route['teacher/students'] = 'teacher/my_students';
$route['teacher/attendance'] = 'teacher/attendance';
$route['teacher/save_attendance'] = 'teacher/save_attendance';
$route['teacher/timetable'] = 'teacher/timetable';
$route['teacher/notices'] = 'teacher/notices';

$route['student'] = 'student/dashboard';
$route['student/dashboard'] = 'student/dashboard';
$route['student/profile'] = 'student/profile';
$route['student/subjects'] = 'student/my_subjects';
$route['student/attendance'] = 'student/attendance';
$route['student/timetable'] = 'student/timetable';
$route['student/notices'] = 'student/notices';

$route['parent'] = 'parent_portal/dashboard';
$route['parent/dashboard'] = 'parent_portal/dashboard';
$route['parent/child/(:num)'] = 'parent_portal/child/$1';
$route['parent/attendance'] = 'parent_portal/attendance';
$route['parent/attendance/(:num)'] = 'parent_portal/attendance/$1';
$route['parent/timetable'] = 'parent_portal/timetable';
$route['parent/timetable/(:num)'] = 'parent_portal/timetable/$1';
$route['parent/notices'] = 'parent_portal/notices';

$route['accountant'] = 'accountant/dashboard';
$route['accountant/dashboard'] = 'accountant/dashboard';

// Quick Role Switcher Route
$route['switch-portal/(:any)'] = 'auth/switch_role/$1';
