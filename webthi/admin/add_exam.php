<?php
require "../config.php";
require_role('admin');

$msg='';
// fetch categories
$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $category_id = (int)$_POST['category_id'];
    // Collect questions dynamically (we expect a JSON string from a textarea or build from inputs)
    // For nicer UI we accept JSON in a textarea for now (simple and safe)
    $questions_raw = trim($_POST['questions_json'] ?? '');
    if ($title === '' || !$category_id || $questions_raw === '') {
        $msg = 'Vui lòng điền đầy đủ.';
    } else {
        // Validate JSON
        $arr = json_decode($questions_raw, true);
        if (!is_array($arr)) {
            $msg = 'JSON câu hỏi không hợp lệ.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO exams (category_id, title, questions) VALUES (?, ?, ?)");
            $stmt->execute([$category_id, $title, json_encode($arr, JSON_UNESCAPED_UNICODE)]);
            $msg = 'Đã thêm đề thi.';
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin - Add Exam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h3>Thêm đề thi</h3>
  <?php if($msg): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Tiêu đề</label>
      <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Danh mục</label>
      <select name="category_id" class="form-select" required>
        <option value="">-- Chọn --</option>
        <?php foreach($cats as $c): ?>
          <option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Câu hỏi (JSON)</label>
      <small class="d-block text-muted mb-1">Mẫu:
<pre style="display:inline-block;background:#f8f9fa;padding:6px;border-radius:4px">[{"q":"1+1=?","a":["1","2","3"],"correct":1}]</pre>
      </small>
      <textarea name="questions_json" class="form-control" rows="8" placeholder='[{"q":"...","a":[".."],"correct":0}]' required></textarea>
    </div>

    <button name="add" class="btn btn-primary">Thêm đề thi</button>
    <a class="btn btn-secondary" href="exams.php">Quay lại</a>
  </form>
</div>
</body>
</html>
