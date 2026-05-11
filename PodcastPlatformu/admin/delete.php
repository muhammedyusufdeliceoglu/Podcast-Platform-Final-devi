<?php
require_once '../database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT id FROM podcasts WHERE id = ?");
$stmt->execute([$id]);
if (!$stmt->fetch()) {
    header('Location: /admin/index.php');
    exit;
}

$pdo->prepare("DELETE FROM begeni WHERE podcast_id = ?")->execute([$id]);
$pdo->prepare("DELETE FROM podcasts WHERE id = ?")->execute([$id]);

header('Location: /admin/index.php?silindi=1');
exit;
