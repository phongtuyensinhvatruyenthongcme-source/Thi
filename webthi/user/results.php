<?php
require "../config.php";
require_role('user');

$stmt = $pdo->prepare("SELECT r.*, e.title FROM results r JOIN exams e ON r.exam_id=e.id WHERE r.user_id = ? ORDER BY r.taken_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>My Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3>Kết quả của tôi</h3>
  <table class="table table-striped">
    <thead><tr>
    <th>#</th>
    <th>Đề</th>
    <th>Điểm</th>
    <th>Tổng</th>
    <th>Ngày</th>
    <th>Chi tiết</th>
</tr></thead>
<td>
  <a href="view_result.php?id=<?=$r['id']?>" class="btn btn-sm btn-primary">Xem</a>
</td>

    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?=$r['id']?></td>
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
