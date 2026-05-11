<?php
require_once 'database.php';

$liked_ids = [];
if (isLoggedIn()) {
    $ls = $pdo->prepare("SELECT podcast_id FROM begeni WHERE kullanici_id = ?");
    $ls->execute([getCurrentUserId()]);
    $liked_ids = array_column($ls->fetchAll(), 'podcast_id');
}

$kategoriler = $pdo->query("SELECT DISTINCT kategori FROM podcasts ORDER BY kategori")->fetchAll(PDO::FETCH_COLUMN);
$podcasts = $pdo->query("
    SELECT p.*, (SELECT COUNT(*) FROM begeni WHERE podcast_id = p.id) as begeni_sayisi
    FROM podcasts p
    ORDER BY p.yayin_tarihi DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podcastler - PodWave</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<?php include 'partials/nav.php'; ?>

<div class="sayfa-baslik">
    <div class="container">
        <h1>Tüm Podcastler</h1>
        <p>Kategorilere göre filtrele, istediğin podcast'i bul</p>
    </div>
</div>

<div class="filtre-alani">
    <div class="container">
        <button class="filtre-btn aktif" data-filtre="tumu">Tümü</button>
        <?php foreach ($kategoriler as $kat): ?>
        <button class="filtre-btn" data-filtre="<?= htmlspecialchars($kat) ?>"><?= htmlspecialchars($kat) ?></button>
        <?php endforeach; ?>
    </div>
</div>

<section class="bolum">
    <div class="container">
        <?php if (empty($podcasts)): ?>
            <p style="color: var(--acik-gri);">Henüz podcast eklenmemiş.</p>
        <?php else: ?>
        <div class="grid-4">
            <?php foreach ($podcasts as $podcast): ?>
            <?php $liked = in_array($podcast['id'], $liked_ids); ?>
            <div class="podcast-kart" data-kategori="<?= htmlspecialchars($podcast['kategori']) ?>">
                <img src="<?= htmlspecialchars($podcast['kapak_gorseli']) ?>"
                     alt="<?= htmlspecialchars($podcast['baslik']) ?>"
                     onerror="this.src='/images/default.svg'">
                <div class="kart-icerik">
                    <div class="kart-ust">
                        <span class="kategori-badge"><?= htmlspecialchars($podcast['kategori']) ?></span>
                        <button class="like-btn <?= $liked ? 'liked' : '' ?>"
                                data-id="<?= $podcast['id'] ?>"
                                title="<?= isLoggedIn() ? 'Beğen' : 'Beğenmek için giriş yapın' ?>">
                            <span class="heart-icon">♥</span>
                            <span class="like-count"><?= (int)$podcast['begeni_sayisi'] ?></span>
                        </button>
                    </div>
                    <h3><?= htmlspecialchars($podcast['baslik']) ?></h3>
                    <p><?= htmlspecialchars($podcast['aciklama']) ?></p>
                    <a href="/podcast-detail.php?id=<?= $podcast['id'] ?>" class="btn btn-outline">Detayı Gör</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<script src="/script.js"></script>
</body>
</html>
