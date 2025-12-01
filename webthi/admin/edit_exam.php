<?php
require "../config.php";
require_role('admin');

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: exams.php'); exit; }

$exam = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
$exam->execute([$id]);
$exam = $exam->fetch();
if (!$exam) { header('Location: exams.php'); exit; }

$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$msg='';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $title = trim($_POST['title']);
    $category_id = (int)$_POST['category_id'];
    $questions_raw = trim($_POST['questions_json']);
    $arr = json_decode($questions_raw, true);
    if ($title === '' || !$category_id || !is_array($arr)) $msg = 'Dữ liệu không hợp lệ.';
    else {
        $stmt = $pdo->prepare("UPDATE exams SET category_id=?, title=?, questions=? WHERE id=?");
        $stmt->execute([$category_id, $title, json_encode($arr, JSON_UNESCAPED_UNICODE), $id]);
        $msg = 'Đã lưu thay đổi.';
        // refresh
        $exam = $pdo->prepare("SELECT * FROM exams WHERE id = ?");
        $exam->execute([$id]);
        $exam = $exam->fetch();
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit Exam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3>Sửa đề thi #<?=$id?></h3>
  <?php if($msg): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Tiêu đề</label><input name="title" class="form-control" value="<?=htmlspecialchars($exam['title'])?>"></div>
    <div class="mb-3">
      <label>Danh mục</label>
      <select name="category_id" class="form-select">
        <?php foreach($cats as $c): ?>
          <option value="<?=$c['id']?>" <?= $c['id']==$exam['category_id'] ? 'selected': '' ?>><?=htmlspecialchars($c['name'])?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Câu hỏi (JSON)</label>
      <textarea name="questions_json" class="form-control" rows="8"><?=htmlspecialchars($exam['questions'])?></textarea>
    </div>
    <button name="save" class="btn btn-primary">Lưu</button>
    <a class="btn btn-secondary" href="exams.php">Hủy</a>
  </form>
</div>
</body></html>
