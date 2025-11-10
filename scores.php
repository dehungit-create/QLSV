<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$filter_class = isset($_GET['class']) ? trim($_GET['class']) : '';
$filter_subject = isset($_GET['subject']) ? trim($_GET['subject']) : '';
$error = '';
$students = [];

// ===== Lấy danh sách lớp và môn =====
$class_query = $conn->query("SELECT DISTINCT st_class FROM students ORDER BY st_class");
$subject_query = $conn->query("SELECT sj_id, sj_name FROM subjects ORDER BY sj_name");

// ===== Khi chọn lớp & môn =====
if ($filter_class && $filter_subject) {
    $sql = "
        SELECT s.st_id, s.st_name, s.st_class,
               sub.sj_id, sub.sj_name,
               sc.score1, sc.score2, sc.score3
        FROM students s
        LEFT JOIN scores sc 
            ON s.st_id = sc.st_id AND sc.sj_id = '$filter_subject'
        JOIN subjects sub 
            ON sub.sj_id = '$filter_subject'
        WHERE s.st_class = '$filter_class'
        ORDER BY s.st_name
    ";
    $result = $conn->query($sql);
    if ($result) $students = $result->fetch_all(MYSQLI_ASSOC);
}

// ===== Cập nhật điểm =====
if (isset($_POST['update_scores'])) {
    $filter_class = $_POST['filter_class'];
    $filter_subject = $_POST['filter_subject'];

    foreach ($_POST['scores'] as $st_id => $scores) {
        $score1 = $scores['score1'] !== '' ? floatval($scores['score1']) : 'NULL';
        $score2 = $scores['score2'] !== '' ? floatval($scores['score2']) : 'NULL';
        $score3 = $scores['score3'] !== '' ? floatval($scores['score3']) : 'NULL';

        $check = $conn->query("SELECT * FROM scores WHERE st_id='$st_id' AND sj_id='$filter_subject'");
        if ($check->num_rows > 0) {
            $conn->query("UPDATE scores 
                          SET score1=$score1, score2=$score2, score3=$score3 
                          WHERE st_id='$st_id' AND sj_id='$filter_subject'");
        } else {
            $conn->query("INSERT INTO scores(st_id, sj_id, score1, score2, score3)
                          VALUES('$st_id', '$filter_subject', $score1, $score2, $score3)");
        }
    }
    header("Location: scores.php?class=$filter_class&subject=$filter_subject");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý điểm</title>
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body style="background: linear-gradient(165deg, #0066ff, #00ffeaff); min-height: 100vh;">
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid mx-3">
      <a class="navbar-brand fw-bold" href="index.php">🎓 Student Manager</a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item mx-3"><a class="nav-link text-white" href="students.php">Quản lý sinh viên</a></li>
          <li class="nav-item mx-3"><a class="nav-link active text-white" href="scores.php">Quản lý điểm</a></li>
          <li class="nav-item mx-3"><a class="nav-link active text-white" href="subjects.php">Quản lý môn học</a></li>
        </ul>
        <div class="text-white">
          Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['fullname']) ?></strong> |
          <a href="logout.php" class="text-white text-decoration-underline">Đăng xuất</a>
        </div>
      </div>
    </div>
  </nav>

  <div class="container p-4">
    <div class="bg-white p-4 rounded shadow-sm">
      <!-- Bộ lọc -->
      <form method="get" class="row g-3 mb-4">
        <div class="col-md-4">
          <select name="class" class="form-select" required>
            <option value="">-- Chọn lớp --</option>
            <?php while ($r = $class_query->fetch_assoc()): ?>
              <option value="<?= $r['st_class'] ?>" <?= ($filter_class == $r['st_class']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($r['st_class']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-5">
          <select name="subject" class="form-select" required>
            <option value="">-- Chọn môn học --</option>
            <?php while ($r = $subject_query->fetch_assoc()): ?>
              <option value="<?= $r['sj_id'] ?>" <?= ($filter_subject == $r['sj_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($r['sj_name']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-primary w-100">Nhập điểm</button>
        </div>
      </form>

      <?php if ($filter_class && $filter_subject): ?>
        <form method="post">
          <input type="hidden" name="filter_class" value="<?= htmlspecialchars($filter_class) ?>">
          <input type="hidden" name="filter_subject" value="<?= htmlspecialchars($filter_subject) ?>">

          <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
              <tr>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Môn</th>
                <th>Điểm 1</th>
                <th>Điểm 2</th>
                <th>Điểm 3</th>
                <th>Điểm TB</th>
              </tr>
            </thead>
            <tbody>
              <?php if (count($students) > 0): ?>
                <?php foreach ($students as $st): 
                  $avg = ($st['score1'] !== null && $st['score2'] !== null && $st['score3'] !== null)
                        ? round(($st['score1'] + $st['score2'] + $st['score3']) / 3, 2)
                        : '';
                ?>
                <tr>
                  <td class="text-center"><?= htmlspecialchars($st['st_id']) ?></td>
                  <td><?= htmlspecialchars($st['st_name']) ?></td>
                  <td class="text-center"><?= htmlspecialchars($st['st_class']) ?></td>
                  <td class="text-center"><?= htmlspecialchars($st['sj_name']) ?></td>
                  <td><input type="number" step="0.1" name="scores[<?= $st['st_id'] ?>][score1]" value="<?= htmlspecialchars($st['score1']) ?>" class="form-control form-control-sm"></td>
                  <td><input type="number" step="0.1" name="scores[<?= $st['st_id'] ?>][score2]" value="<?= htmlspecialchars($st['score2']) ?>" class="form-control form-control-sm"></td>
                  <td><input type="number" step="0.1" name="scores[<?= $st['st_id'] ?>][score3]" value="<?= htmlspecialchars($st['score3']) ?>" class="form-control form-control-sm"></td>
                  <td class="text-center fw-bold"><?= $avg ?></td>
                </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted">Không có sinh viên trong lớp này!</td></tr>
              <?php endif; ?>
            </tbody>
          </table>

          <div class="text-end">
            <button type="submit" name="update_scores" class="btn btn-success px-4">Xác nhận cập nhật</button>
          </div>
        </form>
      <?php else: ?>
        <div class="alert alert-warning text-center">Vui lòng chọn Lớp và Môn học để nhập điểm.</div>
      <?php endif; ?>
    </div>
  </div>


</body>
</html>
