<?php
include 'create_db.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php"); // Nếu chưa đăng nhập → quay lại trang login
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Trang chính</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

  <style>
    /* ===== NỀN & BỐ CỤC ===== */
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    body {
      display: flex;
      flex-direction: column;
      background: linear-gradient(135deg, #007bff, #00e1ff, #8a2be2);
      background-size: 400% 400%;
      animation: gradientBG 10s ease infinite;
      color: white;
      font-family: "Poppins", sans-serif;
    }
    @keyframes gradientBG {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    /* ===== NAVBAR ===== */
    .navbar {
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    /* ===== NỘI DUNG CHÀO MỪNG ===== */
    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .welcome-box {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 50px;
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }
    .welcome-box:hover {
      transform: scale(1.03);
    }
    .welcome-text {
      font-size: 2rem;
      font-weight: bold;
      letter-spacing: 1px;
      animation: fadeInUp 2s ease;
    }
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .username {
      color: #ffeb3b;
    }

    /* ===== FOOTER ===== */
    footer {
      text-align: center;
      padding: 10px;
      background-color: rgba(0,0,0,0.3);
      color: white;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid mx-3">
      <a class="navbar-brand fw-bold" href="#">🎓 Student Manager</a>

      <div class="collapse navbar-collapse">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item mx-3"><a class="nav-link text-white" href="students.php">Quản lý sinh viên</a></li>
          <li class="nav-item mx-3"><a class="nav-link text-white" href="scores.php">Quản lý điểm</a></li>
          <li class="nav-item mx-3"><a class="nav-link text-white" href="subjects.php">Quản lý môn học</a></li>
        </ul>

        <div class="text-white">
          Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['fullname']) ?></strong> |
          <a href="logout.php" class="text-white text-decoration-underline">Đăng xuất</a>
        </div>
      </div>
    </div>
  </nav>

  <main>
    <div class="welcome-box">
      <h1 class="welcome-text">Chào mừng bạn đến với phần mềm <br> <span class="username">Quản lý Sinh viên</span> 🎓</h1>
      <p class="mt-3">Chúc bạn một ngày làm việc hiệu quả và vui vẻ!</p>
    </div>
  </main>

  <footer>
    &copy; 2025 - Student Manager
  </footer>
</body>
</html>
