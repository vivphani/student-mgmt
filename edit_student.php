<?php
require_once 'includes/auth.php';
require_once 'config/db.php';
require_login();

// Load existing record via $_GET['id']
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: /student-mgmt/students.php');
    exit;
}

$stmt = $db->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    header('Location: /student-mgmt/students.php');
    exit;
}

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'name'        => trim($_POST['name']        ?? ''),
        'email'       => trim($_POST['email']       ?? ''),
        'course'      => trim($_POST['course']      ?? ''),
        'department'  => trim($_POST['department']  ?? ''),
        'enrolled_at' => trim($_POST['enrolled_at'] ?? ''),
    ];

    if ($fields['name']  === '') $errors[] = 'Name is required.';
    if (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email is required.';

    // Optional photo replacement
    $photo_name = $student['photo'];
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
            'UPDATE students SET name=?, email=?, course=?, department=?, photo=?, enrolled_at=? WHERE id=?'
        );
        $enrolled = $fields['enrolled_at'] ?: null;
        $stmt->bind_param('ssssssi',
            $fields['name'], $fields['email'], $fields['course'],
            $fields['department'], $photo_name, $enrolled, $id
        );

        if ($stmt->execute()) {
            $success = 'Record updated.';
            $student = array_merge($student, $fields, ['photo' => $photo_name]);
        } else {
            $errors[] = 'Update failed. Email may already be in use.';
        }
        $stmt->close();
    }
}

$pageTitle = 'Edit Student';
require_once 'includes/header.php';
?>

<h1>Edit Student &mdash; <?= htmlspecialchars($student['name']) ?></h1>

<?php foreach ($errors as $e): ?>
    <div class="msg-error"><?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>
<?php if ($success): ?>
    <div class="msg-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post"
      action="/student-mgmt/edit_student.php?id=<?= $id ?>"
      enctype="multipart/form-data"
      novalidate>

    <fieldset>
        <legend>Identity</legend>

        <div class="form-group">
            <label>Student ID (read-only)</label>
            <input type="text" value="<?= htmlspecialchars($student['student_id']) ?>" disabled>
        </div>

        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" required
                   value="<?= htmlspecialchars($student['name']) ?>">
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" required
                   value="<?= htmlspecialchars($student['email']) ?>">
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
                        <?= $student['course'] === $c ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="department">Department</label>
            <input type="text" id="department" name="department"
                   value="<?= htmlspecialchars($student['department'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label for="enrolled_at">Enrolment Date</label>
            <input type="date" id="enrolled_at" name="enrolled_at"
                   value="<?= htmlspecialchars($student['enrolled_at'] ?? '') ?>">
        </div>
    </fieldset>

    <fieldset>
        <legend>Profile Photo</legend>
        <?php if ($student['photo']): ?>
            <p style="margin-bottom:.5rem;">
                Current photo:
                <a href="/student-mgmt/uploads/<?= htmlspecialchars($student['photo']) ?>" target="_blank">view</a>
            </p>
        <?php endif; ?>
        <div class="form-group">
            <label for="photo">Replace photo (optional)</label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/gif">
        </div>
    </fieldset>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="/student-mgmt/students.php" class="btn btn-secondary" style="margin-left:.5rem;">Cancel</a>
</form>

<?php require_once 'includes/footer.php'; ?>
