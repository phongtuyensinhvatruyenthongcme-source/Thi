<?php
require "../config.php";
require_role('admin');

$rows = $pdo->query("SELECT r.*, u.username, e.title FROM results r JOIN users u ON r.user_id=u.id JOIN exams e ON r.exam_id=e.id ORDER BY r.taken_at DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3>Tất cả kết quả</h3>
  <table class="table table-striped">
    <thead><tr><th>#</th><th>User</th><th>Exam</th><th>Score</th><th>Total</th><th>Thời gian</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?=$r['id']?></td>
          <td><?=htmlspecialchars($r['username'])?></td>
          <td><?=htmlspecialchars($r['title'])?></td>
          <td><?=$r['score']?></td>
          <td><?=$r['total']?></td>
          <td><?=$r['taken_at']?></td>
        </tr>
      <?php endforeach;?>
    </tbody>
  </table>
  <a class="btn btn-secondary" href="../dashboard.php">Về Dashboard</a>
</div>
</body></html>
