<?php
require_once __DIR__ . '/config/database.php';

$nic = trim((string)($_GET['nic'] ?? ''));
if ($nic === '') {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT nic, name, address, tel, course FROM students WHERE nic = ? LIMIT 1');
$stmt->execute([$nic]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string)($_POST['name'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $tel = trim((string)($_POST['tel'] ?? ''));
    $course = trim((string)($_POST['course'] ?? ''));

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } elseif ($name === '' || $address === '' || $tel === '' || $course === '') {
        $error = 'All fields are required.';
    } else {
        $up = $pdo->prepare('UPDATE students SET name = ?, address = ?, tel = ?, course = ? WHERE nic = ?');
        $up->execute([$name, $address, $tel, $course, $nic]);
        $_SESSION['flash'] = 'Student record updated.';
        header('Location: index.php');
        exit;
    }

    $student = array_merge($student, compact('name', 'address', 'tel', 'course'));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student | Student LMS Web</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container narrow">
    <div class="card form-card">
        <h1>Edit Student (<?php echo e($student['nic']); ?>)</h1>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo e($student['name']); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="course">Course</label>
                <input type="text" id="course" name="course" value="<?php echo e($student['course']); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="tel">Telephone</label>
                <input type="text" id="tel" name="tel" value="<?php echo e($student['tel']); ?>" maxlength="20" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3" maxlength="200" required><?php echo e($student['address']); ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
