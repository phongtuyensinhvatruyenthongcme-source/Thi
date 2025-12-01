<?php
require "../config.php";
require_role('admin');

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
        $msg = "Đã thêm danh mục.";
    }
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><title>Admin - Categories</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3>Quản lý danh mục</h3>
  <?php if($msg): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>
  <form method="post" class="row g-2 mb-3">
    <div class="col-md-8"><input name="name" class="form-control" placeholder="Tên danh mục"></div>
    <div class="col-md-4"><button name="add" class="btn btn-primary">Thêm</button></div>
  </form>

  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Tên</th></tr></thead>
    <tbody>
      <?php foreach($cats as $c): ?>
        <tr><td><?=$c['id']?></td><td><?=htmlspecialchars($c['name'])?></td></tr>
      <?php endforeach;?>
    </tbody>
  </table>

  <a class="btn btn-secondary" href="../dashboard.php">Về Dashboard</a>
</div>
</body>
</html>
