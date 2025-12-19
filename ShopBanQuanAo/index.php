<?php
require "config/db.php";

$products = $conn->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Shop Quần Áo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">SHOP</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a href="cart/cart.php" class="nav-link">Giỏ hàng</a></li>
                    <li class="nav-item"><a href="orders.php" class="nav-link">Đơn hàng</a></li>
                </ul>
                <form class="d-flex" action="search.php" method="get">
                    <input class="form-control me-2" name="q" placeholder="Tìm kiếm sản phẩm">
                    <button class="btn btn-outline-light">Tìm</button>
                </form>
                <?php if (isset($_SESSION['user'])): ?>
                    <span class="text-light ms-3">Hi, <?= $_SESSION['user']['username'] ?></span>
                    <a href="auth/logout.php" class="btn btn-danger ms-2">Logout</a>
                <?php else: ?>
                    <a href="auth/auth.php" class="btn btn-primary ms-3">Login/Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4 row">
        <?php foreach ($products as $p): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="<?= $p['image'] ?>" class="card-img-top" style="height:200px;object-fit:cover">
                    <div class="card-body">
                        <h5 class="card-title"><?= $p['name'] ?></h5>
                        <p class="card-text"><?= number_format($p['price']) ?>đ</p>
                        <a href="cart/cart.php?add=<?= $p['id'] ?>" class="btn btn-success w-100">Thêm vào giỏ</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>

</html>