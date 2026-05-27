<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Student Management') ?></title>
    <link rel="stylesheet" href="/student-mgmt/css/style.css">
</head>
<body>

<header>
    <div class="header-inner">
        <span class="site-name">Student Management System</span>
        <?php if (is_logged_in()): ?>
            <span class="header-user">Logged in as <strong>admin</strong> &mdash;
                <a href="/student-mgmt/logout.php">Sign out</a>
            </span>
        <?php endif; ?>
    </div>
</header>

<nav id="main-nav">
    <ul>
        <?php if (is_logged_in()): ?>
            <li><a href="/student-mgmt/dashboard.php">Dashboard</a></li>
            <li><a href="/student-mgmt/students.php">Students</a></li>
            <li><a href="/student-mgmt/add_student.php">Add Student</a></li>
        <?php else: ?>
            <li><a href="/student-mgmt/index.html">Home</a></li>
            <li><a href="/student-mgmt/login.php">Admin Login</a></li>
        <?php endif; ?>
    </ul>
</nav>

<main>
