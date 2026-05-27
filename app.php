<?php
require_once 'includes/auth.php';

if (is_logged_in()) {
    header('Location: /student-mgmt/dashboard.php');
} else {
    header('Location: /student-mgmt/login.php');
}
exit;
