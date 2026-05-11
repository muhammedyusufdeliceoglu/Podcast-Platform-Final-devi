<?php
require_once '../database.php';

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
        $kapak_gorseli = 'images/default.svg';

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

        $stmt = $pdo->prepare("INSERT INTO podcasts (baslik, kategori, aciklama, kapak_gorseli, ses_linki, yayin_tarihi) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$baslik, $kategori, $aciklama, $kapak_gorseli, $ses_linki, $yayin_tarihi]);

        header('Location: /admin/index.php?eklendi=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podcast Ekle - PodWave</title>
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
        <a href="/admin/add.php" class="aktif">Podcast Ekle</a>
        <a href="/index.php">Siteye Git</a>
    </aside>

    <main class="admin-icerik">
        <h1>Yeni Podcast Ekle</h1>
        <p class="alt-baslik">Forma bilgileri girerek yeni podcast ekleyebilirsiniz.</p>

        <?php if ($hata): ?>
            <div class="hata-mesaj"><?= htmlspecialchars($hata) ?></div>
        <?php endif; ?>

        <form method="POST" action="/admin/add.php" enctype="multipart/form-data" style="max-width: 650px;">
            <div class="form-group">
                <label for="baslik">Podcast Başlığı *</label>
                <input type="text" id="baslik" name="baslik" placeholder="Podcast adını girin"
                       value="<?= isset($_POST['baslik']) ? htmlspecialchars($_POST['baslik']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="kategori">Kategori *</label>
                <input type="text" id="kategori" name="kategori" placeholder="Örn: Teknoloji, Tarih, Sağlık"
                       value="<?= isset($_POST['kategori']) ? htmlspecialchars($_POST['kategori']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="aciklama">Açıklama *</label>
                <textarea id="aciklama" name="aciklama" placeholder="Podcast hakkında kısa bir açıklama..." required><?= isset($_POST['aciklama']) ? htmlspecialchars($_POST['aciklama']) : '' ?></textarea>
            </div>
            <div class="form-group">
                <label for="ses_linki">Ses Dosyası Linki *</label>
                <input type="url" id="ses_linki" name="ses_linki" placeholder="https://..."
                       value="<?= isset($_POST['ses_linki']) ? htmlspecialchars($_POST['ses_linki']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="yayin_tarihi">Yayın Tarihi *</label>
                <input type="date" id="yayin_tarihi" name="yayin_tarihi"
                       value="<?= isset($_POST['yayin_tarihi']) ? htmlspecialchars($_POST['yayin_tarihi']) : date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label for="kapak">Kapak Görseli</label>
                <input type="file" id="kapak" name="kapak" accept="image/*" style="cursor:pointer;">
                <p style="color:var(--acik-gri); font-size:0.82rem; margin-top:5px;">Yüklemezseniz varsayılan görsel kullanılır.</p>
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-mor">Podcast Ekle</button>
                <a href="/admin/index.php" class="btn btn-outline">İptal</a>
            </div>
        </form>
    </main>
</div>

<script src="../script.js"></script>
</body>
</html>
