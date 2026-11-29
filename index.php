<?php
require_once __DIR__ . '/config/database.php';

$search = trim((string)($_GET['q'] ?? ''));
$courseFilter = trim((string)($_GET['course'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$where = ' WHERE 1=1';
$params = [];

if ($search !== '') {
    $where .= ' AND (nic LIKE ? OR name LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($courseFilter !== '') {
    $where .= ' AND course = ?';
    $params[] = $courseFilter;
}

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM students' . $where);
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT nic, name, address, tel, course FROM students' . $where . ' ORDER BY name ASC LIMIT ' . $perPage . ' OFFSET ' . $offset;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();

$courses = $pdo->query('SELECT DISTINCT course FROM students ORDER BY course ASC')->fetchAll(PDO::FETCH_COLUMN);
$totalAll = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$topCourse = $pdo->query('SELECT course, COUNT(*) AS cnt FROM students GROUP BY course ORDER BY cnt DESC LIMIT 1')->fetch();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
$exportQuery = http_build_query(array_filter(['q' => $search, 'course' => $courseFilter]));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student LMS Web - Directory</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <header class="page-header">
        <div>
            <h1>Student Directory</h1>
            <p class="subtitle">Manage student enrollments and course records</p>
        </div>
        <div class="header-actions">
            <a href="export.php?format=csv<?php echo $exportQuery ? '&' . e($exportQuery) : ''; ?>" class="btn btn-secondary">Export CSV</a>
            <a href="export.php?format=json<?php echo $exportQuery ? '&' . e($exportQuery) : ''; ?>" class="btn btn-secondary">Export JSON</a>
            <a href="create.php" class="btn btn-primary">+ Register Student</a>
        </div>
    </header>

    <section class="stats-row">
        <div class="stat-box"><small>Total Students</small><strong><?php echo $totalAll; ?></strong></div>
        <div class="stat-box"><small>Active Courses</small><strong><?php echo count($courses); ?></strong></div>
        <div class="stat-box"><small>Top Course</small><strong><?php echo e($topCourse['course'] ?? 'N/A'); ?></strong></div>
    </section>

    <?php if ($flash): ?>
        <div class="alert alert-success"><?php echo e($flash); ?></div>
    <?php endif; ?>

    <form method="GET" class="filter-bar">
        <input type="text" id="live-search" name="q" value="<?php echo e($search); ?>" placeholder="Search by NIC or name (live filter on page)...">
        <select name="course">
            <option value="">All Courses</option>
            <?php foreach ($courses as $c): ?>
                <option value="<?php echo e($c); ?>" <?php echo $courseFilter === $c ? 'selected' : ''; ?>>
                    <?php echo e($c); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <?php if ($search !== '' || $courseFilter !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <div class="card">
        <table id="students-table">
            <thead>
                <tr>
                    <th>NIC</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Telephone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="6" class="empty">No student records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $student): ?>
                    <tr data-search="<?php echo e(strtolower($student['nic'] . ' ' . $student['name'] . ' ' . $student['course'])); ?>">
                        <td data-label="NIC"><?php echo e($student['nic']); ?></td>
                        <td data-label="Name"><?php echo e($student['name']); ?></td>
                        <td data-label="Course"><span class="badge"><?php echo e($student['course']); ?></span></td>
                        <td data-label="Telephone"><?php echo e($student['tel']); ?></td>
                        <td data-label="Address"><?php echo e($student['address']); ?></td>
                        <td data-label="Actions" class="actions">
                            <button type="button" class="btn btn-sm btn-secondary js-quick-view"
                                data-nic="<?php echo e($student['nic']); ?>"
                                data-name="<?php echo e($student['name']); ?>"
                                data-course="<?php echo e($student['course']); ?>"
                                data-tel="<?php echo e($student['tel']); ?>"
                                data-address="<?php echo e($student['address']); ?>">View</button>
                            <a href="edit.php?nic=<?php echo urlencode($student['nic']); ?>" class="btn btn-sm">Edit</a>
                            <form method="POST" action="delete.php" onsubmit="return confirm('Delete this student record?');">
                                <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                <input type="hidden" name="nic" value="<?php echo e($student['nic']); ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Student pagination">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <?php $pageQs = http_build_query(array_filter(['q' => $search, 'course' => $courseFilter, 'page' => $p])); ?>
            <a href="index.php?<?php echo e($pageQs); ?>" class="page-link <?php echo $p === $page ? 'active' : ''; ?>"><?php echo $p; ?></a>
        <?php endfor; ?>
    </nav>
    <?php endif; ?>
</div>

<div id="student-modal" class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-card">
        <div class="modal-header">
            <h2 id="modal-title">Student Details</h2>
            <button type="button" id="close-student-modal" class="btn btn-sm btn-secondary">&times;</button>
        </div>
        <div id="student-modal-body"></div>
    </div>
</div>
<script src="assets/js/main.js"></script>
</body>
</html>
