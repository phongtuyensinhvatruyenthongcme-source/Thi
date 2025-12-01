<?php
require "../config.php";
require_role('user');

// list exams
$exams = $pdo->query("SELECT e.id,e.title,c.name as category FROM exams e JOIN categories c ON e.category_id=c.id ORDER BY e.id DESC")->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Take Exam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3>Chọn đề để làm</h3>
  <table class="table">
    <thead><tr><th>#</th><th>Tiêu đề</th><th>Danh mục</th><th>Hành động</th></tr></thead>
    <tbody>
      <?php foreach($exams as $e): ?>
        <tr>
          <td><?=$e['id']?></td>
          <td><?=htmlspecialchars($e['title'])?></td>
          <td><?=htmlspecialchars($e['category'])?></td>
          <td>
            <a class="btn btn-primary btn-sm" href="submit_exam.php?id=<?=$e['id']?>">Làm bài</a>
          </td>
        </tr>
      <?php endforeach;?>
    </tbody>
  </table>
  <a class="btn btn-secondary" href="../dashboard.php">Về Dashboard</a>
</div>
</body></html>
