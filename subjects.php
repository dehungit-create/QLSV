<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

// ====== XỬ LÝ TÌM KIẾM ======
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "SELECT * FROM subjects";
if ($keyword != '') {
    $keywordLike = "%{$keyword}%";
    $stmt = $conn->prepare("$sql WHERE sj_name LIKE ? OR sj_id LIKE ?");
    $stmt->bind_param("ss", $keywordLike, $keywordLike);
} else {
    $stmt = $conn->prepare($sql);
}
$stmt->execute();
$result = $stmt->get_result();
$subjects = $result->fetch_all(MYSQLI_ASSOC);

// ====== XỬ LÝ THÊM MỚI ======
if (isset($_POST['add_subject'])) {
    $sj_id = strtoupper(trim($_POST['sj_id']));
    $sj_name = ucwords(trim($_POST['sj_name']));
    $sj_credit = intval($_POST['sj_credit']);

    $insert = $conn->prepare("
        INSERT INTO subjects (sj_id, sj_name, sj_credit)
        VALUES (?, ?, ?)
    ");
    $insert->bind_param("ssi", $sj_id, $sj_name, $sj_credit);

    if ($insert->execute()) {
        echo "<script>alert('Thêm môn học thành công!'); window.location='subjects.php';</script>";
        exit;
    } else {
        echo "<script>alert('Lỗi thêm môn học: " . addslashes($insert->error) . "');</script>";
    }
}

// ====== XỬ LÝ XÓA ======
if (isset($_GET['delete_sj'])) {
    $id = intval($_GET['delete_sj']);
    $del = $conn->prepare("DELETE FROM subjects WHERE id = ?");
    $del->bind_param("i", $id);

    if ($del->execute()) {
        echo "<script>alert('Đã xóa môn học thành công!'); window.location='subjects.php';</script>";
        exit;
    }
}

// ====== XỬ LÝ CẬP NHẬT ======
if (isset($_POST['update_subject'])) {
    $id = intval($_POST['id']);
    $sj_id = strtoupper(trim($_POST['sj_id']));
    $sj_name = ucwords(trim($_POST['sj_name']));
    $sj_credit = intval($_POST['sj_credit']);

    $update = $conn->prepare("
        UPDATE subjects 
        SET sj_id=?, sj_name=?, sj_credit=?
        WHERE id=?
    ");
    $update->bind_param("ssii", $sj_id, $sj_name, $sj_credit, $id);

    if ($update->execute()) {
        echo "<script>alert('Cập nhật thành công!'); window.location='subjects.php';</script>";
        exit;
    } else {
        echo "<script>alert('Lỗi cập nhật: " . $update->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý môn học</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body style="background: linear-gradient(165deg, #0066ff, #00ffeaff);  min-height: 100vh;">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid mx-3">
      <a class="navbar-brand fw-bold" href="index.php">🎓 Student Manager</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item mx-3"><a class="nav-link text-white" href="students.php">Quản lý sinh viên</a></li>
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
      <div class="col-md-3 bg-white p-3 rounded shadow-sm">
        <form method="get" class="mb-3">
          <div class="input-group">
            <input type="text" name="search" value="<?= htmlspecialchars($keyword) ?>" class="form-control" placeholder="Tìm môn học...">
            <button class="btn btn-primary" type="submit">Tìm</button>
          </div>
        </form>

        <h5 class="fw-bold text-primary mb-2">Thêm môn học mới</h5>
        <form method="post">
          <div class="mb-2">
            <label class="form-label mb-0">Mã môn</label>
            <input type="text" name="sj_id" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label mb-0">Tên môn</label>
            <input type="text" name="sj_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label mb-0">Số tín chỉ</label>
            <input type="number" name="sj_credit" class="form-control" required min="1">
          </div>
          <button type="submit" name="add_subject" class="btn btn-success w-100">Thêm mới</button>
        </form>
      </div>

      <!-- RIGHT: Danh sách môn học -->
      <div class="col-md-9">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white fw-bold">Danh sách môn học</div>
          <div class="card-body bg-light">
            <?php $edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : 0; ?>

            <table class="table table-bordered table-hover text-center align-middle">
              <thead class="table-primary">
                <tr>
                  <th style="width: 10%;">Mã môn</th>
                  <th style="width: 50%;">Tên môn</th>
                  <th style="width: 15%;">Tín chỉ</th>
                  <th style="width: 25%;">Chức năng</th>
                </tr>
              </thead>
              <tbody>
              <?php if (count($subjects) > 0): ?>
                <?php foreach ($subjects as $sj): ?>
                  <tr>
                    <?php if ($edit_id === (int)$sj['id']): ?>
                      <form method="post">
                        <input type="hidden" name="id" value="<?= $sj['id'] ?>">
                        <td><input type="text" name="sj_id" value="<?= htmlspecialchars($sj['sj_id']) ?>" class="form-control form-control-sm"></td>
                        <td><input type="text" name="sj_name" value="<?= htmlspecialchars($sj['sj_name']) ?>" class="form-control form-control-sm"></td>
                        <td><input type="number" name="sj_credit" value="<?= htmlspecialchars($sj['sj_credit']) ?>" class="form-control form-control-sm"></td>
                        <td>
                          <button type="submit" name="update_subject" class="btn btn-success btn-sm">Cập nhật</button>
                          <a href="subjects.php" class="btn btn-secondary btn-sm">Hủy</a>
                        </td>
                      </form>
                    <?php else: ?>
                      <td><?= htmlspecialchars($sj['sj_id']) ?></td>
                      <td class="text-start"><?= htmlspecialchars($sj['sj_name']) ?></td>
                      <td><?= htmlspecialchars($sj['sj_credit']) ?></td>
                      <td>
                        <a href="?edit_id=<?= $sj['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <a href="?delete_sj=<?= $sj['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn xóa môn học này không?')">
                           Xóa
                        </a>
                      </td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="4" class="text-muted">Danh sách môn học trống!</td></tr>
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
