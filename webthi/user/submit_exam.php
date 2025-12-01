<?php
require "../config.php";
require_role('user');

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: take_exam.php'); exit; }

$stmt = $pdo->prepare(
    "INSERT INTO results (user_id, exam_id, score, total, details, taken_at) 
     VALUES (?, ?, ?, ?, ?, NOW())"
);
$stmt->execute([
    $userId,
    $id,
    $score,
    $total,
    json_encode($details, JSON_UNESCAPED_UNICODE)
]);

$exam = $stmt->fetch();
if (!$exam) { header('Location: take_exam.php'); exit; }

$questions = json_decode($exam['questions'], true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $answers = $_POST['answer'] ?? [];
    $score = 0;
    foreach ($questions as $i => $q) {
        $correct = $q['correct'] ?? 0;
        if (isset($answers[$i]) && (int)$answers[$i] === (int)$correct) $score++;
    }
    $total = count($questions);
    $stmt = $pdo->prepare("INSERT INTO results (user_id,exam_id,score,total) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $id, $score, $total]);
    header('Location: results.php'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Make Exam</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container py-4">
  <h3><?=htmlspecialchars($exam['title'])?></h3>
  <form method="post">
    <?php foreach($questions as $i => $q): ?>
      <div class="mb-3 p-3 border rounded bg-white">
        <p class="mb-1"><strong>Câu <?=($i+1)?>:</strong> <?=htmlspecialchars($q['q'])?></p>
        <?php foreach($q['a'] as $j => $opt): ?>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="answer[<?=$i?>]" id="q<?=$i?>o<?=$j?>" value="<?=$j?>" required>
            <label class="form-check-label" for="q<?=$i?>o<?=$j?>">
              <?=htmlspecialchars($opt)?>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
    <div class="d-flex gap-2">
      <a class="btn btn-secondary" href="take_exam.php">Quay lại</a>
      <button name="submit" class="btn btn-success">Nộp bài</button>
    </div>
  </form>
</div>
</body></html>
