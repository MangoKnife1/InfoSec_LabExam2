<?php
include("db.php");

// Users to insert
$users = [
    [
        "username" => "superadmin",
        "password" => "super123",
        "role" => "super_admin"
    ],
    [
        "username" => "admin",
        "password" => "admin123",
        "role" => "admin"
    ]
];

foreach($users as $user){

    $username = $user['username'];
    $password = password_hash($user['password'], PASSWORD_DEFAULT);
    $role = $user['role'];

    // Check if already exists
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username=?");
    mysqli_stmt_bind_param($check, "s", $username);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if(mysqli_stmt_num_rows($check) > 0){
        echo "User '$username' already exists<br>";
        continue;
    }

    // Insert user
    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);

    if(mysqli_stmt_execute($stmt)){
        echo "Inserted $role: $username <br>";
    } else {
        echo "Error inserting $username <br>";
    }
}

echo "<br>Done.";
?>