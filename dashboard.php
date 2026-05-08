<?php
include("db.php");
include("auth.php");

requireLogin();

$isAdmin = in_array($_SESSION['role'], ['admin', 'super_admin']);

// FIXED: Proper join for course table (normalized DB)
$result = mysqli_query($conn, "
    SELECT 
        students.id,
        students.student_id,
        students.fullname,
        students.email,
        courses.code AS course
    FROM students
    LEFT JOIN courses
        ON students.course_id = courses.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="navbar">
    <div><strong>Student Management</strong></div>

    <div>
        Welcome <?php echo htmlspecialchars($_SESSION['user']); ?>

        <?php if ($isAdmin): ?>
            <a href="add_student.php">Add Student</a>
        <?php endif; ?>

        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="dashboard">

<input type="text" id="search" placeholder="Search students..." onkeyup="searchTable()">

<table id="studentTable">
<tr>
    <th>ID</th>
    <th>Student ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['student_id']) ?></td>
    <td><?= htmlspecialchars($row['fullname']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['course']) ?></td>

    <td>
        <?php if ($isAdmin): ?>
            <button class="edit-btn" onclick="editStudent(
                '<?= $row['id'] ?>',
                '<?= $row['student_id'] ?>',
                '<?= $row['fullname'] ?>',
                '<?= $row['email'] ?>',
                '<?= $row['course'] ?>'
            )">Edit</button>

            <button class="delete-btn" onclick="deleteStudent(<?= $row['id'] ?>)">Delete</button>
        <?php else: ?>
            <span>View Only</span>
        <?php endif; ?>
    </td>
</tr>
<?php endwhile; ?>
</table>

</div>

<script>
function searchTable() {
    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("#studentTable tr");

    rows.forEach((row, index) => {
        if (index === 0) return;
        row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
    });
}

function deleteStudent(id){
    Swal.fire({
        title: "Delete student?",
        icon: "warning",
        showCancelButton: true
    }).then(res=>{
        if(res.isConfirmed){
            window.location = "delete_student.php?id=" + id;
        }
    });
}

function editStudent(id, sid, name, email, course){
    Swal.fire({
        title: "Edit Student",
        html:
        `<input id="sid" class="swal2-input" value="${sid}">
         <input id="name" class="swal2-input" value="${name}">
         <input id="email" class="swal2-input" value="${email}">
         <input id="course" class="swal2-input" value="${course}">`,
        confirmButtonText: "Save",
        preConfirm: () => {
            return fetch("edit_student.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({
                    id: id,
                    student_id: document.getElementById("sid").value,
                    fullname: document.getElementById("name").value,
                    email: document.getElementById("email").value,
                    course: document.getElementById("course").value
                })
            })
            .then(r => r.text())
            .then(res => {
                if (res === "success") {
                    Swal.fire("Updated!", "", "success").then(() => location.reload());
                } else {
                    Swal.fire("Error", res, "error");
                }
            });
        }
    });
}
</script>

</body>
</html>