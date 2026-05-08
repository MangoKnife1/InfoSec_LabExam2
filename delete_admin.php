<?php
include("db.php");
include("auth.php");

requireLogin();
requireRole("super_admin");

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("Invalid ID.");
}

if ($id == $_SESSION['user_id']) {
    die("You cannot delete yourself.");
}

$stmt = mysqli_prepare($conn, "
    DELETE FROM users 
    WHERE id = ? 
    AND role_id = (SELECT id FROM roles WHERE name='admin')
");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: super_admin_dashboard.php");
exit();
?>