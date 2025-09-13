<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("Location: loginpage.php");
    exit();
}

$conn = new mysqli("localhost","root","","bloodbank");

// Handle Add Staff
if(isset($_POST['add_staff'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO staff (name, email, password) VALUES ('$name','$email','$password')");
    header("Location: manage_staff.php");
    exit();
}

// Handle Delete Staff
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM staff WHERE id=$id");
    header("Location: manage_staff.php");
    exit();
}

$result = $conn->query("SELECT * FROM staff ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Manage Staff</h2>

<!-- Add Staff Form -->
<form method="post" class="mb-4">
    <div class="row g-2">
        <div class="col"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
        <div class="col"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
        <div class="col"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
        <div class="col"><button type="submit" name="add_staff" class="btn btn-success">Add Staff</button></div>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this staff?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</body>
</html>
