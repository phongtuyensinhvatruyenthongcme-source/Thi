<?php
require "../config.php";
require_role('user');

$lessons = $pdo->query("SELECT * FROM lessons ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Lessons</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3>Ôn tập</h3>
  <div class="list-group">
    <?php foreach($lessons as $l): ?>
      <a class="list-group-item list-group-item-action" href="lessons_view.php?id=<?=$l['id']?>">
        <div class="d-flex w-100 justify-content-between">
          <h5 class="mb-1"><?=htmlspecialchars($l['title'])?></h5>
          <small><?=$l['created_at']?></small>
        </div>
        <p class="mb-1 text-muted"><?=strip_tags(substr($l['content'],0,160))?>...</p>
      </a>
    <?php endforeach; ?>
  </div>
  <a class="btn btn-secondary mt-3" href="../dashboard.php">Về Dashboard</a>
</div>
</body></html>
