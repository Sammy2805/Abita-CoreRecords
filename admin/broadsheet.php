<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$filterMatric = trim($_GET['matric'] ?? '');
$filterCourse = trim($_GET['course'] ?? '');
$filterGrade = trim($_GET['grade'] ?? '');

$whereClauses = [];
$params = [];

if ($filterMatric !== '') {
    $whereClauses[] = 'r.matric_number LIKE :matric';
    $params[':matric'] = "%$filterMatric%";
}

if ($filterCourse !== '') {
    $whereClauses[] = 'r.course_code LIKE :course';
    $params[':course'] = "%$filterCourse%";
}

if ($filterGrade !== '') {
    $whereClauses[] = 'r.grade = :grade';
    $params[':grade'] = $filterGrade;
}

$whereSql = '';
if (!empty($whereClauses)) {
    $whereSql = 'WHERE ' . implode(' AND ', $whereClauses);
}

$sql = "SELECT r.matric_number, s.surname, s.firstname, r.course_code, c.course_title, c.credit_units,
               r.ca_score, r.exam_score, r.total_score, r.grade, r.grade_point
        FROM results r
        JOIN students s ON r.matric_number = s.matric_number
        JOIN courses c ON r.course_code = c.course_code
        $whereSql
        ORDER BY r.matric_number, r.course_code";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senate Broadsheet | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4 no-print">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">Abita UMS | Senate Admin</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white"><?= htmlspecialchars($_SESSION['name'] ?? 'Registrar') ?></span>
            <a href="dashboard.php" class="btn btn-sm btn-outline-light">Admin Home</a>
            <a href="../logout.php" class="btn btn-sm btn-outline-light">Logout</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 pb-5">
    <div class="card card-portal p-4">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: var(--abita-navy);">ABITA UNIVERSITY</h3>
            <p class="text-muted mb-1">Official Consolidated Result Broadsheet (Senate Format)</p>
            <p class="small text-secondary mb-0">Automatically generated using the GPA Management System</p>
        </div>

        <form class="row g-3 mb-4" method="GET" action="broadsheet.php">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Student Matric</label>
                <input type="text" name="matric" class="form-control" value="<?= htmlspecialchars($filterMatric) ?>" placeholder="ABU/17/001">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Course Code</label>
                <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($filterCourse) ?>" placeholder="CSC401">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Grade</label>
                <select name="grade" class="form-select">
                    <option value="">All</option>
                    <option value="A" <?= $filterGrade === 'A' ? 'selected' : '' ?>>A</option>
                    <option value="B" <?= $filterGrade === 'B' ? 'selected' : '' ?>>B</option>
                    <option value="C" <?= $filterGrade === 'C' ? 'selected' : '' ?>>C</option>
                    <option value="D" <?= $filterGrade === 'D' ? 'selected' : '' ?>>D</option>
                    <option value="F" <?= $filterGrade === 'F' ? 'selected' : '' ?>>F</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary-custom w-100">Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Matric Number</th>
                        <th>Student Name</th>
                        <th>Course Code</th>
                        <th>Course Title</th>
                        <th>CU</th>
                        <th>CA</th>
                        <th>Exam</th>
                        <th>Total</th>
                        <th>Grade</th>
                        <th>GP</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr>
                            <td colspan="10" class="py-4">No results available to display.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($results as $row): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($row['matric_number']) ?></td>
                                <td class="text-start"><?= htmlspecialchars($row['surname'] . ' ' . $row['firstname']) ?></td>
                                <td><?= htmlspecialchars($row['course_code']) ?></td>
                                <td class="text-start"><?= htmlspecialchars($row['course_title']) ?></td>
                                <td><?= $row['credit_units'] ?></td>
                                <td><?= number_format($row['ca_score'], 2) ?></td>
                                <td><?= number_format($row['exam_score'], 2) ?></td>
                                <td><?= number_format($row['total_score'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $row['grade'] === 'F' ? 'bg-danger' : 'bg-success' ?>">
                                        <?= htmlspecialchars($row['grade']) ?>
                                    </span>
                                </td>
                                <td><?= number_format($row['grade_point'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 no-print">
            <span class="text-muted small">Generated with accurate quality point and GPA management.</span>
            <button onclick="window.print()" class="btn btn-primary-custom">Print Broadsheet</button>
        </div>
    </div>
</div>
</body>
</html>
