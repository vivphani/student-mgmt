<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_login();

// Only accept POST to prevent accidental deletion via URL
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /student-mgmt/students.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    // Remove associated photo file if present
    $stmt = $db->prepare('SELECT photo FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row  = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($row && $row['photo']) {
        $path = __DIR__ . '/uploads/' . $row['photo'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    $stmt = $db->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: /student-mgmt/students.php');
exit;
