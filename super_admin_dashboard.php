<?php
include("db.php");
include("auth.php");

requireLogin();
requireRole("super_admin");

$result = mysqli_query($conn, "
    SELECT 
        users.id,
        users.username,
        roles.name AS role
    FROM users
    INNER JOIN roles
        ON users.role_id = roles.id
    WHERE roles.name = 'admin'
");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="navbar">
    <div><strong>Super Admin</strong></div>
    <div>
        <?php echo htmlspecialchars($_SESSION['user']); ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="dashboard">

<h2>Admin Management</h2>

<!-- ADD BUTTON -->
<a href="add_admin.php">
    <button class="main-btn">Add Admin</button>
</a>

<table>
<tr>
<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?= htmlspecialchars($row['id']) ?></td>
<td><?= htmlspecialchars($row['username']) ?></td>
<td><?= htmlspecialchars($row['role']) ?></td>
<td>
    <button onclick="editAdmin(<?= $row['id'] ?>,'<?= $row['username'] ?>')" class="edit-btn">Edit</button>
    <button onclick="deleteAdmin(<?= $row['id'] ?>)" class="delete-btn">Delete</button>
</td>
</tr>
<?php endwhile; ?>

</table>

</div>

<script>
function deleteAdmin(id){
    Swal.fire({
        title: "Delete admin?",
        icon: "warning",
        showCancelButton: true
    }).then(res=>{
        if(res.isConfirmed){
            window.location="delete_admin.php?id="+id;
        }
    });
}

function editAdmin(id, username){
    Swal.fire({
        title: "Edit Admin",
        input: "text",
        inputValue: username,
        showCancelButton: true
    }).then(res=>{
        if(res.isConfirmed){
            fetch("edit_admin.php",{
                method:"POST",
                headers:{'Content-Type':'application/json'},
                body: JSON.stringify({id:id, username:res.value})
            }).then(()=>location.reload());
        }
    });
}
</script>

</body>
</html>