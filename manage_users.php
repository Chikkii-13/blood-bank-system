<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("Location: loginpage.php");
    exit();
}

$conn = new mysqli("localhost","root","","bloodbank");

// Handle Add User
if(isset($_POST['add_user'])){
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, email, password) VALUES ('$username','$email','$password')");
    header("Location: manage_users.php");
    exit();
}

// Handle Delete User
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: manage_users.php");
    exit();
}

$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Manage Users</h2>

<!-- Add User Form -->
<form method="post" class="mb-4">
    <div class="row g-2">
        <div class="col"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
        <div class="col"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
        <div class="col"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
        <div class="col"><button type="submit" name="add_user" class="btn btn-success">Add User</button></div>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</body>
</html>
