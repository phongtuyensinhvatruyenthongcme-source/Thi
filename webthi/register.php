<?php
require "config.php";
$err = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];
    if ($password !== $confirm) $err = "Mật khẩu xác nhận không khớp.";
    elseif (strlen($username) < 3) $err = "Username quá ngắn.";
    else {
        // check exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $err = "Username đã tồn tại.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username,password,role) VALUES (?, ?, 'user')");
            $stmt->execute([$username, $hash]);
            $success = "Đăng ký thành công. Bạn có thể đăng nhập ngay.";
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>WebThi — Đăng ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-3">Đăng ký tài khoản</h3>
          <?php if($err): ?><div class="alert alert-danger"><?=htmlspecialchars($err)?></div><?php endif; ?>
          <?php if($success): ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php endif; ?>
          <form method="post" novalidate>
            <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
            <div class="mb-3"><label>Mật khẩu</label><input name="password" type="password" class="form-control" required></div>
            <div class="mb-3"><label>Xác nhận mật khẩu</label><input name="confirm" type="password" class="form-control" required></div>
            <div class="d-flex justify-content-between">
              <a href="index.php" class="btn btn-outline-secondary">Về đăng nhập</a>
              <button name="register" class="btn btn-success">Đăng ký</button>
            </div>
          </form>
        </div>
      </div>
      <p class="text-center small mt-2">Khi đăng ký sẽ được role = <b>user</b>.</p>
    </div>
  </div>
</div>
</body>
</html>
