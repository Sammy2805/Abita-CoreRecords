<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: ../index.php');
    exit;
}

try {
    $stmt = $conn->query('SELECT course_code, course_title, credit_units FROM courses ORDER BY course_code');
    $courses = $stmt->fetchAll();
} catch (PDOException $e) {
    $courses = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Upload Results | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Abita UMS | Lecturer Panel</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Upload Student Result</h4>
                <p class="text-muted">Use the form below to compute grade and grade point automatically based on Abita University policy.</p>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">Result computed and recorded successfully.</div>
                <?php endif; ?>

                <form action="process_scores.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Student Matric Number</label>
                        <input type="text" name="matric_number" id="matric_number" class="form-control" placeholder="ABU/17/001" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course</label>
                        <select name="course_code" class="form-select" required>
                            <option value="">Choose a course</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= htmlspecialchars($course['course_code']) ?>">
                                    <?= htmlspecialchars($course['course_code'] . ' - ' . $course['course_title'] . ' (' . $course['credit_units'] . ' CU)') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">CA Score (Max 30)</label>
                            <input type="number" name="ca_score" id="ca_score" class="form-control" min="0" max="30" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Exam Score (Max 70)</label>
                            <input type="number" name="exam_score" id="exam_score" class="form-control" min="0" max="70" step="0.01" required>
                        </div>
                    </div>

                    <div id="grade_preview" class="alert alert-secondary small">
                        Enter CA and Exam scores to preview grade and grade point automatically.
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100">Compute & Save Result</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>
