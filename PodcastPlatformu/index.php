<?php
require_once 'database.php';

$liked_ids = [];
if (isLoggedIn()) {
    $ls = $pdo->prepare("SELECT podcast_id FROM begeni WHERE kullanici_id = ?");
    $ls->execute([getCurrentUserId()]);
    $liked_ids = array_column($ls->fetchAll(), 'podcast_id');
}

$son_podcastler = $pdo->query("
    SELECT p.*, (SELECT COUNT(*) FROM begeni WHERE podcast_id = p.id) as begeni_sayisi
    FROM podcasts p
    ORDER BY p.yayin_tarihi DESC
    LIMIT 6
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PodWave - Podcast Platformu</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<?php include 'partials/nav.php'; ?>

<section class="hero">
    <div class="container">
        <h1>Sevdiğin Podcastleri <span>Keşfet</span></h1>
        <p>Teknoloji, tarih, bilim, sanat ve daha fazlası. En iyi podcastler bir arada, ücretsiz.</p>
        <a href="/podcasts.php" class="btn btn-mor">Podcastleri Gör</a>
    </div>
</section>

<section class="bolum">
    <div class="container">
        <h2 class="bolum-baslik">Son Eklenen Podcastler</h2>
        <p class="bolum-alt-baslik">En yeni içerikleri hemen keşfet</p>

        <?php if (empty($son_podcastler)): ?>
            <p style="color: var(--acik-gri);">Henüz podcast eklenmemiş.</p>
        <?php else: ?>
        <div class="grid-3">
            <?php foreach ($son_podcastler as $podcast): ?>
            <?php $liked = in_array($podcast['id'], $liked_ids); ?>
            <div class="podcast-kart">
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

        <div style="text-align:center; margin-top: 36px;">
            <a href="/podcasts.php" class="btn btn-mor">Tüm Podcastler</a>
        </div>
    </div>
</section>

<section class="hakkimizda" id="hakkimizda">
    <div class="container">
        <div class="icerik">
            <h2 class="bolum-baslik">Hakkımızda</h2>
            <p>PodWave, Türkçe podcast içeriklerini tek çatı altında toplamak için kurulmuş bir platformdur. Amacımız, kaliteli sesli içerikleri dinleyicilerle buluşturmak ve her geçen gün büyüyen podcast topluluğuna katkı sağlamaktır.</p>
            <p>Teknoloji, bilim, tarih, sağlık ve sanat gibi farklı kategorilerde içerikler bulabilirsin. Dinlemek istediğin podcastleri keşfet, favorilerini beğen ve yeni bölümleri kaçırma.</p>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<script src="/script.js"></script>
</body>
</html>
