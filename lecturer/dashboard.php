<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: ../index.php');
    exit;
}

$totalCourses = $conn->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$totalResults = $conn->query('SELECT COUNT(*) FROM results')->fetchColumn();

$recentStmt = $conn->query(
    'SELECT r.matric_number, r.course_code, c.course_title, r.total_score, r.grade, r.grade_point, r.academic_year
     FROM results r
     JOIN courses c ON r.course_code = c.course_code
     ORDER BY r.result_id DESC
     LIMIT 5'
);
$recentResults = $recentStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard | Abita UMS</title>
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
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Lecturer Dashboard</h4>
                <p class="text-muted">Review your result upload summary and recent computation activity.</p>
                <div class="row text-center mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="p-4 bg-light rounded">
                            <h2 class="fw-bold mb-1" style="color: var(--abita-navy);"><?= $totalCourses ?></h2>
                            <p class="mb-0">Available Courses</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="p-4 bg-light rounded">
                            <h2 class="fw-bold mb-1" style="color: var(--abita-navy);"><?= $totalResults ?></h2>
                            <p class="mb-0">Results Published</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5 class="fw-semibold">Latest Published Results</h5>
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Matric No</th>
                                    <th>Course</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                    <th>GP</th>
                                    <th>Session</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentResults)): ?>
                                    <tr><td colspan="6" class="text-center py-4">No recent results uploaded yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($recentResults as $result): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($result['matric_number']) ?></td>
                                            <td><?= htmlspecialchars($result['course_code'] . ' - ' . $result['course_title']) ?></td>
                                            <td><?= number_format($result['total_score'], 2) ?></td>
                                            <td><?= htmlspecialchars($result['grade']) ?></td>
                                            <td><?= number_format($result['grade_point'], 2) ?></td>
                                            <td><?= htmlspecialchars($result['academic_year']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-portal p-4">
                <h5 class="fw-bold" style="color: var(--abita-navy);">Quick Actions</h5>
                <p class="text-muted">Access result management tools instantly.</p>
                <div class="d-grid gap-2">
                    <a href="upload_result.php" class="btn btn-primary-custom">Upload New Result</a>
                    <a href="upload_history.php" class="btn btn-outline-secondary">View Upload History</a>
                    <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
