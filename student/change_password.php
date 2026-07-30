<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    header('Location: ../index.php');
    exit;
}

$matric = $_SESSION['identifier'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = trim($_POST['current_password'] ?? '');
    $newPass = trim($_POST['new_password'] ?? '');
    $confirm = trim($_POST['confirm_password'] ?? '');

    if ($current === '' || $newPass === '' || $confirm === '') {
        $error = 'Fill in all password fields.';
    } elseif ($newPass !== $confirm) {
        $error = 'New password and confirmation do not match.';
    } elseif (strlen($newPass) < 8) {
        $error = 'New password must be at least 8 characters.';
    } else {
        $stmt = $conn->prepare('SELECT password FROM students WHERE matric_number = :matric');
        $stmt->execute([':matric' => $matric]);
        $student = $stmt->fetch();

        if (!$student || !password_verify($current, $student['password'])) {
            $error = 'Current password is incorrect.';
        } else {
            $hashed = password_hash($newPass, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE students SET password = :password WHERE matric_number = :matric');
            $update->execute([':password' => $hashed, ':matric' => $matric]);
            $message = 'Your password has been updated successfully.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">Abita UMS | Student Portal</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white"><?= htmlspecialchars($_SESSION['name']) ?> (<?= htmlspecialchars($matric) ?>)</span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Change Password</h4>
                <p class="text-muted">Update your account password securely.</p>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="change_password.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Back</a>
                        <button type="submit" class="btn btn-primary-custom">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
