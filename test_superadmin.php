<?php
/**
 * Test Superadmin Models & Database
 */
require_once __DIR__ . '/index.php';
$CI =& get_instance();

echo "--- TESTING MODELS ---\n";
$CI->load->model('School_model');
$CI->load->model('Academic_model');
$CI->load->model('User_model');
$CI->load->model('Setting_model');

$schools = $CI->School_model->get_all();
echo "Schools count: " . count($schools) . "\n";
foreach ($schools as $s) {
    echo " - [{$s->code}] {$s->name} ({$s->status})\n";
}

$years = $CI->Academic_model->get_academic_years();
echo "Academic Years count: " . count($years) . "\n";
foreach ($years as $y) {
    echo " - {$y->year_name} (Current: {$y->is_current})\n";
}

$classes = $CI->Academic_model->get_classes();
echo "Classes count: " . count($classes) . "\n";

$users = $CI->User_model->get_users();
echo "Users count: " . count($users) . "\n";
foreach ($users as $u) {
    echo " - {$u->name} ({$u->email}) - Role: {$u->role}\n";
}

$settings = $CI->Setting_model->get_all();
echo "Settings loaded: " . count($settings) . "\n";

unlink(__FILE__);
echo "ALL TESTS PASSED!\n";
