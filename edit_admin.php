<?php
include("db.php");
include("auth.php");

requireLogin();
requireRole("super_admin");

$data = json_decode(file_get_contents("php://input"), true);

$id = filter_var($data['id'] ?? 0, FILTER_VALIDATE_INT);
$username = trim($data['username'] ?? '');

if (!$id || strlen($username) < 3) {
    exit("Invalid input");
}

$stmt = mysqli_prepare($conn, "
    UPDATE users 
    SET username = ?
    WHERE id = ?
    AND role_id = (SELECT id FROM roles WHERE name='admin')
");

mysqli_stmt_bind_param($stmt, "si", $username, $id);
mysqli_stmt_execute($stmt);

echo "success";
?>