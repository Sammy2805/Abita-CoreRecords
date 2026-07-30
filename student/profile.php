<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'student') {
    header('Location: ../index.php');
    exit;
}

$matric = $_SESSION['identifier'];
$message = '';
$error = '';

$stmt = $conn->prepare('SELECT firstname, surname, department_id, level FROM students WHERE matric_number = :matric');
$stmt->execute([':matric' => $matric]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $level = trim($_POST['level'] ?? '');

    if ($firstname === '' || $surname === '' || $department === '' || $level === '') {
        $error = 'All profile fields are required.';
    } else {
        $update = $conn->prepare('UPDATE students SET firstname = :firstname, surname = :surname, department_id = :department, level = :level WHERE matric_number = :matric');
        $update->execute([
            ':firstname' => $firstname,
            ':surname' => $surname,
            ':department' => $department,
            ':level' => $level,
            ':matric' => $matric,
        ]);

        $message = 'Profile updated successfully.';
        $student['firstname'] = $firstname;
        $student['surname'] = $surname;
        $student['department_id'] = $department;
        $student['level'] = $level;
    }
}

$name = htmlspecialchars($student['surname'] . ' ' . $student['firstname']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile | Abita UMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="dashboard.php">Abita UMS | Student Portal</a>
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-text text-white"><?= $name ?> (<?= htmlspecialchars($matric) ?>)</span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-portal p-4">
                <h4 class="fw-bold" style="color: var(--abita-navy);">Update Student Profile</h4>
                <p class="text-muted">Modify your personal details and academic profile information.</p>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" action="profile.php">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" name="firstname" class="form-control" required value="<?= htmlspecialchars($student['firstname']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Surname</label>
                            <input type="text" name="surname" class="form-control" required value="<?= htmlspecialchars($student['surname']) ?>">
                        </div>
                    </div>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Department</label>
                            <input type="text" name="department" class="form-control" required value="<?= htmlspecialchars($student['department_id']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Level</label>
                            <input type="text" name="level" class="form-control" required value="<?= htmlspecialchars($student['level']) ?>">
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                        <button type="submit" class="btn btn-primary-custom">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
