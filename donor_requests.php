<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("Location: loginpage.php");
    exit();
}

$conn = new mysqli("localhost","root","","bloodbank");

// Handle Accept/Reject action
if(isset($_GET['action'], $_GET['id'])){
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if($action === 'accept'){
        $conn->query("UPDATE donor_requests SET status='accepted' WHERE id=$id");
    } elseif($action === 'reject'){
        $conn->query("UPDATE donor_requests SET status='rejected' WHERE id=$id");
    }
    header("Location: donor_requests.php");
    exit();
}

$result = $conn->query("
  SELECT dr.id, u.username, dr.blood_group, dr.status, dr.request_date 
  FROM donor_requests dr 
  JOIN users u ON dr.user_id = u.id 
  ORDER BY dr.request_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Donor Requests</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h2>Donor Requests</h2>
<table class="table table-bordered mt-3">
  <thead>
    <tr>
      <th>ID</th>
      <th>User</th>
      <th>Blood Group</th>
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
        <td><?= ucfirst($row['status']) ?></td>
        <td><?= $row['request_date'] ?></td>
        <td>
          <?php if($row['status']=='pending'){ ?>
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
