<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /student-mgmt/students.php');
    exit;
}

$stmt = $db->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$s = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$s) {
    header('Location: /student-mgmt/students.php');
    exit;
}

$pageTitle = htmlspecialchars($s['name']);
require_once 'includes/header.php';
?>

<article class="clearfix">

    <?php if ($s['photo']): ?>
        <figure class="profile-photo">
            <img src="/student-mgmt/uploads/<?= htmlspecialchars($s['photo']) ?>"
                 alt="Photo of <?= htmlspecialchars($s['name']) ?>">
            <figcaption><?= htmlspecialchars($s['name']) ?></figcaption>
        </figure>
    <?php endif; ?>

    <h1><?= htmlspecialchars($s['name']) ?></h1>
    <p style="color:var(--muted); margin-bottom:1.5rem;">Student ID: <strong><?= htmlspecialchars($s['student_id']) ?></strong></p>

    <table style="max-width:540px;">
        <tbody>
            <tr>
                <th scope="row" style="width:140px; background:var(--light);">Email</th>
                <td><?= htmlspecialchars($s['email']) ?></td>
            </tr>
            <tr>
                <th scope="row" style="background:var(--light);">Course</th>
                <td><?= htmlspecialchars($s['course'] ?? '—') ?></td>
            </tr>
            <tr>
                <th scope="row" style="background:var(--light);">Department</th>
                <td><?= htmlspecialchars($s['department'] ?? '—') ?></td>
            </tr>
            <tr>
                <th scope="row" style="background:var(--light);">Enrolled</th>
                <td><?= $s['enrolled_at'] ? date('d M Y', strtotime($s['enrolled_at'])) : '—' ?></td>
            </tr>
            <tr>
                <th scope="row" style="background:var(--light);">Record Added</th>
                <td><?= date('d M Y, H:i', strtotime($s['created_at'])) ?></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top:1.5rem;" class="actions">
        <a href="/student-mgmt/edit_student.php?id=<?= $s['id'] ?>" class="btn btn-primary">Edit</a>
        <a href="/student-mgmt/students.php" class="btn btn-secondary">Back to List</a>
    </div>

</article>

<?php require_once 'includes/footer.php'; ?>
