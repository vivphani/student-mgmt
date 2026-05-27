<?php
require_once 'includes/auth.php';
require_once 'config/db.php';

// Already logged in — skip the form
if (is_logged_in()) {
    header('Location: /student-mgmt/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Both fields are required.';
    } else {
        $stmt = $db->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $hash);
        $stmt->fetch();

        if ($stmt->num_rows === 1 && password_verify($password, $hash)) {
            $_SESSION['admin_id'] = $id;
            log_auth_attempt($username, true);
            header('Location: /student-mgmt/dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
            log_auth_attempt($username, false);
        }
        $stmt->close();
    }
}

$pageTitle = 'Admin Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Student Management</title>
    <link rel="stylesheet" href="/student-mgmt/css/style.css">
    <!-- Note: In production this page must be served over HTTPS to protect credentials. -->
</head>
<body>

<header>
    <div class="header-inner">
        <span class="site-name">Student Management System</span>
    </div>
</header>

<main style="max-width:420px; margin-top:3rem;">
    <h1>Admin Login</h1>

    <?php if ($error): ?>
        <div class="msg-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <fieldset>
            <legend>Credentials</legend>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       required autocomplete="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       required autocomplete="current-password">
            </div>
        </fieldset>

        <button type="submit" class="btn btn-primary">Sign In</button>
        <a href="/student-mgmt/index.html" style="margin-left:1rem; font-size:.9rem;">
            &larr; Back to Home
        </a>
    </form>
</main>

<footer>
    <p>Student Management System &mdash; Web Technology Prototype &copy; <?= date('Y') ?></p>
</footer>

<script src="/student-mgmt/js/main.js" defer></script>
</body>
</html>
