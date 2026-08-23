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

// Admin & Operations
$route['admin'] = 'dashboard';
$route['admin/dashboard'] = 'dashboard';

// LMS & Assessment Routes
$route['lms/materials'] = 'lms/materials';
$route['lms/upload_material'] = 'lms/upload_material';
$route['lms/delete_material/(:num)'] = 'lms/delete_material/$1';
$route['lms/assignments'] = 'lms/assignments';
$route['lms/store_assignment'] = 'lms/store_assignment';
$route['lms/delete_assignment/(:num)'] = 'lms/delete_assignment/$1';
$route['lms/submissions/(:num)'] = 'lms/submissions/$1';
$route['lms/grade_submission'] = 'lms/grade_submission';

$route['quizzes'] = 'quizzes/index';
$route['quizzes/store'] = 'quizzes/store';
$route['quizzes/questions/(:num)'] = 'quizzes/questions/$1';
$route['quizzes/store_question/(:num)'] = 'quizzes/store_question/$1';
$route['quizzes/delete_question/(:num)/(:num)'] = 'quizzes/delete_question/$1/$2';
$route['quizzes/delete/(:num)'] = 'quizzes/delete/$1';

$route['exams'] = 'exams/index';
$route['exams/store'] = 'exams/store';
$route['exams/marks'] = 'exams/marks';
$route['exams/save_marks'] = 'exams/save_marks';
$route['exams/report_card/(:num)/(:num)'] = 'exams/report_card/$1/$2';

// Fee Management & Invoicing Routes
$route['fees'] = 'fees/index';
$route['fees/structures'] = 'fees/structures';
$route['fees/store_structure'] = 'fees/store_structure';
$route['fees/delete_structure/(:num)'] = 'fees/delete_structure/$1';
$route['fees/generate'] = 'fees/generate';
$route['fees/collect'] = 'fees/collect';
$route['fees/receipt/(:num)'] = 'fees/receipt/$1';
$route['fees/defaulters'] = 'fees/defaulters';
$route['fees/delete_invoice/(:num)'] = 'fees/delete_invoice/$1';

// Library Management Routes
$route['library'] = 'library/index';
$route['library/store_book'] = 'library/store_book';
$route['library/issues'] = 'library/issues';
$route['library/issue_book'] = 'library/issue_book';
$route['library/return_book'] = 'library/return_book';
$route['library/delete_book/(:num)'] = 'library/delete_book/$1';

// Leave Management Routes
$route['leaves'] = 'leaves/index';
$route['leaves/apply'] = 'leaves/apply';
$route['leaves/submit_apply'] = 'leaves/submit_apply';
$route['leaves/action'] = 'leaves/action';

// Transport Management Routes (Phase 5)
$route['transport'] = 'transport/index';
$route['transport/store_vehicle'] = 'transport/store_vehicle';
$route['transport/delete_vehicle/(:num)'] = 'transport/delete_vehicle/$1';
$route['transport/routes'] = 'transport/routes';
$route['transport/store_route'] = 'transport/store_route';
$route['transport/delete_route/(:num)'] = 'transport/delete_route/$1';
$route['transport/allocations'] = 'transport/allocations';
$route['transport/allocate'] = 'transport/allocate';
$route['transport/deallocate/(:num)'] = 'transport/deallocate/$1';

// Hostel Management Routes (Phase 5)
$route['hostel'] = 'hostel/index';
$route['hostel/store_hostel'] = 'hostel/store_hostel';
$route['hostel/delete_hostel/(:num)'] = 'hostel/delete_hostel/$1';
$route['hostel/rooms'] = 'hostel/rooms';
$route['hostel/rooms/(:num)'] = 'hostel/rooms/$1';
$route['hostel/store_room'] = 'hostel/store_room';
$route['hostel/delete_room/(:num)'] = 'hostel/delete_room/$1';
$route['hostel/allocations'] = 'hostel/allocations';
$route['hostel/allocate'] = 'hostel/allocate';
$route['hostel/vacate/(:num)'] = 'hostel/vacate/$1';

// Staff & HR Management Routes (Phase 5)
$route['staff'] = 'staff/index';
$route['staff/store'] = 'staff/store';
$route['staff/delete/(:num)'] = 'staff/delete/$1';
$route['staff/departments'] = 'staff/departments';
$route['staff/store_department'] = 'staff/store_department';
$route['staff/store_designation'] = 'staff/store_designation';

// Certificates Management Routes (Phase 6)
$route['certificates'] = 'certificates/index';
$route['certificates/generate'] = 'certificates/generate';
$route['certificates/view_certificate/(:num)'] = 'certificates/view_certificate/$1';
$route['certificates/delete/(:num)'] = 'certificates/delete/$1';

// Reports & Analytics Routes (Phase 6)
$route['reports'] = 'reports/index';
$route['reports/students'] = 'reports/students';
$route['reports/finance'] = 'reports/finance';

// Notification Center Routes (Phase 6)
$route['notifications'] = 'notifications/index';
$route['notifications/send'] = 'notifications/send';
$route['notifications/mark_read/(:num)'] = 'notifications/mark_read/$1';
$route['notifications/mark_all_read'] = 'notifications/mark_all_read';

// Teacher Workspace Routes
$route['teacher'] = 'teacher/dashboard';
$route['teacher/dashboard'] = 'teacher/dashboard';
$route['teacher/classes'] = 'teacher/my_classes';
$route['teacher/students'] = 'teacher/my_students';
$route['teacher/attendance'] = 'teacher/attendance';
$route['teacher/save_attendance'] = 'teacher/save_attendance';
$route['teacher/timetable'] = 'teacher/timetable';
$route['teacher/notices'] = 'teacher/notices';
$route['teacher/materials'] = 'teacher/materials';
$route['teacher/assignments'] = 'teacher/assignments';
$route['teacher/quizzes'] = 'teacher/quizzes';
$route['teacher/marks'] = 'teacher/enter_marks';
$route['teacher/leaves'] = 'teacher/leaves';
$route['teacher/library'] = 'teacher/library';

// Student Portal Routes
$route['student'] = 'student/dashboard';
$route['student/dashboard'] = 'student/dashboard';
$route['student/profile'] = 'student/profile';
$route['student/subjects'] = 'student/my_subjects';
$route['student/attendance'] = 'student/attendance';
$route['student/timetable'] = 'student/timetable';
$route['student/notices'] = 'student/notices';
$route['student/materials'] = 'student/materials';
$route['student/assignments'] = 'student/assignments';
$route['student/submit_assignment'] = 'student/submit_assignment';
$route['student/quizzes'] = 'student/quizzes';
$route['student/take_quiz/(:num)'] = 'student/take_quiz/$1';
$route['student/submit_quiz/(:num)'] = 'student/submit_quiz/$1';
$route['student/results'] = 'student/results';
$route['student/fees'] = 'student/fees';
$route['student/library'] = 'student/library';
$route['student/leaves'] = 'student/leaves';
$route['student/apply_leave'] = 'student/apply_leave';

// Parent Portal Routes
$route['parent'] = 'parent_portal/dashboard';
$route['parent/dashboard'] = 'parent_portal/dashboard';
$route['parent/child/(:num)'] = 'parent_portal/child/$1';
$route['parent/attendance'] = 'parent_portal/attendance';
$route['parent/attendance/(:num)'] = 'parent_portal/attendance/$1';
$route['parent/timetable'] = 'parent_portal/timetable';
$route['parent/timetable/(:num)'] = 'parent_portal/timetable/$1';
$route['parent/notices'] = 'parent_portal/notices';
$route['parent/assignments'] = 'parent_portal/assignments';
$route['parent/assignments/(:num)'] = 'parent_portal/assignments/$1';
$route['parent/results'] = 'parent_portal/results';
$route['parent/results/(:num)'] = 'parent_portal/results/$1';
$route['parent/fees'] = 'parent_portal/fees';
$route['parent/fees/(:num)'] = 'parent_portal/fees/$1';
$route['parent/leaves'] = 'parent_portal/leaves';
$route['parent/leaves/(:num)'] = 'parent_portal/leaves/$1';
$route['parent/apply_leave/(:num)'] = 'parent_portal/apply_leave/$1';

$route['accountant'] = 'accountant/dashboard';
$route['accountant/dashboard'] = 'accountant/dashboard';

// Quick Role Switcher Route
$route['switch-portal/(:any)'] = 'auth/switch_role/$1';
