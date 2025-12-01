<?php
require "../config.php";
require_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM exams WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: exams.php'); exit;
