<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /student-mgmt/login.php');
        exit;
    }
}

function is_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function log_auth_attempt($username, $success) {
    $status = $success ? 'OK' : 'FAIL';
    $line   = date('Y-m-d H:i:s') . " [$status] username=\"$username\" ip=" . ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . "\n";
    $log    = __DIR__ . '/../logs/auth.log';
    file_put_contents($log, $line, FILE_APPEND | LOCK_EX);
}

// Note: In production, enforce HTTPS before handling credentials.
// Check: if (empty($_SERVER['HTTPS'])) { redirect to https://... }
