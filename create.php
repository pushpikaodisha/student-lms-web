<?php
require_once __DIR__ . '/config/database.php';

$error = '';
$form = ['nic' => '', 'name' => '', 'address' => '', 'tel' => '', 'course' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $k => $_) {
        $form[$k] = trim((string)($_POST[$k] ?? ''));
    }

    if (!verifyCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } elseif (in_array('', $form, true)) {
        $error = 'All fields are required.';
    } else {
        try {
            $stmt = $pdo->prepare('INSERT INTO students (nic, name, address, tel, course) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$form['nic'], $form['name'], $form['address'], $form['tel'], $form['course']]);
            $_SESSION['flash'] = 'Student registered successfully.';
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $error = ($e->getCode() === '23000')
                ? 'A student with this NIC already exists.'
                : 'Unable to register student.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student | Student LMS Web</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container narrow">
    <div class="card form-card">
        <h1>Register Student</h1>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
            <div class="form-group">
                <label for="nic">NIC Number</label>
                <input type="text" id="nic" name="nic" value="<?php echo e($form['nic']); ?>" maxlength="20" required>
            </div>
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="<?php echo e($form['name']); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="course">Course</label>
                <input type="text" id="course" name="course" value="<?php echo e($form['course']); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="tel">Telephone</label>
                <input type="text" id="tel" name="tel" value="<?php echo e($form['tel']); ?>" maxlength="20" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" rows="3" maxlength="200" required><?php echo e($form['address']); ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Student</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
