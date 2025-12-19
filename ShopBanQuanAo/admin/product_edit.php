<?php
require "../config/db.php";
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/auth.php"); exit;
}

$id = $_GET['id'];
$product = $conn->prepare("SELECT * FROM products WHERE id=?");
$product->execute([$id]);
$p = $product->fetch();

if(isset($_POST['update'])){
    $stmt = $conn->prepare(
        "UPDATE products SET name=?,price=?,image=?,description=? WHERE id=?"
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['price'],
        $_POST['image'],
        $_POST['description'],
        $id
    ]);
    header("Location: products.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Sửa sản phẩm</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>Sửa sản phẩm</h3>
<form method="post">
<input class="form-control mb-2" name="name" value="<?= $p['name'] ?>" required>
<input class="form-control mb-2" name="price" value="<?= $p['price'] ?>" required>
<input class="form-control mb-2" name="image" value="<?= $p['image'] ?>">
<textarea class="form-control mb-2" name="description"><?= $p['description'] ?></textarea>
<button name="update" class="btn btn-warning">Cập nhật</button>
<a href="products.php" class="btn btn-secondary">Quay lại</a>
</form>

</body>
</html>
