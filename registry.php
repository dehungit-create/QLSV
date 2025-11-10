<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng ký tài khoản</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light" style="background: linear-gradient(135deg, #0066ff, #00ccff);  min-height: 100vh;">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">🎓 Students Manager</a>
    </div>
  </nav>
  <div class="container d-flex justify-content-center align-items-center" style="height: calc(100vh - 120px);">
    <div class="card p-4 shadow" style="width: 400px;">
      <h4 class="text-center mb-4">Đăng ký tài khoản</h4>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
      <?php elseif (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
      <?php endif; ?>

      <form action="process_registry.php" method="post">
        <div class="mb-3">
          <label class="form-label">Tên tài khoản</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Mật khẩu</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Họ và tên</label>
          <input type="text" name="fullname" class="form-control">
        </div>
        <button type="submit" class="btn btn-success w-100">Đăng ký</button>
      </form>

      <div class="text-center mt-3">
        <small>Đã có tài khoản?</small>
        <a href="login.php" class="text-primary text-decoration-none">Đăng nhập</a>
      </div>
    </div>
  </div>
          <?php require 'footer.php' ?>
</body>
</html>
