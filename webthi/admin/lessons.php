<?php
require "../config.php";
require_role('admin');

$msg='';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if ($title && $content) {
        $stmt = $pdo->prepare("INSERT INTO lessons (title,content) VALUES (?, ?)");
        $stmt->execute([$title, $content]);
        $msg = 'Đã thêm bài học.';
    }
}
$lessons = $pdo->query("SELECT * FROM lessons ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - Lessons</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3>Quản lý ôn tập</h3>
  <?php if($msg): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>
  <form method="post" class="mb-3">
    <div class="mb-2"><input name="title" class="form-control" placeholder="Tiêu đề"></div>
    <div class="mb-2"><textarea name="content" class="form-control" rows="5" placeholder="Nội dung hỗ trợ HTML"></textarea></div>
    <button name="add" class="btn btn-primary">Thêm bài</button>
  </form>

  <table class="table"><thead><tr><th>ID</th><th>Tiêu đề</th><th>Ngày</th></tr></thead>
  <tbody>
    <?php foreach($lessons as $l): ?>
      <tr><td><?=$l['id']?></td><td><?=htmlspecialchars($l['title'])?></td><td><?=$l['created_at']?></td></tr>
    <?php endforeach;?>
  </tbody></table>

  <a class="btn btn-secondary" href="../dashboard.php">Về Dashboard</a>
</div>
</body></html>
