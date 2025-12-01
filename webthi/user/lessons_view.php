<?php
require "../config.php";
require_role('user');

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt->execute([$id]);
$l = $stmt->fetch();
if (!$l) { echo "Bài học không tồn tại."; exit; }
?>
<!doctype html><html><head><meta charset="utf-8"><title><?=htmlspecialchars($l['title'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3><?=htmlspecialchars($l['title'])?></h3>
  <div class="card p-3">
    <?= $l['content'] ?>
  </div>
  <a class="btn btn-secondary mt-3" href="lessons.php">Quay lại</a>
</div>
</body></html>
