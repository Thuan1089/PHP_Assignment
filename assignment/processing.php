<?php
// Chỉ 1 người dùng cho 1 phiên đăng nhập 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $productName = $_POST["pdctName"];
    $productPrice = $_POST["pdctPrice"];

    if (!isset($_SESSION['products'])) {
        $_SESSION['products'] = [];
    }

    array_push($_SESSION['products'], ['name' => $productName, 'price' => $productPrice]);

    header("Location: input_data.php");
    exit;
}
