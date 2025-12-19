<?php
require "../config/db.php";
$order_id = $_GET['order_id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();
if (!$order) die("Đơn hàng không tồn tại");

$details = $conn->prepare("SELECT od.*, p.name FROM order_details od JOIN products p ON od.product_id=p.id WHERE order_id=?");
$details->execute([$order_id]);
$items = $details->fetchAll();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Đặt hàng thành công</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h3>Đặt hàng thành công!</h3>
    <p>Mã đơn hàng: <b>#<?= $order['id'] ?></b></p>
    <p>Ngày: <?= $order['created_at'] ?></p>

    <table class="table table-bordered">
        <tr class="table-dark">
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
        <?php
        $total = 0;
        foreach ($items as $item):
            $subtotal = $item['price'] * $item['qty'];
            $total += $subtotal;
        ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td><?= number_format($item['price']) ?>đ</td>
                <td><?= $item['qty'] ?></td>
                <td><?= number_format($subtotal) ?>đ</td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" class="text-end"><b>Tổng:</b></td>
            <td><b><?= number_format($total) ?>đ</b></td>
        </tr>
    </table>

    <a href="../index.php" class="btn btn-primary">Tiếp tục mua sắm</a>
</body>

</html>