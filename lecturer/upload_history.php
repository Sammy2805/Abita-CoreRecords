<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: ../index.php');
    exit;
}

try {
    $stmt = $conn->query(
        'SELECT r.result_id, r.matric_number, r.course_code, c.course_title, r.ca_score, r.exam_score, r.total_score, r.grade, r.grade_point, r.semester, r.academic_year
         FROM results r
         LEFT JOIN courses c ON r.course_code = c.course_code
         ORDER BY r.result_id DESC
         LIMIT 250'
    );
    $uploads = $stmt->fetchAll();
} catch (PDOException $e) {
    $uploads = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload History | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">Abita UMS | Lecturer Panel</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></span>
            <a href="upload_result.php" class="btn btn-outline-light btn-sm">Upload Result</a>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card card-portal p-4">
        <h4 class="fw-bold" style="color: var(--abita-navy);">Recent Uploads</h4>
        <p class="text-muted">Showing the most recent result computations recorded in the system.</p>

        <div class="table-responsive mt-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Matric No</th>
                        <th>Course</th>
                        <th>CA</th>
                        <th>Exam</th>
                        <th>Total</th>
                        <th>Grade</th>
                        <th>GP</th>
                        <th>Session</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($uploads)): ?>
                        <tr><td colspan="9" class="text-center py-4">No results found in upload history.</td></tr>
                    <?php else: ?>
                        <?php foreach ($uploads as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['result_id']) ?></td>
                                <td><?= htmlspecialchars($u['matric_number']) ?></td>
                                <td><?= htmlspecialchars($u['course_code'] . ' - ' . ($u['course_title'] ?? '')) ?></td>
                                <td><?= number_format($u['ca_score'],2) ?></td>
                                <td><?= number_format($u['exam_score'],2) ?></td>
                                <td><?= number_format($u['total_score'],2) ?></td>
                                <td><?= htmlspecialchars($u['grade']) ?></td>
                                <td><?= number_format($u['grade_point'],2) ?></td>
                                <td><?= htmlspecialchars($u['academic_year'] . ' / ' . $u['semester']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
