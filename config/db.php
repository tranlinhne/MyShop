<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "myshop_db";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Kết nối database thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>