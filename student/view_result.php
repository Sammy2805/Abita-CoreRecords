<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    header('Location: ../index.php');
    exit;
}

$matric = trim($_SESSION['identifier']);

$studentStmt = $conn->prepare('SELECT firstname, surname, department_id, level FROM students WHERE matric_number = :matric');
$studentStmt->execute([':matric' => $matric]);
$student = $studentStmt->fetch();

$studentName = 'Student User';
$department = 'N/A';
$level = 'N/A';
if ($student) {
    $studentName = $student['surname'] . ' ' . $student['firstname'];
    $department = $student['department_id'];
    $level = $student['level'];
}

$sql = "SELECT r.course_code, r.total_score, r.grade, r.grade_point, c.course_title, c.credit_units
        FROM results r
        JOIN courses c ON r.course_code = c.course_code
        WHERE r.matric_number = :matric
        ORDER BY c.course_code";
$stmt = $conn->prepare($sql);
$stmt->execute([':matric' => $matric]);
$results = $stmt->fetchAll();

$total_credits = 0;
$total_quality_points = 0;
foreach ($results as $row) {
    $total_credits += $row['credit_units'];
    $total_quality_points += ($row['credit_units'] * $row['grade_point']);
}

$semester_gpa = $total_credits > 0 ? ($total_quality_points / $total_credits) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semester Result | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container py-5">
    <div class="card card-portal p-4">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h3 class="fw-bold" style="color: var(--abita-navy);">Abita University</h3>
                <p class="text-muted mb-0">Official Semester Result Statement</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary">Matric: <?= htmlspecialchars($matric) ?></span>
                <div class="mt-1 text-muted">Academic Session: 2025/2026</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Course Code</th>
                        <th>Course Title</th>
                        <th>Credit Units</th>
                        <th>Total Score</th>
                        <th>Grade</th>
                        <th>GP</th>
                        <th>Quality Point</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">No published results found for your matric number.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($results as $row):
                            $quality_point = $row['credit_units'] * $row['grade_point'];
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($row['course_code']) ?></td>
                                <td><?= htmlspecialchars($row['course_title']) ?></td>
                                <td><?= $row['credit_units'] ?></td>
                                <td><?= number_format($row['total_score'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $row['grade'] === 'F' ? 'bg-danger' : 'bg-success' ?>">
                                        <?= htmlspecialchars($row['grade']) ?>
                                    </span>
                                </td>
                                <td><?= number_format($row['grade_point'], 2) ?></td>
                                <td><?= number_format($quality_point, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="row bg-light p-3 rounded mt-4">
            <div class="col-md-6">
                <h6 class="mb-1" style="color: var(--abita-navy);">Total Credit Units: <strong><?= $total_credits ?></strong></h6>
                <h6 class="mb-0" style="color: var(--abita-navy);">Total Quality Points: <strong><?= number_format($total_quality_points, 2) ?></strong></h6>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Semester GPA: <?= number_format($semester_gpa, 2) ?> / 5.00</h4>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-between no-print">
            <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
            <button onclick="window.print()" class="btn btn-primary-custom">Print Transcript</button>
        </div>
    </div>
</div>
</body>
</html>
