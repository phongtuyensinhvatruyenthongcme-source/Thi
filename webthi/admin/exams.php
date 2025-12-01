<?php
require "../config.php";
require_role('admin');

$exams = $pdo->query("
SELECT e.id,e.title,e.pdf_file,c.name AS category 
FROM exams e 
JOIN categories c ON e.category_id=c.id 
ORDER BY e.id DESC
")->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin - Exams</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Quản lý đề thi</h3>
    <div>
      <a class="btn btn-success" href="add_exam.php">Thêm đề thi</a>
      <a class="btn btn-secondary" href="../dashboard.php">Về Dashboard</a>
    </div>
  </div>

  <table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tiêu đề</th>
            <th>Danh mục</th>
            <th>File PDF</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
      <?php foreach($exams as $e): ?>
        <tr>
          <td><?=$e['id']?></td>
          <td><?=htmlspecialchars($e['title'])?></td>
          <td><?=htmlspecialchars($e['category'])?></td>
          <td>
            <?php if ($e['pdf_file']): ?>
              <a href="../uploads/<?=$e['pdf_file']?>" target="_blank" class="btn btn-sm btn-outline-info">Xem PDF</a>
            <?php else: ?>
              <span class="text-danger">Chưa có</span>
            <?php endif; ?>
          </td>
          <td>
            <a class="btn btn-sm btn-primary" href="edit_exam.php?id=<?=$e['id']?>">Sửa</a>
            <a class="btn btn-sm btn-danger" href="delete_exam.php?id=<?=$e['id']?>" onclick="return confirm('Xóa đề thi?')">Xóa</a>
          </td>
        </tr>
      <?php endforeach;?>
    </tbody>
  </table>
</div>
</body>
</html>
