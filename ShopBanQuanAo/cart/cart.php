<?php
require "../config/db.php";

// Thêm sản phẩm vào giỏ
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    header("Location: cart.php");
    exit;
}

// Xóa sản phẩm
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Cập nhật số lượng
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: cart.php");
    exit;
}

// Lấy thông tin sản phẩm
$cartItems = [];
$total = 0;
if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
    $cartItems = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Giỏ hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h3>Giỏ hàng</h3>
    <form method="post">
        <table class="table table-bordered">
            <tr class="table-dark">
                <th>Tên</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Hành động</th>
            </tr>
            <?php foreach ($cartItems as $item):
                $qty = $_SESSION['cart'][$item['id']];
                $subtotal = $item['price'] * $qty;
                $total += $subtotal;
            ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td><?= number_format($item['price']) ?>đ</td>
                    <td><input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $qty ?>" class="form-control" style="width:80px"></td>
                    <td><?= number_format($subtotal) ?>đ</td>
                    <td><a href="cart.php?remove=<?= $item['id'] ?>" class="btn btn-danger btn-sm">Xóa</a></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" class="text-end"><b>Tổng:</b></td>
                <td colspan="2"><b><?= number_format($total) ?>đ</b></td>
            </tr>
        </table>
        <button name="update" class="btn btn-primary">Cập nhật</button>
        <a href="checkout.php" class="btn btn-success">Thanh toán</a>
    </form>

    <a href="../index.php" class="btn btn-secondary mt-3">Tiếp tục mua sắm</a>
</body>

</html>