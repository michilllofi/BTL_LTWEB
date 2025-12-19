<?php
require "../config/db.php";
$err=$success="";

if(isset($_POST['send'])){
    $username = $_POST['username'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if($user){
        $token = bin2hex(random_bytes(16));
        $conn->prepare("UPDATE users SET reset_token=? WHERE id=?")->execute([$token,$user['id']]);
        $link = "http://localhost/BTL_WEB/ShopBanQuanAo/auth/reset.php?token=$token";
        // Trong thực tế gửi email, ở đây demo:
        $success = "Link đặt lại mật khẩu: <a href='$link'>$link</a>";
    } else {
        $err="Không tìm thấy tài khoản";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Quên mật khẩu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5 col-md-5">
<div class="card p-4 shadow">
<h4>Quên mật khẩu</h4>
<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username" required>
<button name="send" class="btn btn-primary w-100">Gửi link</button>
</form>
<p class="text-danger mt-2"><?= $err ?></p>
<p class="text-success mt-2"><?= $success ?></p>
<a href="auth.php">Quay lại đăng nhập</a>
</div>
</body>
</html>
