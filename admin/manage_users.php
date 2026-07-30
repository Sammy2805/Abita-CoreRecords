<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id = trim($_POST['staff_id'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($staff_id === '' || $firstname === '' || $surname === '' || $department === '' || $password === '') {
        $error = 'All fields are required to add a lecturer.';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $insert = $conn->prepare('INSERT INTO lecturers (staff_id, firstname, surname, department, password) VALUES (:staff_id, :firstname, :surname, :department, :password)');
        try {
            $insert->execute([
                ':staff_id' => $staff_id,
                ':firstname' => $firstname,
                ':surname' => $surname,
                ':department' => $department,
                ':password' => $hashed,
            ]);
            $message = 'Lecturer account created successfully.';
        } catch (PDOException $e) {
            $error = 'Unable to create lecturer account. Staff ID may already exist.';
        }
    }
}

$lecturers = $conn->query('SELECT staff_id, firstname, surname, department FROM lecturers ORDER BY staff_id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Lecturer Accounts | Abita UMS</title>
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
        <div class="col-lg-6">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Create Lecturer Account</h4>
                <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <form method="POST" action="manage_users.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Staff ID</label>
                        <input type="text" name="staff_id" class="form-control" required placeholder="LECT002">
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
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Lecturer password">
                    </div>
                    <button type="submit" class="btn btn-primary-custom">Create Lecturer</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Lecturer Accounts</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                        <thead>
                            <tr>
                                <th>Staff ID</th>
                                <th>Name</th>
                                <th>Department</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lecturers)): ?>
                                <tr><td colspan="3" class="text-center py-4">No lecturer accounts available.</td></tr>
                            <?php else: ?>
                                <?php foreach ($lecturers as $lecturer): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($lecturer['staff_id']) ?></td>
                                        <td><?= htmlspecialchars($lecturer['surname'] . ' ' . $lecturer['firstname']) ?></td>
                                        <td><?= htmlspecialchars($lecturer['department']) ?></td>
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
