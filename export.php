<?php
require_once __DIR__ . '/config/database.php';

$format = strtolower((string)($_GET['format'] ?? 'csv'));
$search = trim((string)($_GET['q'] ?? ''));
$courseFilter = trim((string)($_GET['course'] ?? ''));

$sql = 'SELECT nic, name, course, tel, address, created_at FROM students WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (nic LIKE ? OR name LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($courseFilter !== '') {
    $sql .= ' AND course = ?';
    $params[] = $courseFilter;
}
$sql .= ' ORDER BY name ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

if ($format === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="students-' . date('Y-m-d') . '.json"');
    echo json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="students-' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['NIC', 'Name', 'Course', 'Telephone', 'Address', 'Created At']);
foreach ($rows as $r) {
    fputcsv($out, [$r['nic'], $r['name'], $r['course'], $r['tel'], $r['address'], $r['created_at']]);
}
fclose($out);
exit;
