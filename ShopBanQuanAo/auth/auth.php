<?php
require "../config/db.php";
$err = $success = "";

if(isset($_POST['login'])){
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();
    if($user && password_verify($_POST['password'],$user['password'])){
        $_SESSION['user'] = $user;
        header("Location: ../index.php");
        exit;
    } else {
        $err = "Sai tài khoản hoặc mật khẩu";
    }
}

if(isset($_POST['register'])){
    if($_POST['password'] !== $_POST['repassword']){
        $err = "Mật khẩu không khớp";
    } else {
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        try {
            $conn->prepare("INSERT INTO users(username,password) VALUES(?,?)")
                 ->execute([$_POST['username'],$hash]);
            $success = "Đăng ký thành công, bạn có thể đăng nhập";
        } catch(Exception $e){
            $err = "Tên tài khoản đã tồn tại";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Auth</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-5">
<div class="card p-4 shadow">

<ul class="nav nav-tabs">
<li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#login">Login</a></li>
<li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#register">Register</a></li>
</ul>

<div class="tab-content mt-3">

<div id="login" class="tab-pane fade show active">
<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username" required>
<input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
<button name="login" class="btn btn-primary w-100">Login</button>
<a href="forgot.php">Quên mật khẩu?</a>
</form>
</div>

<div id="register" class="tab-pane fade">
<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username" required>
<input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
<input type="password" class="form-control mb-2" name="repassword" placeholder="Nhập lại password" required>
<button name="register" class="btn btn-success w-100">Register</button>
</form>
</div>

</div>

<p class="text-danger mt-2"><?= $err ?></p>
<p class="text-success mt-2"><?= $success ?></p>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
