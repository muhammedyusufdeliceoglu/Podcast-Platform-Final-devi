<?php
require_once 'database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM podcasts WHERE id = ?");
$stmt->execute([$id]);
$podcast = $stmt->fetch();

if (!$podcast) {
    header('Location: /podcasts.php');
    exit;
}

$liked = false;
if (isLoggedIn()) {
    $ls = $pdo->prepare("SELECT id FROM begeni WHERE kullanici_id = ? AND podcast_id = ?");
    $ls->execute([getCurrentUserId(), $id]);
    $liked = (bool)$ls->fetch();
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM begeni WHERE podcast_id = ?");
$countStmt->execute([$id]);
$begeni_sayisi = (int)$countStmt->fetchColumn();

$benzerler = $pdo->prepare("
    SELECT p.*, (SELECT COUNT(*) FROM begeni WHERE podcast_id = p.id) as begeni_sayisi
    FROM podcasts p
    WHERE p.kategori = ? AND p.id != ?
    LIMIT 3
");
$benzerler->execute([$podcast['kategori'], $id]);
$benzer_podcastler = $benzerler->fetchAll();

$liked_ids = [];
if (isLoggedIn() && !empty($benzer_podcastler)) {
    $lbs = $pdo->prepare("SELECT podcast_id FROM begeni WHERE kullanici_id = ?");
    $lbs->execute([getCurrentUserId()]);
    $liked_ids = array_column($lbs->fetchAll(), 'podcast_id');
}

$yuklendi = isset($_GET['yuklendi']) && $_GET['yuklendi'] == 1;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($podcast['baslik']) ?> - PodWave</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<?php include 'partials/nav.php'; ?>

<section class="detay-alani">
    <div class="container">
        <?php if ($yuklendi): ?>
            <div class="basari-mesaj" style="margin-bottom:20px;">Podcast başarıyla yüklendi!</div>
        <?php endif; ?>

        <a href="/podcasts.php" style="color: var(--acik-gri); font-size: 0.9rem; display: inline-block; margin-bottom: 28px;">← Tüm Podcastler</a>

        <div class="detay-grid">
            <div class="detay-resim">
                <img src="<?= htmlspecialchars($podcast['kapak_gorseli']) ?>"
                     alt="<?= htmlspecialchars($podcast['baslik']) ?>"
                     onerror="this.src='/images/default.svg'">
            </div>

            <div class="detay-bilgi">
                <div class="meta">
                    <span class="kategori-badge"><?= htmlspecialchars($podcast['kategori']) ?></span>
                    <span class="tarih"><?= date('d.m.Y', strtotime($podcast['yayin_tarihi'])) ?></span>
                </div>

                <h1><?= htmlspecialchars($podcast['baslik']) ?></h1>

                <div class="detay-like-alani">
                    <button class="like-btn like-btn-buyuk <?= $liked ? 'liked' : '' ?>"
                            data-id="<?= $podcast['id'] ?>"
                            title="<?= isLoggedIn() ? 'Beğen' : 'Beğenmek için giriş yapın' ?>">
                        <span class="heart-icon">♥</span>
                        <span class="like-count"><?= $begeni_sayisi ?></span>
                        <span class="like-label"><?= $liked ? 'Beğenildi' : 'Beğen' ?></span>
                    </button>
                </div>

                <p class="aciklama"><?= nl2br(htmlspecialchars($podcast['aciklama'])) ?></p>

                <div class="audio-player">
                    <h3>Dinle</h3>
                    <?php if (!empty($podcast['ses_linki'])): ?>
                        <?php
                        $mp3_uzantilari = ['mp3', 'ogg', 'wav', 'm4a'];
                        $uzanti = strtolower(pathinfo($podcast['ses_linki'], PATHINFO_EXTENSION));
                        $is_audio = in_array($uzanti, $mp3_uzantilari) || strpos($podcast['ses_linki'], '/uploads/ses_') !== false;
                        if ($is_audio):
                        ?>
                        <audio controls>
                            <source src="<?= htmlspecialchars($podcast['ses_linki']) ?>" type="audio/mpeg">
                            Tarayıcınız ses oynatmayı desteklemiyor.
                        </audio>
                        <?php else: ?>
                        <a href="<?= htmlspecialchars($podcast['ses_linki']) ?>" target="_blank" class="btn btn-mor" style="display:inline-block; margin-top: 8px;">Podcast'i Dinle →</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <p style="color: var(--acik-gri); font-size: 0.9rem;">Ses dosyası henüz eklenmemiş.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($benzer_podcastler)): ?>
        <div style="margin-top: 60px;">
            <h2 class="bolum-baslik">Benzer Podcastler</h2>
            <p class="bolum-alt-baslik"><?= htmlspecialchars($podcast['kategori']) ?> kategorisinden diğer podcastler</p>
            <div class="grid-3">
                <?php foreach ($benzer_podcastler as $b): ?>
                <?php $b_liked = in_array($b['id'], $liked_ids); ?>
                <div class="podcast-kart">
                    <img src="<?= htmlspecialchars($b['kapak_gorseli']) ?>"
                         alt="<?= htmlspecialchars($b['baslik']) ?>"
                         onerror="this.src='/images/default.svg'">
                    <div class="kart-icerik">
                        <div class="kart-ust">
                            <span class="kategori-badge"><?= htmlspecialchars($b['kategori']) ?></span>
                            <button class="like-btn <?= $b_liked ? 'liked' : '' ?>"
                                    data-id="<?= $b['id'] ?>">
                                <span class="heart-icon">♥</span>
                                <span class="like-count"><?= (int)$b['begeni_sayisi'] ?></span>
                            </button>
                        </div>
                        <h3><?= htmlspecialchars($b['baslik']) ?></h3>
                        <p><?= htmlspecialchars($b['aciklama']) ?></p>
                        <a href="/podcast-detail.php?id=<?= $b['id'] ?>" class="btn btn-outline">Detayı Gör</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<script src="/script.js"></script>
</body>
</html>
