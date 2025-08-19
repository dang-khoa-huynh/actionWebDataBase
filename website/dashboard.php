<?php
session_start();

if (!isset($_SESSION["username"])) {
    // Nếu chưa đăng nhập thì chuyển về trang login
    header("Location: index.html");
    exit();
}
?>

<h2>Chào mừng, <?php echo $_SESSION["username"]; ?>!</h2>
<a href="logout.php">Đăng xuất</a>
