<?php
session_start();
include ("database.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);//thực thi câu lệnh
    $result = mysqli_stmt_get_result($stmt);// lấy kết quả trả về sau khi thực thi
    //So sánh mật khẩu nhập vào với mật khẩu đã mã hóa trong database
    if ($row = mysqli_fetch_assoc($result)) { //lấy 1 dòng dữ liệu từ kết quả truy vấn SQL ($result) và gán vào biến $row
        if (password_verify($password, $row["password"])) {
            $_SESSION["user"] = $row["username"];//// Lưu tên người dùng vào session
            $_SESSION["role"] = $row["role"];//Lưu quyền người dùng (nếu có) vào session
            echo "Đăng nhập thành công!";
        } else {
            echo "Sai mật khẩu!";
        }
    } else {
        echo "Tài khoản không tồn tại!";
    }
}
?>


