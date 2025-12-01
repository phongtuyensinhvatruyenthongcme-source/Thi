<?php
require "config.php";

$id = $_GET["id"] ?? 0;

// Lấy đề thi theo ID
$stmt = $pdo->prepare("SELECT * FROM exams WHERE id=?");
$stmt->execute([$id]);
$exam = $stmt->fetch();

if (!$exam) {
    die("Đề thi không tồn tại!");
}

$pdf = "uploads/" . $exam["pdf_file"];
?>

<h3><?=htmlspecialchars($exam['title'])?></h3>

<!-- Hiển thị file PDF -->
<iframe src="<?= $pdf ?>" width="100%" height="600px"></iframe>
