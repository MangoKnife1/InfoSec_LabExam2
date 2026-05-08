<?php
// SECURED: edit_student.php
include("db.php");
include("auth.php");

requireLogin();

// Only admin/super_admin may edit
if (!in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    http_response_code(403);
    echo "Access denied.";
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

// CSRF check
if (!verifyCSRF($data['csrf_token'] ?? '')) {
    http_response_code(403);
    echo "Invalid CSRF token.";
    exit();
}

// Validate input
$id         = filter_var($data['id'] ?? 0, FILTER_VALIDATE_INT);
$student_id = trim($data['student_id'] ?? '');
$fullname   = trim($data['fullname'] ?? '');
$email      = trim($data['email'] ?? '');
$course     = trim($data['course'] ?? ''); // course CODE from UI

if (!$id || $id <= 0) {
    echo "Invalid ID.";
    exit();
}

if (empty($student_id) || strlen($student_id) > 50) {
    echo "Invalid student ID.";
    exit();
}

if (empty($fullname) || strlen($fullname) > 100) {
    echo "Invalid name.";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email.";
    exit();
}

if (empty($course) || strlen($course) > 100) {
    echo "Invalid course.";
    exit();
}

/*
    FIX: Convert course CODE -> course_id
*/
$courseStmt = mysqli_prepare($conn, "SELECT id FROM courses WHERE code = ? LIMIT 1");
mysqli_stmt_bind_param($courseStmt, "s", $course);
mysqli_stmt_execute($courseStmt);
$courseResult = mysqli_stmt_get_result($courseStmt);
$courseRow = mysqli_fetch_assoc($courseResult);

if (!$courseRow) {
    echo "Invalid course selected.";
    exit();
}

$course_id = $courseRow['id'];

/*
    UPDATE using correct schema
*/
$stmt = mysqli_prepare($conn, "
    UPDATE students 
    SET student_id = ?, fullname = ?, email = ?, course_id = ?
    WHERE id = ?
");

mysqli_stmt_bind_param(
    $stmt,
    "sssii",
    $student_id,
    $fullname,
    $email,
    $course_id,
    $id
);

if (mysqli_stmt_execute($stmt)) {
    echo "success";
} else {
    echo "error";
}
?>