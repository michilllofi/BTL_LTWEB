<?php
require "../config/db.php";
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/auth.php"); exit;
}
$products = $conn->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Quản lý sản phẩm</title>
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
<h3>Quản lý sản phẩm</h3>
<a href="product_add.php" class="btn btn-primary mb-3">➕ Thêm sản phẩm</a>

<table class="table table-bordered table-hover">
<tr class="table-dark">
<th>ID</th><th>Tên</th><th>Giá</th><th>Hành động</th>
</tr>
<?php foreach($products as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['name'] ?></td>
<td><?= number_format($p['price']) ?>đ</td>
<td>
<a href="product_edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
<a onclick="return confirm('Xóa sản phẩm?')" 
   href="product_delete.php?id=<?= $p['id'] ?>" 
   class="btn btn-danger btn-sm">Xóa</a>
</td>
</tr>
<?php endforeach ?>
</table>
</div>

</body>
</html>
