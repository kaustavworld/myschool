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

$route['student'] = 'student/dashboard';
$route['student/dashboard'] = 'student/dashboard';
$route['student/profile'] = 'student/profile';
$route['student/subjects'] = 'student/my_subjects';

$route['parent'] = 'parent_portal/dashboard';
$route['parent/dashboard'] = 'parent_portal/dashboard';
$route['parent/child/(:num)'] = 'parent_portal/child_profile/$1';

$route['accountant'] = 'accountant/dashboard';
$route['accountant/dashboard'] = 'accountant/dashboard';

// Quick Role Switcher Route
$route['switch-portal/(:any)'] = 'auth/switch_role/$1';
