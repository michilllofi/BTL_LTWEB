<?php
require "../config/db.php";
$err=$success="";
$token = $_GET['token'] ?? '';

if(!$token) die("Token không hợp lệ");

$stmt = $conn->prepare("SELECT * FROM users WHERE reset_token=?");
$stmt->execute([$token]);
$user = $stmt->fetch();
if(!$user) die("Token không hợp lệ hoặc đã hết hạn");

if(isset($_POST['reset'])){
    if($_POST['password'] !== $_POST['repassword']){
        $err = "Mật khẩu không khớp";
    } else {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $conn->prepare("UPDATE users SET password=?, reset_token=NULL WHERE id=?")
             ->execute([$hash, $user['id']]);
        $success="Đổi mật khẩu thành công, <a href='auth.php'>Đăng nhập</a>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Đặt lại mật khẩu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5 col-md-5">
<div class="card p-4 shadow">
<h4>Đặt lại mật khẩu</h4>
<form method="post">
<input type="password" class="form-control mb-2" name="password" placeholder="Mật khẩu mới" required>
<input type="password" class="form-control mb-2" name="repassword" placeholder="Nhập lại" required>
<button name="reset" class="btn btn-success w-100">Đặt lại</button>
</form>
<p class="text-danger mt-2"><?= $err ?></p>
<p class="text-success mt-2"><?= $success ?></p>
</div>
</body>
</html>
