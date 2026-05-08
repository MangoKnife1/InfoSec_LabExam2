<?php
include("db.php");
include("auth.php");

requireLogin();

if (!in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    die("Access denied.");
}

$errors = [];

$courses = mysqli_query($conn, "SELECT * FROM courses");

if (isset($_POST['add'])) {

    if (!verifyCSRF($_POST['csrf_token'] ?? '')) {
        die("Invalid request.");
    }

    $student_id = trim($_POST['student_id']);
    $fullname   = trim($_POST['fullname']);
    $email      = trim($_POST['email']);
    $course_id  = (int)$_POST['course_id'];

    if (!$course_id) {
        $errors[] = "Invalid course";
    }

    if (empty($errors)) {

        $stmt = mysqli_prepare($conn, "
            INSERT INTO students (student_id, fullname, email, course_id)
            VALUES (?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param($stmt, "sssi",
            $student_id, $fullname, $email, $course_id
        );

        mysqli_stmt_execute($stmt);

        header("Location: dashboard.php");
        exit();
    }
}

$csrf = generateCSRF();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>

<div class="container">
<h2>Add Student</h2>

<form method="POST">

<input type="hidden" name="csrf_token" value="<?php echo e($csrf); ?>">

<input type="text" name="student_id" placeholder="Student ID">
<input type="text" name="fullname" placeholder="Full Name">
<input type="email" name="email" placeholder="Email">

<select name="course_id">
    <?php while($c = mysqli_fetch_assoc($courses)): ?>
        <option value="<?= $c['id'] ?>"><?= $c['code'] ?></option>
    <?php endwhile; ?>
</select>

<button name="add">Add</button>

</form>

</div>

</body>
</html>