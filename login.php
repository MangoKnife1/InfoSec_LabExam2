<?php
// ============================================================
// SECURED: login.php
// ============================================================

include("db.php");
include("auth.php");

// Redirect already-logged-in users
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {

    // ========================================================
    // CSRF Verification
    // ========================================================
    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {

        $error = "Invalid request.";

    } else {

        // ====================================================
        // Validate Input
        // ====================================================
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Input limits
        if (strlen($username) < 3 || strlen($username) > 100) {

            $error = "Invalid credentials";

        } elseif (empty($password) || strlen($password) > 255) {

            $error = "Invalid credentials";

        } else {

            // =================================================
            // SECURED QUERY WITH ROLE JOIN
            // =================================================
            $sql = "
                SELECT 
                    users.id,
                    users.username,
                    users.password,
                    roles.name AS role
                FROM users
                INNER JOIN roles
                    ON users.role_id = roles.id
                WHERE users.username = ?
                LIMIT 1
            ";

            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt) {

                mysqli_stmt_bind_param($stmt, "s", $username);

                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);

                // =============================================
                // Check User
                // =============================================
                if ($user = mysqli_fetch_assoc($result)) {

                    // Verify hashed password
                    if (password_verify($password, $user['password'])) {

                        // Regenerate session ID
                        session_regenerate_id(true);

                        // Store session data
                        $_SESSION['user_id']    = $user['id'];
                        $_SESSION['user']       = $user['username'];
                        $_SESSION['role']       = $user['role'];
                        $_SESSION['created_at'] = time();

                        // =====================================
                        // Redirect by role
                        // =====================================
                        if ($user['role'] === "super_admin") {

                            header("Location: super_admin_dashboard.php");

                        } else {

                            header("Location: dashboard.php");
                        }

                        exit();
                    }
                }

                // Same message for security
                $error = "Invalid credentials";

                mysqli_stmt_close($stmt);

            } else {

                $error = "Database error.";
            }
        }
    }
}

// Generate CSRF token
$csrf = generateCSRF();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Login</title>

    <link rel="stylesheet" href="style.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<div class="container">

    <h2>Admin Login</h2>

    <form method="POST">

        <!-- CSRF TOKEN -->
        <input 
            type="hidden" 
            name="csrf_token" 
            value="<?php echo e($csrf); ?>"
        >

        <!-- Username -->
        <input 
            type="text"
            name="username"
            placeholder="Enter Username"
            required
            maxlength="100"
            autocomplete="username"
        >

        <!-- Password -->
        <input 
            type="password"
            name="password"
            placeholder="Enter Password"
            required
            maxlength="255"
            autocomplete="current-password"
        >

        <!-- Login Button -->
        <button class="main-btn" name="login">
            Login
        </button>

    </form>

</div>

<?php if ($error !== ""): ?>

<script>
Swal.fire({
    icon: 'error',
    title: 'Login Failed',
    text: '<?php echo e($error); ?>'
});
</script>

<?php endif; ?>

</body>
</html>