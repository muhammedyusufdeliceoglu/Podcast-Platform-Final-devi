<?php
require_once '../database.php';

$toplam = $pdo->query("SELECT COUNT(*) FROM podcasts")->fetchColumn();
$kategoriler_sayisi = $pdo->query("SELECT COUNT(DISTINCT kategori) FROM podcasts")->fetchColumn();
$mesajlar_sayisi = $pdo->query("SELECT COUNT(*) FROM iletisim")->fetchColumn();
$kullanici_sayisi = $pdo->query("SELECT COUNT(*) FROM kullanicilar")->fetchColumn();

$eklendi = isset($_GET['eklendi']);
$silindi = isset($_GET['silindi']);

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
    <title>Yönetim Paneli - PodWave</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="/index.php" class="logo">Pod<span>Wave</span></a>
        <ul class="nav-links">
            <li><a href="/index.php">Siteye Dön</a></li>
            <li><a href="/admin/index.php" class="aktif">Yönetim</a></li>
        </ul>
        <div class="nav-sag">
            <?php if (isLoggedIn()): ?>
                <span class="nav-kullanici"><?= htmlspecialchars(getCurrentUserName()) ?></span>
                <a href="/logout.php" class="btn btn-outline nav-btn">Çıkış</a>
            <?php else: ?>
                <a href="/login.php" class="btn btn-outline nav-btn">Giriş Yap</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>Panel</h2>
        <a href="/admin/index.php" class="aktif">Genel Bakış</a>
        <a href="/admin/add.php">Podcast Ekle</a>
        <a href="/index.php">Siteye Git</a>
    </aside>

    <main class="admin-icerik">
        <h1>Yönetim Paneli</h1>
        <p class="alt-baslik">Tüm podcast içeriklerini buradan yönetebilirsiniz.</p>

        <?php if ($eklendi): ?>
            <div class="basari-mesaj">Podcast başarıyla eklendi.</div>
        <?php endif; ?>
        <?php if ($silindi): ?>
            <div class="basari-mesaj">Podcast başarıyla silindi.</div>
        <?php endif; ?>

        <div class="kart-istatistik">
            <div class="ist-kart">
                <div class="sayi"><?= $toplam ?></div>
                <div class="etiket">Toplam Podcast</div>
            </div>
            <div class="ist-kart">
                <div class="sayi"><?= $kullanici_sayisi ?></div>
                <div class="etiket">Kayıtlı Kullanıcı</div>
            </div>
            <div class="ist-kart">
                <div class="sayi"><?= $mesajlar_sayisi ?></div>
                <div class="etiket">İletişim Mesajı</div>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
            <h2 style="font-size: 1.1rem;">Podcast Listesi</h2>
            <a href="/admin/add.php" class="btn btn-mor" style="font-size:0.88rem; padding:8px 18px;">+ Yeni Podcast</a>
        </div>

        <?php if (empty($podcasts)): ?>
            <p style="color: var(--acik-gri);">Henüz podcast eklenmemiş.</p>
        <?php else: ?>
        <table class="tablo">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Başlık</th>
                    <th>Kategori</th>
                    <th>Beğeni</th>
                    <th>Yayın Tarihi</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($podcasts as $p): ?>
                <tr>
                    <td style="color:var(--acik-gri);"><?= $p['id'] ?></td>
                    <td><?= htmlspecialchars($p['baslik']) ?></td>
                    <td><span class="kategori-badge"><?= htmlspecialchars($p['kategori']) ?></span></td>
                    <td style="color:var(--mor-acik);">♥ <?= (int)$p['begeni_sayisi'] ?></td>
                    <td style="color:var(--acik-gri);"><?= date('d.m.Y', strtotime($p['yayin_tarihi'])) ?></td>
                    <td>
                        <div class="eylem-linkler">
                            <a href="/admin/edit.php?id=<?= $p['id'] ?>" class="btn-duzenle">Düzenle</a>
                            <a href="/admin/delete.php?id=<?= $p['id'] ?>" class="btn-sil sil-onay">Sil</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </main>
</div>

<script src="../script.js"></script>
</body>
</html>
