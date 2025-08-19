<?php
session_start();
include("dashboard.php");

// Kiểm tra đã đăng nhập chưa
if (!isset($_SESSION["Quyen"]) || $_SESSION["Quyen"] !== "admin") {
    die("Bạn không có quyền truy cập!");
}

echo "Chào admin " . htmlspecialchars($_SESSION["user"]);
?>
