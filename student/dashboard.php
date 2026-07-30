<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    header('Location: ../index.php');
    exit;
}

$matric = $_SESSION['identifier'];
$userStmt = $conn->prepare('SELECT firstname, surname, department_id, level FROM students WHERE matric_number = :matric');
$userStmt->execute([':matric' => $matric]);
$student = $userStmt->fetch();

$name = 'Student User';
$department = 'N/A';
$level = 'N/A';
if ($student) {
    $name = $student['surname'] . ' ' . $student['firstname'];
    $department = $student['department_id'];
    $level = $student['level'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Abita UMS | Student Portal</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white"><?= $name ?> (<?= $matric ?>)</span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row gy-4">
        <div class="col-lg-5">
            <div class="card card-portal p-4">
                <h5 class="fw-bold" style="color: var(--abita-navy);">Student Profile</h5>
                <hr>
                <p class="mb-2"><strong>Name:</strong> <?= $name ?></p>
                <p class="mb-2"><strong>Matric Number:</strong> <?= $matric ?></p>
                <p class="mb-2"><strong>Department:</strong> <?= htmlspecialchars($department) ?></p>
                <p class="mb-0"><strong>Level:</strong> <?= htmlspecialchars($level) ?></p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card card-portal p-4">
                <h5 class="fw-bold" style="color: var(--abita-navy);">Academic Actions</h5>
                <p class="text-muted">Access your computed semester results, quality points, and GPA instantly.</p>
                <div class="d-grid gap-2">
                    <a href="view_result.php" class="btn btn-primary-custom">View Semester Result & GPA</a>
                    <a href="profile.php" class="btn btn-outline-secondary">Edit Profile</a>
                    <a href="change_password.php" class="btn btn-outline-secondary">Change Password</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
