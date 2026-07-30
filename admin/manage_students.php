<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_number = trim($_POST['matric_number'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($matric_number === '' || $firstname === '' || $surname === '' || $department === '' || $level === '' || $password === '') {
        $error = 'All fields are required to add a student.';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insert = $conn->prepare('INSERT INTO students (matric_number, surname, firstname, department_id, level, password) VALUES (:matric, :surname, :firstname, :department, :level, :password)');
        try {
            $insert->execute([
                ':matric' => $matric_number,
                ':surname' => $surname,
                ':firstname' => $firstname,
                ':department' => $department,
                ':level' => $level,
                ':password' => $hashed,
            ]);
            $message = 'Student profile created successfully.';
        } catch (PDOException $e) {
            $error = 'Unable to create student profile. Matric number may already exist.';
        }
    }
}

$students = $conn->query('SELECT matric_number, firstname, surname, department_id, level FROM students ORDER BY matric_number')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">Abita UMS | Admin</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white"><?= htmlspecialchars($_SESSION['name']) ?></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row gy-4">
        <div class="col-lg-5">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Create Student Profile</h4>
                <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <form method="POST" action="manage_students.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Matric Number</label>
                        <input type="text" name="matric_number" class="form-control" required placeholder="ABU/17/002">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" name="firstname" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Surname</label>
                            <input type="text" name="surname" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3 mt-3">
                        <label class="form-label fw-semibold">Department</label>
                        <input type="text" name="department" class="form-control" required placeholder="Computer Science">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Level</label>
                            <input type="text" name="level" class="form-control" required placeholder="400L">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Student password">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary-custom mt-3">Create Student</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Student Records</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Matric Number</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($students)): ?>
                                <tr><td colspan="4" class="text-center py-4">No student records found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($student['matric_number']) ?></td>
                                        <td><?= htmlspecialchars($student['surname'] . ' ' . $student['firstname']) ?></td>
                                        <td><?= htmlspecialchars($student['department_id']) ?></td>
                                        <td><?= htmlspecialchars($student['level']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <a href="dashboard.php" class="btn btn-outline-secondary">Back to Admin Home</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
