<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("Location: loginpage.php");
    exit();
}

$conn = new mysqli("localhost","root","","bloodbank");

// Handle Accept/Reject actions
if(isset($_GET['action'], $_GET['id'])){
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if($action === 'accept'){
        $conn->query("UPDATE blood_requests SET status='accepted' WHERE id=$id");
    } elseif($action === 'reject'){
        $conn->query("UPDATE blood_requests SET status='rejected' WHERE id=$id");
    }

    header("Location: blood_requests.php");
    exit();
}

// Fetch all blood requests
$result = $conn->query("
    SELECT br.id, u.username, br.blood_group, br.units_required, br.status, br.request_date 
    FROM blood_requests br 
    JOIN users u ON br.user_id = u.id
    ORDER BY br.request_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blood Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<h2>Blood Requests</h2>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['username'] ?></td>
                <td><?= $row['blood_group'] ?></td>
                <td><?= $row['units_required'] ?></td>
                <td><?= ucfirst($row['status']) ?></td>
                <td><?= $row['request_date'] ?></td>
                <td>
                    <?php if($row['status'] == 'pending'){ ?>
                        <a href="?action=accept&id=<?= $row['id'] ?>" class="btn btn-success btn-sm">Accept</a>
                        <a href="?action=reject&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Reject</a>
                    <?php } else { ?>
                        <span class="badge bg-info"><?= ucfirst($row['status']) ?></span>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
</body>
</html>
