<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$adminName = htmlspecialchars($_SESSION['name'] ?? 'Registrar');
$totalStudents = $conn->query('SELECT COUNT(*) FROM students')->fetchColumn();
$totalLecturers = $conn->query('SELECT COUNT(*) FROM lecturers')->fetchColumn();
$totalResults = $conn->query('SELECT COUNT(*) FROM results')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Abita UMS | Admin Dashboard</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white">Welcome, <?= $adminName ?></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-portal p-4">
                <h5 class="fw-bold" style="color: var(--abita-navy);">Administrator Options</h5>
                <p class="text-muted">Manage system users and academic records.</p>
                <div class="list-group mt-2">
                    <a href="broadsheet.php" class="list-group-item action-link d-flex align-items-center gap-3"><i class="bi bi-grid-1x2-fill fs-5"></i> View Senate Broadsheet</a>
                    <a href="manage_users.php" class="list-group-item action-link d-flex align-items-center gap-3"><i class="bi bi-person-video3 fs-5"></i> Manage Lecturers</a>
                    <a href="manage_students.php" class="list-group-item action-link d-flex align-items-center gap-3"><i class="bi bi-people-fill fs-5"></i> Manage Students</a>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Administration Summary</h4>
                <p class="text-muted">The admin home page gives you fast access to student, lecturer, and result management features.</p>
                <div class="row text-center mt-4">
                    <div class="col-md-4 mb-3">
                        <div class="p-4 bg-light rounded">
                            <h2 class="fw-bold mb-1" style="color: var(--abita-navy);"><?= $totalStudents ?></h2>
                            <p class="mb-0">Registered Students</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-4 bg-light rounded">
                            <h2 class="fw-bold mb-1" style="color: var(--abita-navy);"><?= $totalLecturers ?></h2>
                            <p class="mb-0">Lecturer Accounts</p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="p-4 bg-light rounded">
                            <h2 class="fw-bold mb-1" style="color: var(--abita-navy);"><?= $totalResults ?></h2>
                            <p class="mb-0">Published Results</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="broadsheet.php" class="btn btn-primary-custom me-2">View Broadsheet</a>
                    <a href="manage_students.php" class="btn btn-outline-secondary me-2">Students</a>
                    <a href="manage_users.php" class="btn btn-outline-secondary">Lecturers</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
