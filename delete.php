<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
    $nic = trim((string)($_POST['nic'] ?? ''));
    if ($nic !== '') {
        $stmt = $pdo->prepare('DELETE FROM students WHERE nic = ?');
        $stmt->execute([$nic]);
        $_SESSION['flash'] = 'Student record deleted.';
    }
}

header('Location: index.php');
exit;
