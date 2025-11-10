<?php
include __DIR__ . '/config.php'; // chứa kết nối $conn

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $fullname = trim($_POST['fullname']);

    if (empty($username) || empty($password)) {
        header("Location: registry.php?error=Vui lòng nhập đầy đủ thông tin");
        exit;
    }

    // Kiểm tra trùng username
    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        header("Location: registry.php?error=Tên tài khoản đã tồn tại");
        exit;
    }

    // Mã hóa mật khẩu
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    // Thêm người dùng mới
    $stmt = $conn->prepare("INSERT INTO users (username, password, fullname) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed, $fullname);

    if ($stmt->execute()) {
        header("Location: registry.php?success=Đăng ký thành công! Hãy đăng nhập.");
    } else {
        header("Location: registry.php?error=Lỗi khi tạo tài khoản");
    }

    $stmt->close();
    $conn->close();
}
?>
