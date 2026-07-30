<?php
require_once '../config/db_connect.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: upload_result.php');
    exit;
}

$matric_number = trim($_POST['matric_number'] ?? '');
$course_code = trim($_POST['course_code'] ?? '');
$ca_score = floatval($_POST['ca_score'] ?? 0);
$exam_score = floatval($_POST['exam_score'] ?? 0);
$total_score = $ca_score + $exam_score;

$grade = 'F';
$grade_point = 0.0;

if ($total_score >= 70) {
    $grade = 'A';
    $grade_point = 5.0;
} elseif ($total_score >= 60) {
    $grade = 'B';
    $grade_point = 4.0;
} elseif ($total_score >= 50) {
    $grade = 'C';
    $grade_point = 3.0;
} elseif ($total_score >= 45) {
    $grade = 'D';
    $grade_point = 2.0;
}

try {
    $sql = "INSERT INTO results (matric_number, course_code, ca_score, exam_score, grade, grade_point, semester, academic_year)
            VALUES (:matric_number, :course_code, :ca_score, :exam_score, :grade, :grade_point, :semester, :academic_year)
            ON DUPLICATE KEY UPDATE
                ca_score = VALUES(ca_score),
                exam_score = VALUES(exam_score),
                grade = VALUES(grade),
                grade_point = VALUES(grade_point),
                semester = VALUES(semester),
                academic_year = VALUES(academic_year);";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':matric_number' => $matric_number,
        ':course_code' => $course_code,
        ':ca_score' => $ca_score,
        ':exam_score' => $exam_score,
        ':grade' => $grade,
        ':grade_point' => $grade_point,
        ':semester' => 'First',
        ':academic_year' => '2025/2026'
    ]);

    header('Location: upload_result.php?success=1');
    exit;
} catch (PDOException $e) {
    echo '<div style="font-family:Arial,sans-serif; padding:24px; color:#900;">An error occurred while saving the score: ' . htmlspecialchars($e->getMessage()) . '</div>';
    exit;
}
