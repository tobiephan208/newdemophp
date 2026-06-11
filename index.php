<?php
// Bắt đầu session để lưu trạng thái đăng nhập
session_start();

// Nếu người dùng đã đăng nhập rồi, tự động chuyển họ vào trang chủ (index.php)
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$error = ""; // Biến lưu thông báo lỗi nếu có

// Kiểm tra xem người dùng có bấm nút Đăng nhập (gửi form) chưa
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Tài khoản demo cố định (Tên: admin, Mật khẩu: 123456)
    if ($username === 'admin' && $password === '123456') {
        // Đăng nhập thành công: Lưu tên user vào session
        $_SESSION['user'] = $username;
        // Chuyển hướng sang trang chủ
        header("Location: index.php");
        exit();
    } else {
        $error = "Tài khoản hoặc mật khẩu không chính xác!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; }
        h2 { margin-top: 0; text-align: center; color: #333; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; font-size: 14px; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="login-box">
    <h2>ĐĂNG NHẬP</h2>
    
    <?php if (!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <input type="text" name="username" placeholder="Tên đăng nhập (admin)" required>
        <input type="password" name="password" placeholder="Mật khẩu (123456)" required>
        <button type="submit">Đăng nhập</button>
    </form>
</div>

</body>
</html>