<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_login();

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitise $_POST fields
    $fields = [
        'student_id'  => trim($_POST['student_id']  ?? ''),
        'name'        => trim($_POST['name']         ?? ''),
        'email'       => trim($_POST['email']        ?? ''),
        'course'      => trim($_POST['course']       ?? ''),
        'department'  => trim($_POST['department']   ?? ''),
        'enrolled_at' => trim($_POST['enrolled_at']  ?? ''),
    ];

    // Server-side validation
    if ($fields['student_id'] === '') $errors[] = 'Student ID is required.';
    if ($fields['name']       === '') $errors[] = 'Name is required.';
    if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';

    // Handle photo upload via $_FILES
    $photo_name = null;
    if (!empty($_FILES['photo']['name'])) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        $finfo   = finfo_open(FILEINFO_MIME_TYPE);
        $mime    = finfo_file($finfo, $_FILES['photo']['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) {
            $errors[] = 'Photo must be a JPEG, PNG or GIF.';
        } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Photo must be under 2 MB.';
        } else {
            $ext        = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $photo_name = uniqid('photo_', true) . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/uploads/' . $photo_name);
        }
    }

    if (empty($errors)) {
        $stmt = $db->prepare(
            'INSERT INTO students (student_id, name, email, course, department, photo, enrolled_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $enrolled = $fields['enrolled_at'] ?: null;
        $stmt->bind_param('sssssss',
            $fields['student_id'], $fields['name'], $fields['email'],
            $fields['course'], $fields['department'], $photo_name, $enrolled
        );

        if ($stmt->execute()) {
            $success = 'Student added successfully.';
            $fields  = array_fill_keys(array_keys($fields), ''); // clear form
        } else {
            $errors[] = 'Could not save. Student ID or email may already exist.';
        }
        $stmt->close();
    }
}

$pageTitle = 'Add Student';
require_once 'includes/header.php';
?>

<h1>Add Student</h1>

<?php foreach ($errors as $e): ?>
    <div class="msg-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>
<?php if ($success): ?>
    <div class="msg-success"><?= htmlspecialchars($success) ?> <a href="/student-mgmt/students.php">View all students</a></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>"
      id="add-student-form" novalidate>

    <fieldset>
        <legend>Identity</legend>

        <div class="form-group">
            <label for="student_id">Student ID <span aria-hidden="true">*</span></label>
            <input type="text" id="student_id" name="student_id" required
                   value="<?= htmlspecialchars($fields['student_id'] ?? '') ?>"
                   placeholder="e.g. CS2025001">
        </div>

        <div class="form-group">
            <label for="name">Full Name <span aria-hidden="true">*</span></label>
            <input type="text" id="name" name="name" required
                   value="<?= htmlspecialchars($fields['name'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="email">Email Address <span aria-hidden="true">*</span></label>
            <input type="email" id="email" name="email" required
                   value="<?= htmlspecialchars($fields['email'] ?? '') ?>">
        </div>
    </fieldset>

    <fieldset>
        <legend>Academic Details</legend>

        <div class="form-group">
            <label for="course">Course</label>
            <select id="course" name="course">
                <option value="">-- Select --</option>
                <?php foreach (['Introduction to Computer Science','Web Technologies','Information Technology','Electronics & Communication','Mechanical Engineering'] as $c): ?>
                    <option value="<?= htmlspecialchars($c) ?>"
                        <?= ($fields['course'] ?? '') === $c ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="department">Department</label>
            <input type="text" id="department" name="department"
                   value="<?= htmlspecialchars($fields['department'] ?? '') ?>"
                   placeholder="e.g. Computer Science">
        </div>

        <div class="form-group">
            <label for="enrolled_at">Enrolment Date</label>
            <input type="date" id="enrolled_at" name="enrolled_at"
                   value="<?= htmlspecialchars($fields['enrolled_at'] ?? '') ?>">
        </div>
    </fieldset>

    <fieldset>
        <legend>Profile Photo</legend>
        <div class="form-group">
            <label for="photo">Upload photo (JPEG/PNG, max 2 MB)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/gif">
        </div>
    </fieldset>

    <button type="submit" class="btn btn-primary">Save Student</button>
    <a href="/student-mgmt/students.php" class="btn btn-secondary" style="margin-left:.5rem;">Cancel</a>

</form>

<?php require_once 'includes/footer.php'; ?>
