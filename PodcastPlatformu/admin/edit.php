<?php
require_once '../database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM podcasts WHERE id = ?");
$stmt->execute([$id]);
$podcast = $stmt->fetch();

if (!$podcast) {
    header('Location: /admin/index.php');
    exit;
}

$mesaj = '';
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $ses_linki = trim($_POST['ses_linki'] ?? '');
    $yayin_tarihi = trim($_POST['yayin_tarihi'] ?? '');

    if (empty($baslik) || empty($kategori) || empty($aciklama) || empty($ses_linki) || empty($yayin_tarihi)) {
        $hata = 'Lütfen tüm zorunlu alanları doldurun.';
    } else {
        $kapak_gorseli = $podcast['kapak_gorseli'];

        if (isset($_FILES['kapak']) && $_FILES['kapak']['error'] === UPLOAD_ERR_OK) {
            $izin_verilen = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $mime = mime_content_type($_FILES['kapak']['tmp_name']);
            if (in_array($mime, $izin_verilen)) {
                $uzanti = pathinfo($_FILES['kapak']['name'], PATHINFO_EXTENSION);
                $yeni_ad = 'uploads/' . uniqid('podcast_') . '.' . $uzanti;
                $hedef = __DIR__ . '/../' . $yeni_ad;
                if (move_uploaded_file($_FILES['kapak']['tmp_name'], $hedef)) {
                    $kapak_gorseli = $yeni_ad;
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE podcasts SET baslik=?, kategori=?, aciklama=?, kapak_gorseli=?, ses_linki=?, yayin_tarihi=? WHERE id=?");
        $stmt->execute([$baslik, $kategori, $aciklama, $kapak_gorseli, $ses_linki, $yayin_tarihi, $id]);

        $podcast['baslik'] = $baslik;
        $podcast['kategori'] = $kategori;
        $podcast['aciklama'] = $aciklama;
        $podcast['ses_linki'] = $ses_linki;
        $podcast['yayin_tarihi'] = $yayin_tarihi;
        $podcast['kapak_gorseli'] = $kapak_gorseli;

        $mesaj = 'Podcast başarıyla güncellendi.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podcast Düzenle - PodWave</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="/index.php" class="logo">Pod<span>Wave</span></a>
        <ul class="nav-links">
            <li><a href="/index.php">Siteye Dön</a></li>
            <li><a href="/admin/index.php">Yönetim</a></li>
        </ul>
    </div>
</nav>

<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <h2>Panel</h2>
        <a href="/admin/index.php">Genel Bakış</a>
        <a href="/admin/add.php">Podcast Ekle</a>
        <a href="/index.php">Siteye Git</a>
    </aside>

    <main class="admin-icerik">
        <h1>Podcast Düzenle</h1>
        <p class="alt-baslik">"<?= htmlspecialchars($podcast['baslik']) ?>" düzenleniyor.</p>

        <?php if ($mesaj): ?>
            <div class="basari-mesaj"><?= htmlspecialchars($mesaj) ?></div>
        <?php endif; ?>
        <?php if ($hata): ?>
            <div class="hata-mesaj"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="POST" action="/admin/edit.php?id=<?= $id ?>" enctype="multipart/form-data" style="max-width: 650px;">
            <div class="form-group">
                <label for="baslik">Podcast Başlığı *</label>
                <input type="text" id="baslik" name="baslik" value="<?= htmlspecialchars($podcast['baslik']) ?>" required>
            </div>
            <div class="form-group">
                <label for="kategori">Kategori *</label>
                <input type="text" id="kategori" name="kategori" value="<?= htmlspecialchars($podcast['kategori']) ?>" required>
            </div>
            <div class="form-group">
                <label for="aciklama">Açıklama *</label>
                <textarea id="aciklama" name="aciklama" required><?= htmlspecialchars($podcast['aciklama']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="ses_linki">Ses Dosyası Linki *</label>
                <input type="url" id="ses_linki" name="ses_linki" value="<?= htmlspecialchars($podcast['ses_linki']) ?>" required>
            </div>
            <div class="form-group">
                <label for="yayin_tarihi">Yayın Tarihi *</label>
                <input type="date" id="yayin_tarihi" name="yayin_tarihi" value="<?= htmlspecialchars($podcast['yayin_tarihi']) ?>" required>
            </div>
            <div class="form-group">
                <label>Mevcut Kapak Görseli</label>
                <img src="/<?= htmlspecialchars($podcast['kapak_gorseli']) ?>"
                     alt="Kapak" style="width:90px; height:90px; object-fit:cover; border-radius:8px; border:1px solid var(--orta-gri); display:block; margin-bottom:10px;"
                     onerror="this.style.display='none'">
                <label for="kapak">Yeni Görsel Yükle (isteğe bağlı)</label>
                <input type="file" id="kapak" name="kapak" accept="image/*" style="cursor:pointer; margin-top:6px;">
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-mor">Kaydet</button>
                <a href="/admin/index.php" class="btn btn-outline">İptal</a>
            </div>
        </form>
    </main>
</div>

<script src="../script.js"></script>
</body>
</html>
