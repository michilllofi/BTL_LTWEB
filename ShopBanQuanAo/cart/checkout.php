<?php
require "../config/db.php";
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/auth.php");
    exit;
}

$cartItems = [];
$total = 0;
if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $cartItems = $stmt->fetchAll();
    foreach ($cartItems as $item) {
        $total += $item['price'] * $_SESSION['cart'][$item['id']];
    }
} else {
    header("Location: cart.php");
    exit;
}

if (isset($_POST['checkout'])) {
    // Tạo đơn hàng
    $stmt = $conn->prepare("INSERT INTO orders(user_id,total,created_at) VALUES(?,?,NOW())");
    $stmt->execute([$_SESSION['user']['id'], $total]);
    $order_id = $conn->lastInsertId();

    // Thêm chi tiết đơn hàng
    $stmtDetail = $conn->prepare("INSERT INTO order_details(order_id,product_id,qty,price) VALUES(?,?,?,?)");
    foreach ($cartItems as $item) {
        $qty = $_SESSION['cart'][$item['id']];
        $stmtDetail->execute([$order_id, $item['id'], $qty, $item['price']]);
    }

    // Xóa giỏ hàng
    unset($_SESSION['cart']);
    header("Location: order_success.php?order_id=$order_id");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h3>Thanh toán</h3>
    <table class="table table-bordered">
        <tr class="table-dark">
            <th>Tên</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
        <?php foreach ($cartItems as $item):
            $qty = $_SESSION['cart'][$item['id']];
            $subtotal = $item['price'] * $qty;
        ?>
            <tr>
                <td><?= $item['name'] ?></td>
                <td><?= number_format($item['price']) ?>đ</td>
                <td><?= $qty ?></td>
                <td><?= number_format($subtotal) ?>đ</td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" class="text-end"><b>Tổng:</b></td>
            <td><b><?= number_format($total) ?>đ</b></td>
        </tr>
    </table>

    <form method="post">
        <button name="checkout" class="btn btn-success">Xác nhận thanh toán</button>
    </form>

    <a href="cart.php" class="btn btn-secondary mt-3">Quay lại giỏ hàng</a>
</body>

</html>