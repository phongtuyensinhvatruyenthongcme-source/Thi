<?php
require "config.php";
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header('Location: dashboard.php');
        exit;
    } else {
        $err = "Tên đăng nhập hoặc mật khẩu không đúng.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>WebThi — Đăng nhập</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-3">Đăng nhập</h3>
          <?php if($err): ?>
            <div class="alert alert-danger"><?=htmlspecialchars($err)?></div>
          <?php endif; ?>
          <form method="post" novalidate>
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Mật khẩu</label>
              <input name="password" type="password" class="form-control" required>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <a href="register.php">Chưa có tài khoản? Đăng ký</a>
              <button name="login" class="btn btn-primary">Đăng nhập</button>
            </div>
          </form>
        </div>
      </div>
      <p class="text-center small mt-2">Demo account: <b>admin/admin123</b> | <b>user/user123</b></p>
    </div>
  </div>
</div>
</body>
</html>
