<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập & Đăng ký</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            width: 350px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="password"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 10px;
            margin: 6px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .toggle {
            margin-top: 15px;
            text-align: center;
            color: #007bff;
            cursor: pointer;
        }

        .toggle:hover {
            text-decoration: underline;
        }

        /* ẩn input khi cần */
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 id="form-title">Đăng ký</h2>

        <!-- Form -->
        <form id="userForm" action="register.php" method="POST">
            <label for="username">Tên đăng nhập:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="password" required>

            <!-- Email -->
            <div id="emailGroup">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <!-- Phone -->
            <div id="phoneGroup">
                <label for="phone">Số điện thoại:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <button type="submit" id="submitBtn">Đăng ký</button>
        </form>

        <!-- Chuyển đổi giữa đăng nhập/đăng ký -->
        <div class="toggle" onclick="toggleForm()">Bạn đã có tài khoản? Đăng nhập</div>
    </div>

    <script>
        let isLogin = false;

        function toggleForm() {
            isLogin = !isLogin;

            const form = document.getElementById("userForm");
            const title = document.getElementById("form-title");
            const submitBtn = document.getElementById("submitBtn");
            const toggle = document.querySelector(".toggle");
            const emailGroup = document.getElementById("emailGroup");
            const phoneGroup = document.getElementById("phoneGroup");

            if (isLogin) {
                form.action = "login.php";
                title.innerText = "Đăng nhập";
                submitBtn.innerText = "Đăng nhập";
                toggle.innerText = "Chưa có tài khoản? Đăng ký";
                emailGroup.classList.add("hidden");
                phoneGroup.classList.add("hidden");
                document.getElementById("email").required = false;
                document.getElementById("phone").required = false;
            } else {
                form.action = "register.php";
                title.innerText = "Đăng ký";
                submitBtn.innerText = "Đăng ký";
                toggle.innerText = "Bạn đã có tài khoản? Đăng nhập";
                emailGroup.classList.remove("hidden");
                phoneGroup.classList.remove("hidden");
                document.getElementById("email").required = true;
                document.getElementById("phone").required = true;
            }
        }

        // Kiểm tra trước khi gửi
        document.getElementById("userForm").addEventListener("submit", function(e) {
            const username = document.getElementById("username").value.trim();
            const password = document.getElementById("password").value.trim();

            if (username.length < 4) {
                alert("Tên đăng nhập phải có ít nhất 4 ký tự.");
                e.preventDefault();
            }

            if (password.length < 6) {
                alert("Mật khẩu phải có ít nhất 6 ký tự.");
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
