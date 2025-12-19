<?php
require "config/db.php";
$q = $_GET['q'] ?? '';
$products = [];
if ($q) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$q%"]);
    $products = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tìm kiếm: <?= htmlspecialchars($q) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <h4>Kết quả tìm kiếm: "<?= htmlspecialchars($q) ?>"</h4>
        <div class="row mt-3">
            <?php if ($products): ?>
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
            <?php else: ?>
                <p>Không tìm thấy sản phẩm nào.</p>
            <?php endif; ?>
        </div>
        <a href="index.php" class="btn btn-secondary mt-3">Quay lại trang chủ</a>
    </div>
</body>

</html>