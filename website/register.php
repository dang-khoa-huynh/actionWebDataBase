<?php
include("database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Mã hóa password
    $email    = trim($_POST["email"]);
    $phone    = trim($_POST["phone"]);

    $sql = "INSERT INTO users (username, password, email, phone) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $username, $password, $email, $phone);

    if (mysqli_stmt_execute($stmt)) {
    // Chuyển hướng sang trang login
    header("Location: login.php");
    exit;
    }
}
?>
