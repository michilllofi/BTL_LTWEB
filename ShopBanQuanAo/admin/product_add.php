<?php
require "../config/db.php";
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/auth.php"); exit;
}

if(isset($_POST['add'])){
    $stmt = $conn->prepare(
        "INSERT INTO products(name,price,image,description) VALUES(?,?,?,?)"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['price'],
        $_POST['image'],
        $_POST['description']
    ]);
    header("Location: products.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Thêm sản phẩm</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Thêm sản phẩm</h3>
<form method="post">
<input class="form-control mb-2" name="name" placeholder="Tên sản phẩm" required>
<input class="form-control mb-2" name="price" placeholder="Giá" required>
<input class="form-control mb-2" name="image" placeholder="Link ảnh">
<textarea class="form-control mb-2" name="description" placeholder="Mô tả"></textarea>
<button name="add" class="btn btn-success">Lưu</button>
<a href="products.php" class="btn btn-secondary">Quay lại</a>
</form>

</body>
</html>
