<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// Xử lý tìm kiếm
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

// Lấy danh sách sinh viên theo từ khóa tìm kiếm
$sql = "SELECT * FROM students";
if ($keyword != '') {
    $keywordLike = "%{$keyword}%";
    $stmt = $conn->prepare("$sql WHERE st_name LIKE ? OR st_id LIKE ? OR st_class LIKE ?");
    $stmt->bind_param("sss", $keywordLike, $keywordLike, $keywordLike);
} else {
    $stmt = $conn->prepare($sql);
}
$stmt->execute();
$result = $stmt->get_result();
$students = $result->fetch_all(MYSQLI_ASSOC);

// Xử lý thêm sinh viên mới
if (isset($_POST['add_student'])) {
    $st_id = strtoupper(trim($_POST['st_id']));
    $st_name = mb_strtoupper(trim($_POST['st_name']));
    $st_class = mb_strtoupper(trim($_POST['st_class']));
    $st_gender = $_POST['st_gender'];
    $st_date = $_POST['st_date'];
    $st_address = ucwords(trim($_POST['st_address']));

    $insert = $conn->prepare("
        INSERT INTO students (st_id, st_name, st_class, st_gender, st_date, st_address)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $insert->bind_param("ssssss", $st_id, $st_name, $st_class, $st_gender, $st_date, $st_address);

    if ($insert->execute()) {
        echo "<script>
                alert('Thêm sinh viên thành công!');
                window.location.href = 'students.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Không thể thêm sinh viên!: " . addslashes($insert->error) . "');
                window.history.back();
              </script>";
    }
}

// Xóa sinh viên
if (isset($_GET['delete_st'])) {
    $id = intval($_GET['delete_st']);
    $del = $conn->prepare("delete from students where id = ?");
    $del->bind_param("i", $id);

    if ($del->execute()) {
        echo "<script>alert('Đã xóa sinh viên thành công!'); window.location='students.php';</script>";
        exit;
    };
}

// Cập nhật sinh viên
if (isset($_POST['update_student'])) {
    $id = $_POST['id'];
    $st_id = strtoupper(trim($_POST['st_id']));
    $st_name = mb_strtoupper(trim($_POST['st_name']));
    $st_class = mb_strtoupper(trim($_POST['st_class']));
    $st_gender = $_POST['st_gender'];
    $st_date = $_POST['st_date'];
    $st_address = ucwords(trim($_POST['st_address']));
    
    $update = $conn->prepare("
        UPDATE students 
        SET st_id=?, st_name=?, st_class=?, st_gender=?, st_date=?, st_address=?
        WHERE id=?
    ");
    $update->bind_param("ssssssi", $st_id, $st_name, $st_class, $st_gender, $st_date, $st_address, $id);

    if ($update->execute()) {
        echo "<script>alert('Cập nhật thành công!'); window.location='students.php';</script>";
    } else {
        echo "<script>alert('Lỗi cập nhật: " . $update->error . "');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý sinh viên</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body style="background: linear-gradient(165deg, #0066ff, #00ffeaff);  min-height: 100vh;">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid mx-3">
      <a class="navbar-brand fw-bold" href="index.php">🎓 Student Manager</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item mx-3"><a class="nav-link active text-white" href="students.php">Quản lý sinh viên</a></li>
          <li class="nav-item mx-3"><a class="nav-link text-white" href="scores.php">Quản lý điểm</a></li>
          <li class="nav-item mx-3"><a class="nav-link active text-white" href="subjects.php">Quản lý môn học</a></li>
        </ul>
        <div class="text-white">
          Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['fullname']) ?></strong> |
          <a href="logout.php" class="text-white text-decoration-underline">Đăng xuất</a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container-fluid p-4">
    <div class="row">
      <!-- LEFT: Thanh tìm kiếm + Form thêm -->
      <div class="col-md-2 bg-white p-3 rounded shadow-sm" style="height: 100%;">
        <form method="get" class="mb-3">
          <div class="input-group">
            <input type="text" name="search" value="<?= htmlspecialchars($keyword) ?>" class="form-control" placeholder="Tìm sinh viên...">
            <button class="btn btn-primary" type="submit">Tìm</button>
          </div>
        </form>

        <h5 class="fw-bold text-primary mb-2">Thêm sinh viên mới</h5>
        <form method="post">
          <div class="mb-1">
            <label class="form-label mb-0">Mã SV</label>
            <input type="text" name="st_id" class="form-control" required>
          </div>
          <div class="mb-1">
            <label class="form-label mb-0">Họ tên</label>
            <input type="text" name="st_name" class="form-control" required>
          </div>
          <div class="mb-1">
            <label class="form-label mb-0">Lớp</label>
            <input type="text" name="st_class" class="form-control" required>
          </div>
          <div class="mb-1">
            <label class="form-label mb-0">Giới tính</label>
            <select name="st_gender" class="form-select">
              <option>Nam</option>
              <option>Nữ</option>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label mb-0">Ngày sinh</label>
            <input type="date" name="st_date" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label mb-0">Địa chỉ</label>
            <input type="text" name="st_address" class="form-control">
          </div>
          <button type="submit" name="add_student" class="btn btn-success w-100">Thêm mới</button>
        </form>
      </div>

      <!-- RIGHT: Danh sách sinh viên -->
      <div class="col-md-10">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white fw-bold">Danh sách sinh viên</div>
          <div class="card-body bg-light">
            <?php
              // Nếu nhấn nút sửa
              $edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0;
              ?>

              <table class="table table-bordered table-hover">
                  <thead class="table-primary text-center">
                      <tr>
                          <th style="width: 8%;">Mã SV</th>
                          <th style="width: 20%;">Họ tên</th>
                          <th style="width: 10%;">Lớp</th>
                          <th style="width: 10%;">Giới tính</th>
                          <th style="width: 12%;">Ngày sinh</th>
                          <th style="width: 20%;">Địa chỉ</th>
                          <th style="width: 20%;">Chức năng</th>
                      </tr>
                  </thead>

                  <tbody>
                      <?php if (count($students) > 0): ?>
                      <?php foreach ($students as $st): ?>
                          <tr>
                          <?php if ($edit_id === (int)$st['id']): ?>
                              <!-- ========== chỉnh sửa ========== -->
                              <form method="post" action="">
                              <input type="hidden" name="id" value="<?= $st['id'] ?>">
                              <td><input type="text" name="st_id" value="<?= htmlspecialchars($st['st_id']) ?>" class="form-control form-control-sm"></td>
                              <td><input type="text" name="st_name" value="<?= htmlspecialchars($st['st_name']) ?>" class="form-control form-control-sm"></td>
                              <td><input type="text" name="st_class" value="<?= htmlspecialchars($st['st_class']) ?>" class="form-control form-control-sm"></td>
                              <td>
                                  <select name="st_gender" class="form-select form-select-sm">
                                  <option <?= $st['st_gender']=='Nam'?'selected':'' ?>>Nam</option>
                                  <option <?= $st['st_gender']=='Nữ'?'selected':'' ?>>Nữ</option>
                                  <option <?= $st['st_gender']=='Khác'?'selected':'' ?>>Khác</option>
                                  </select>
                              </td>
                              <td><input type="date" name="st_date" value="<?= htmlspecialchars($st['st_date']) ?>" class="form-control form-control-sm"></td>
                              <td><input type="text" name="st_address" value="<?= htmlspecialchars($st['st_address']) ?>" class="form-control form-control-sm"></td>

                              <td class="text-center">
                                  <button type="submit" name="update_student" class="btn btn-success btn-sm">Cập nhật</button>
                                  <a href="students.php" class="btn btn-secondary btn-sm">Hủy</a>
                              </td>
                              </form>

                          <?php else: ?>
                              <!--Bình thường-->
                              <td class="text-center"><?= htmlspecialchars($st['st_id']) ?></td>
                              <td><?= htmlspecialchars($st['st_name']) ?></td>
                              <td class="text-center"><?= htmlspecialchars($st['st_class']) ?></td>
                              <td class="text-center"><?= htmlspecialchars($st['st_gender']) ?></td>
                              <td class="text-center"><?= htmlspecialchars($st['st_date']) ?></td>
                              <td class="text-center"><?= htmlspecialchars($st['st_address']) ?></td>
                              <td class="text-center">
                                  <a href="?edit_id=<?= $st['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                                  <a href="?delete_st=<?= $st['id'] ?>" 
                                      class="btn btn-danger btn-sm"
                                      onclick="return confirm('Bạn có chắc muốn xóa sinh viên này không?')">
                                      Xóa
                                  </a>
                              </td>
                          <?php endif; ?>
                          </tr>
                      <?php endforeach; ?>
                      <?php else: ?>
                      <tr><td colspan="7" class="text-center text-muted">Danh sách rỗng!</td></tr>
                      <?php endif; ?>
                  </tbody>
              </table>

          </div>
        </div>
      </div>
    </div>
  </div>


</body>
</html>
