<?php
require_once 'config/db_connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? '';
    $identifier = trim($_POST['identifier'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($role && $identifier && $password) {
        try {
            if ($role === 'student') {
                $stmt = $conn->prepare('SELECT firstname, surname, password FROM students WHERE matric_number = :identifier');
                $stmt->execute([':identifier' => $identifier]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_role'] = 'student';
                    $_SESSION['identifier'] = $identifier;
                    $_SESSION['name'] = $user['surname'] . ' ' . $user['firstname'];
                    header('Location: student/dashboard.php');
                    exit;
                }
            }

            if ($role === 'lecturer') {
                $stmt = $conn->prepare('SELECT firstname, surname, password FROM lecturers WHERE staff_id = :identifier');
                $stmt->execute([':identifier' => $identifier]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_role'] = 'lecturer';
                    $_SESSION['identifier'] = $identifier;
                    $_SESSION['name'] = $user['surname'] . ' ' . $user['firstname'];
                    header('Location: lecturer/dashboard.php');
                    exit;
                }
            }

            if ($role === 'admin') {
                $stmt = $conn->prepare('SELECT name, password FROM admins WHERE admin_id = :identifier');
                $stmt->execute([':identifier' => $identifier]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_role'] = 'admin';
                    $_SESSION['identifier'] = $identifier;
                    $_SESSION['name'] = $user['name'];
                    header('Location: admin/dashboard.php');
                    exit;
                }
            }
        } catch (PDOException $e) {
            $error = 'Authentication failed. Please contact the system administrator.';
        }
    }

    $error = 'Invalid credentials. Please verify your role, identifier, and password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abita University Portal Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="container py-5">
        <div class="row align-items-center justify-content-center gx-5">
            <div class="col-lg-6 d-none d-lg-block">
                <div class="card card-portal login-hero p-5">
                    <div class="hero-content">
                        <img src="assets/images/IMG_2994-1-scaled.jpg" alt="Atiba University campus" class="hero-image mb-3" onerror="this.style.display='none'">
                        <h1 class="display-6 fw-bold text-white mb-3">A modern portal for Abita University results</h1>
                        <p class="lead text-white mb-4">Secure access for students, lecturers, and administrators to manage grades, profiles, and senate reports.</p>

                        <div class="hero-features">
                            <div class="feature-item">
                                <div class="feature-icon">✓</div>
                                <div class="feature-text text-white-75"><strong>Beautiful dashboards</strong><div class="small">Fast, clear navigation to student and course views</div></div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">★</div>
                                <div class="feature-text text-white-75"><strong>Live GPA & grades</strong><div class="small">Accurate aggregation and exportable reports</div></div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">⚙</div>
                                <div class="feature-text text-white-75"><strong>Role-based access</strong><div class="small">Secure flows for students, lecturers, and admins</div></div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">🔒</div>
                                <div class="feature-text text-white-75"><strong>Secure authentication</strong><div class="small">Password-hashed accounts and protected sessions</div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card card-portal p-4 login-form-card">
                    <div class="text-center mb-4">
                        <img src="assets/images/big_logo_sm.png" alt="Atiba University logo" class="site-logo mb-2" onerror="this.style.display='none'">
                        <h2 class="fw-bold" style="color: var(--abita-navy);">ABITA UNIVERSITY</h2>
                        <p class="text-muted mb-0">Automated Result Computation & GPA Management System</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert" aria-live="polite" id="error-message"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="index.php" novalidate>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="role">Login Role</label>
                            <select id="role" name="role" class="form-select" required aria-required="true">
                                <option value="student">Student</option>
                                <option value="lecturer">Lecturer</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="identifier">Matric Number / Staff ID</label>
                            <input id="identifier" type="text" name="identifier" class="form-control" placeholder="ABU/17/001 or STAFF/01" required autocomplete="username">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold" for="password">Password</label>
                            <input id="password" type="password" name="password" class="form-control" placeholder="Password" required autocomplete="current-password">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary-custom btn-lg" aria-label="Sign in to Abita University">Sign In</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
