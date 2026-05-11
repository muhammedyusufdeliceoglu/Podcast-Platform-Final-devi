<?php
require_once 'database.php';
requireLogin();

$hata = '';
$basari = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $baslik = trim($_POST['baslik'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $aciklama = trim($_POST['aciklama'] ?? '');
    $ses_linki = trim($_POST['ses_linki'] ?? '');
    $yayin_tarihi = trim($_POST['yayin_tarihi'] ?? '');

    if (empty($baslik) || empty($kategori) || empty($aciklama) || empty($yayin_tarihi)) {
        $hata = 'Lütfen tüm zorunlu alanları doldurun.';
    } elseif (empty($ses_linki) && empty($_FILES['ses_dosyasi']['name'])) {
        $hata = 'Bir ses dosyası yükleyin ya da ses linki girin.';
    } else {
        $kapak_gorseli = 'images/default.svg';
        $ses_url = $ses_linki;

        if (isset($_FILES['kapak']) && $_FILES['kapak']['error'] === UPLOAD_ERR_OK) {
            $izin_gorsel = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $mime = mime_content_type($_FILES['kapak']['tmp_name']);
            if (in_array($mime, $izin_gorsel)) {
                $uzanti = pathinfo($_FILES['kapak']['name'], PATHINFO_EXTENSION);
                $ad = 'uploads/kapak_' . uniqid() . '.' . $uzanti;
                if (move_uploaded_file($_FILES['kapak']['tmp_name'], __DIR__ . '/' . $ad)) {
                    $kapak_gorseli = $ad;
                }
            }
        }

        if (isset($_FILES['ses_dosyasi']) && $_FILES['ses_dosyasi']['error'] === UPLOAD_ERR_OK) {
            $izin_ses = ['audio/mpeg', 'audio/mp3', 'audio/ogg', 'audio/wav', 'audio/x-wav'];
            $mime = mime_content_type($_FILES['ses_dosyasi']['tmp_name']);
            if (in_array($mime, $izin_ses)) {
                $uzanti = pathinfo($_FILES['ses_dosyasi']['name'], PATHINFO_EXTENSION);
                $ad = 'uploads/ses_' . uniqid() . '.' . $uzanti;
                if (move_uploaded_file($_FILES['ses_dosyasi']['tmp_name'], __DIR__ . '/' . $ad)) {
                    $ses_url = '/' . $ad;
                }
            } else {
                $hata = 'Geçersiz ses dosyası formatı. MP3, OGG veya WAV desteklenir.';
            }
        }

        if (empty($hata) && !empty($ses_url)) {
            $stmt = $pdo->prepare("INSERT INTO podcasts (baslik, kategori, aciklama, kapak_gorseli, ses_linki, yayin_tarihi, yuklayan_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$baslik, $kategori, $aciklama, $kapak_gorseli, $ses_url, $yayin_tarihi, getCurrentUserId()]);
            $yeni_id = $pdo->lastInsertId();

            header('Location: /podcast-detail.php?id=' . $yeni_id . '&yuklendi=1');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podcast Yükle - PodWave</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include 'partials/nav.php'; ?>

<div class="sayfa-baslik">
    <div class="container">
        <h1>Podcast Yükle</h1>
        <p>Kendi podcast'ini platforma ekle</p>
    </div>
</div>

<section class="bolum">
    <div class="container">
        <div class="iletisim-form-wrapper">

            <?php if ($hata): ?>
                <div class="hata-mesaj"><?= htmlspecialchars($hata) ?></div>
            <?php endif; ?>

            <form method="POST" action="/upload.php" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="baslik">Podcast Başlığı *</label>
                    <input type="text" id="baslik" name="baslik" placeholder="Podcast adını girin"
                           value="<?= isset($_POST['baslik']) ? htmlspecialchars($_POST['baslik']) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori *</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">Kategori seçin...</option>
                        <?php
                        $kategoriler = ['Teknoloji', 'Bilim', 'Tarih', 'Sağlık', 'İş Dünyası', 'Sanat', 'Spor', 'Eğitim', 'Eğlence', 'Diğer'];
                        foreach ($kategoriler as $k):
                            $selected = (isset($_POST['kategori']) && $_POST['kategori'] === $k) ? 'selected' : '';
                        ?>
                        <option value="<?= $k ?>" <?= $selected ?>><?= $k ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="aciklama">Açıklama *</label>
                    <textarea id="aciklama" name="aciklama" placeholder="Podcast hakkında kısa bir açıklama yazın..." required><?= isset($_POST['aciklama']) ? htmlspecialchars($_POST['aciklama']) : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label>Ses Dosyası</label>
                    <div class="ses-secenekler">
                        <div style="margin-bottom:10px;">
                            <label for="ses_dosyasi" style="font-size:0.85rem; color:var(--mor-acik); margin-bottom:5px; display:block;">Dosya Yükle (MP3, OGG, WAV)</label>
                            <input type="file" id="ses_dosyasi" name="ses_dosyasi" accept="audio/mp3,audio/mpeg,audio/ogg,audio/wav" style="cursor:pointer;">
                        </div>
                        <div style="text-align:center; color:var(--acik-gri); margin:10px 0; font-size:0.85rem;">— ya da —</div>
                        <div>
                            <label for="ses_linki" style="font-size:0.85rem; color:var(--mor-acik); margin-bottom:5px; display:block;">Ses Linki (Spotify, SoundCloud, direkt MP3 URL)</label>
                            <input type="url" id="ses_linki" name="ses_linki" placeholder="https://..."
                                   value="<?= isset($_POST['ses_linki']) ? htmlspecialchars($_POST['ses_linki']) : '' ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="yayin_tarihi">Yayın Tarihi *</label>
                    <input type="date" id="yayin_tarihi" name="yayin_tarihi"
                           value="<?= isset($_POST['yayin_tarihi']) ? htmlspecialchars($_POST['yayin_tarihi']) : date('Y-m-d') ?>" required>
                </div>

                <div class="form-group">
                    <label for="kapak">Kapak Görseli (isteğe bağlı)</label>
                    <input type="file" id="kapak" name="kapak" accept="image/*" style="cursor:pointer;">
                    <p style="color:var(--acik-gri); font-size:0.82rem; margin-top:5px;">Yüklemezseniz varsayılan görsel kullanılır.</p>
                </div>

                <div style="display:flex; gap:12px;">
                    <button type="submit" class="btn btn-mor">Podcast Yükle</button>
                    <a href="/podcasts.php" class="btn btn-outline">İptal</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<script src="/script.js"></script>
</body>
</html>
