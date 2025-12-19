<?php
require "config/db.php";
if (!isset($_SESSION['user'])) {
    header("Location: auth/auth.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Đơn hàng của tôi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">
    <h3>Đơn hàng của tôi</h3>
    <?php if ($orders): ?>
        <table class="table table-bordered">
            <tr class="table-dark">
                <th>ID</th>
                <th>Tổng tiền</th>
                <th>Ngày</th>
                <th>Chi tiết</th>
            </tr>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o['id'] ?></td>
                    <td><?= number_format($o['total']) ?>đ</td>
                    <td><?= $o['created_at'] ?></td>
                    <td>
                        <?php
                        $stmtDetail = $conn->prepare("SELECT od.*, p.name FROM order_details od JOIN products p ON od.product_id=p.id WHERE order_id=?");
                        $stmtDetail->execute([$o['id']]);
                        $items = $stmtDetail->fetchAll();
                        foreach ($items as $item) {
                            echo $item['name'] . " x" . $item['qty'] . "<br>";
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Bạn chưa có đơn hàng nào.</p>
    <?php endif; ?>
    <a href="index.php" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
</body>

</html>