<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_login();

$result = $db->query('SELECT id, student_id, name, email, course, department, enrolled_at FROM students ORDER BY name ASC');

$pageTitle = 'All Students';
require_once 'includes/header.php';
?>

<h1>Students</h1>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.8rem;">
    <input type="text" id="search-bar" placeholder="Search by name, ID or course&hellip;"
           aria-label="Search students">
    <a href="/student-mgmt/add_student.php" class="btn btn-primary">+ Add Student</a>
</div>

<?php if ($result->num_rows === 0): ?>
    <p>No students found. <a href="/student-mgmt/add_student.php">Add the first one.</a></p>
<?php else: ?>
    <table id="student-table">
        <caption>Enrolled Students</caption>
        <thead>
            <tr>
                <th scope="col">Student ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Course</th>
                <th scope="col">Department</th>
                <th scope="col">Enrolled</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($s = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($s['student_id']) ?></td>
                    <td>
                        <a href="/student-mgmt/view_student.php?id=<?= $s['id'] ?>">
                            <?= htmlspecialchars($s['name']) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($s['email']) ?></td>
                    <td><?= htmlspecialchars($s['course'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($s['department'] ?? '—') ?></td>
                    <td><?= $s['enrolled_at'] ? date('d M Y', strtotime($s['enrolled_at'])) : '—' ?></td>
                    <td class="actions">
                        <a href="/student-mgmt/edit_student.php?id=<?= $s['id'] ?>" class="btn btn-secondary">Edit</a>
                        <form method="post" action="/student-mgmt/delete_student.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-danger" data-confirm="Delete this student?">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7">Showing <?= $result->num_rows ?> record(s)</td>
            </tr>
        </tfoot>
    </table>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
