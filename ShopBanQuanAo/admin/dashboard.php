<?php
require "../config/db.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/auth.php");
    exit;
}

$totalProducts = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalOrders   = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUsers    = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand">ADMIN PANEL</a>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
                <a href="products.php" class="btn btn-outline-light btn-sm">Sản phẩm</a>
                <a href="orders.php" class="btn btn-outline-light btn-sm">Đơn hàng</a>
                <a href="../auth/logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card text-bg-primary">
                    <div class="card-body">
                        <h5>Sản phẩm</h5>
                        <p><?= $totalProducts ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-success">
                    <div class="card-body">
                        <h5>Đơn hàng</h5>
                        <p><?= $totalOrders ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-warning">
                    <div class="card-body">
                        <h5>Người dùng</h5>
                        <p><?= $totalUsers ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>