<?php
session_start();
include 'config.php'; // Kết nối database

// Kiểm tra nếu form gửi lên
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Kiểm tra xem có dữ liệu không
    if (empty($username) || empty($password)) {
        header("Location: login.php?error=Vui lòng nhập đầy đủ thông tin");
        exit;
    }

    // Truy vấn tìm user trong bảng users
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Kiểm tra mật khẩu (ở đây dùng hash để an toàn hơn)
        if (password_verify($password, $row['password'])) {
            // Lưu session
            $_SESSION['user'] = [
                'id' => $row['id'],
                'username' => $row['username'],
                'fullname' => $row['fullname']
            ];
            header("Location: index.php");
            exit;
        } else {
            header("Location: login.php?error=Sai mật khẩu");
            exit;
        }
    } else {
        header("Location: login.php?error=Tài khoản không tồn tại");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>
