<?php
require "../config/db.php";
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    header("Location: ../auth/auth.php"); exit;
}

$id = $_GET['id'];
$conn->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
header("Location: products.php");
