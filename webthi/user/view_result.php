<?php
require "../config.php";
require_role('user');

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT r.*, e.title 
                       FROM results r 
                       JOIN exams e ON r.exam_id = e.id 
                       WHERE r.id = ? AND r.user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$r = $stmt->fetch();

if (!$r) die("Không tìm thấy kết quả.");

$details = json_decode($r['details'], true);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Kết quả chi tiết</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-4">

  <h3><?=htmlspecialchars($r['title'])?></h3>

  <div class="alert alert-info">
    <strong>Điểm: <?=$r['score']?> / <?=$r['total']?></strong>
  </div>

  <?php if (empty($details)): ?>
    <div class="alert alert-success">Bạn không sai câu nào!</div>
  <?php else: ?>
    <h4>Các câu sai:</h4>

    <?php foreach ($details as $d): ?>
      <div class="card mb-3">
        <div class="card-body">

          <p><strong>Câu <?=$d['number']?>:</strong> <?=$d['question']?></p>

          <p class="text-danger"><strong>Chọn:</strong> <?=$d['user_answer']?></p>

          <p class="text-success"><strong>Đúng:</strong> <?=$d['correct_answer']?></p>

          <?php if (!empty($d['explain'])): ?>
          <p><strong>Giải thích:</strong> <?=$d['explain']?></p>
          <?php endif; ?>

        </div>
      </div>
    <?php endforeach; ?>

  <?php endif; ?>

  <a href="my_results.php" class="btn btn-secondary">Quay lại</a>

</div>

</body>
</html>
