<?php
include("db.php");
include("auth.php");

requireLogin();
requireRole("super_admin");

$message = "";

if (isset($_POST['add'])) {

    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || strlen($username) < 3 || strlen($username) > 100) {
        $message = "Username must be 3–100 characters.";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $message = "Username may only contain letters, numbers, and underscores.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {

        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($check, "s", $username);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $message = "Username already exists.";
        } else {

            $hashed = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

            // GET ROLE ID (FIXED)
            $roleQuery = mysqli_query($conn, "SELECT id FROM roles WHERE name='admin' LIMIT 1");
            $roleData = mysqli_fetch_assoc($roleQuery);

            if (!$roleData) {
                $message = "Role not found.";
            } else {

                $role_id = $roleData['id'];

                $stmt = mysqli_prepare($conn, "
                    INSERT INTO users (username, password, role_id)
                    VALUES (?, ?, ?)
                ");

                mysqli_stmt_bind_param($stmt, "ssi", $username, $hashed, $role_id);

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: super_admin_dashboard.php");
                    exit();
                } else {
                    $message = "Error adding admin.";
                }
            }
        }
    }
}

$csrf = generateCSRF();
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Admin</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="container">
<h2>Add Admin</h2>

<form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<button class="main-btn" name="add">Create Admin</button>

</form>

<a href="super_admin_dashboard.php">Back</a>

</div>

<?php if ($message): ?>
<script>
Swal.fire({
    icon: "error",
    title: "Error",
    text: "<?= e($message) ?>"
});
</script>
<?php endif; ?>

</body>
</html>