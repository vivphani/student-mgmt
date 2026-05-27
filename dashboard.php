<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_login();

// Summary counts
$total      = $db->query('SELECT COUNT(*) FROM students')->fetch_row()[0];
$by_dept    = $db->query('SELECT department, COUNT(*) as n FROM students GROUP BY department ORDER BY n DESC');
$recent     = $db->query('SELECT id, name, student_id, course, created_at FROM students ORDER BY created_at DESC LIMIT 5');

$pageTitle = 'Dashboard';
require_once 'includes/header.php';
?>

<h1>Dashboard</h1>

<div class="stats">
    <div class="stat-item">
        <div class="stat-number"><?= $total ?></div>
        <div class="stat-label">Total Students</div>
    </div>
    <?php while ($row = $by_dept->fetch_assoc()): ?>
        <div class="stat-item">
            <div class="stat-number"><?= $row['n'] ?></div>
            <div class="stat-label"><?= htmlspecialchars($row['department'] ?: 'Unknown') ?></div>
        </div>
    <?php endwhile; ?>
</div>

<section>
    <h2>Recently Added Students</h2>

    <?php if ($recent->num_rows === 0): ?>
        <p>No students yet. <a href="/student-mgmt/add_student.php">Add the first one.</a></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th scope="col">Student ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Course</th>
                    <th scope="col">Added</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($s = $recent->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['student_id']) ?></td>
                        <td>
                            <a href="/student-mgmt/view_student.php?id=<?= $s['id'] ?>">
                                <?= htmlspecialchars($s['name']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($s['course'] ?? '—') ?></td>
                        <td><?= date('d M Y', strtotime($s['created_at'])) ?></td>
                        <td class="actions">
                            <a href="/student-mgmt/edit_student.php?id=<?= $s['id'] ?>" class="btn btn-secondary">Edit</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <p><a href="/student-mgmt/students.php">View all students &rarr;</a></p>
    <?php endif; ?>
</section>

<?php require_once 'includes/footer.php'; ?>
