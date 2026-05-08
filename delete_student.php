<?php
include("db.php");
include("auth.php");

requireLogin();

if (!in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    die("Access denied.");
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die("Invalid ID.");
}

$stmt = mysqli_prepare($conn, "
    DELETE FROM students WHERE id = ?
");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: dashboard.php");
exit();
?>