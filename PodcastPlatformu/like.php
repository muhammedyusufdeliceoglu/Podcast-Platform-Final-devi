<?php
require_once 'database.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'not_logged_in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'invalid_method']);
    exit;
}

$podcast_id = (int)($_POST['podcast_id'] ?? 0);
if ($podcast_id <= 0) {
    echo json_encode(['error' => 'invalid_id']);
    exit;
}

$kullanici_id = getCurrentUserId();

$mevcut = $pdo->prepare("SELECT id FROM begeni WHERE kullanici_id = ? AND podcast_id = ?");
$mevcut->execute([$kullanici_id, $podcast_id]);
$varmi = $mevcut->fetch();

if ($varmi) {
    $pdo->prepare("DELETE FROM begeni WHERE kullanici_id = ? AND podcast_id = ?")->execute([$kullanici_id, $podcast_id]);
    $liked = false;
} else {
    $pdo->prepare("INSERT INTO begeni (kullanici_id, podcast_id) VALUES (?, ?)")->execute([$kullanici_id, $podcast_id]);
    $liked = true;
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM begeni WHERE podcast_id = ?");
$countStmt->execute([$podcast_id]);
$count = (int)$countStmt->fetchColumn();

echo json_encode(['liked' => $liked, 'count' => $count]);
