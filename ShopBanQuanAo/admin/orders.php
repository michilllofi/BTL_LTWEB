<?php
require "../config/db.php";
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/auth.php"); exit;
}

$orders = $conn->query(
    "SELECT o.*, u.username 
     FROM orders o 
     JOIN users u ON o.user_id = u.id
     ORDER BY o.id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Quản lý đơn hàng</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand">ADMIN</a>
<a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
</div>
</nav>

<div class="container mt-4">
<h3>Danh sách đơn hàng</h3>
<table class="table table-bordered">
<tr class="table-dark">
<th>ID</th><th>Khách hàng</th><th>Tổng tiền</th><th>Ngày</th>
</tr>
<?php foreach($orders as $o): ?>
<tr>
<td>#<?= $o['id'] ?></td>
<td><?= $o['username'] ?></td>
<td><?= number_format($o['total']) ?>đ</td>
<td><?= $o['created_at'] ?></td>
</tr>
<?php endforeach ?>
</table>
</div>

</body>
</html>
