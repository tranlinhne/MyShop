<?php
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int)$_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if ($product) {
    $image_path = "../uploads/" . $product['image'];
    if (!empty($product['image']) && file_exists($image_path)) {
        unlink($image_path);
    }

    $conn->query("DELETE FROM products WHERE id = $id");
}

header("Location: products.php");
exit;