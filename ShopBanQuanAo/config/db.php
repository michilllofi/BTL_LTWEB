<?php
session_start(); // dùng session cho giỏ hàng & auth

$host = "localhost";
$dbname = "shop_quanao";  // Tên database
$user = "root";            // Tên user MySQL
$pass = "";                // Mật khẩu MySQL

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    die("Kết nối thất bại: " . $e->getMessage());
}
