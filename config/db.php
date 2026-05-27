<?php
// Database connection — adjust host/user/pass if your XAMPP differs
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_mgmt');

$db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($db->connect_error) {
    die('Database connection failed: ' . $db->connect_error);
}

$db->set_charset('utf8mb4');
