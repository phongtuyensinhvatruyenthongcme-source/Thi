<?php
require "config.php";
if (!is_logged_in()) header('Location: index.php');

$role = $_SESSION['role'];
// display basic stats
$totalExams = $pdo->query("SELECT COUNT(*) FROM exams")->fetchColumn();
$totalLessons = $pdo->query("SELECT COUNT(*) FROM lessons")->fetchColumn();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard — WebThi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">WebThi</a>
    <div>
      <span class="me-3 text-light">Xin chào, <strong><?=htmlspecialchars($_SESSION['role'])?></strong></span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Đăng xuất</a>
    </div>
  </div>
</nav>
<div class="container py-4">
  <div class="row mb-3">
    <div class="col">
      <h3>Dashboard</h3>
      <p class="text-muted">Vai trò: <strong><?=htmlspecialchars($role)?></strong></p>
    </div>
  </div>

  <?php if($role === 'admin'): ?>
    <div class="row g-3">
      <div class="col-md-3"><a class="card p-3 h-100 text-decoration-none" href="admin/categories.php"><h5>Quản lý danh mục</h5></a></div>
      <div class="col-md-3"><a class="card p-3 h-100 text-decoration-none" href="admin/exams.php"><h5>Quản lý đề thi</h5><small class="text-muted"><?=$totalExams?> đề</small></a></div>
      <div class="col-md-3"><a class="card p-3 h-100 text-decoration-none" href="admin/lessons.php"><h5>Quản lý ôn tập</h5><small class="text-muted"><?=$totalLessons?> bài</small></a></div>
      <div class="col-md-3"><a class="card p-3 h-100 text-decoration-none" href="admin/results.php"><h5>Xem kết quả</h5></a></div>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <div class="col-md-4"><a class="card p-3 h-100 text-decoration-none" href="user/take_exam.php"><h5>Làm bài thi</h5></a></div>
      <div class="col-md-4"><a class="card p-3 h-100 text-decoration-none" href="user/results.php"><h5>Kết quả của tôi</h5></a></div>
      <div class="col-md-4"><a class="card p-3 h-100 text-decoration-none" href="user/lessons.php"><h5>Ôn tập</h5></a></div>
    </div>
  <?php endif; ?>

</div>
</body>
</html>
