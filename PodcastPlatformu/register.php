<?php
require_once 'database.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit;
}

$hata = '';
$basari = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici_adi = trim($_POST['kullanici_adi'] ?? '');
    $eposta = trim($_POST['eposta'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    $sifre2 = $_POST['sifre2'] ?? '';

    if (empty($kullanici_adi) || empty($eposta) || empty($sifre) || empty($sifre2)) {
        $hata = 'Lütfen tüm alanları doldurun.';
    } elseif (strlen($kullanici_adi) < 3) {
        $hata = 'Kullanıcı adı en az 3 karakter olmalıdır.';
    } elseif (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        $hata = 'Geçerli bir e-posta adresi girin.';
    } elseif (strlen($sifre) < 6) {
        $hata = 'Şifre en az 6 karakter olmalıdır.';
    } elseif ($sifre !== $sifre2) {
        $hata = 'Şifreler eşleşmiyor.';
    } else {
        $check = $pdo->prepare("SELECT id FROM kullanicilar WHERE kullanici_adi = ? OR eposta = ?");
        $check->execute([$kullanici_adi, $eposta]);
        if ($check->fetch()) {
            $hata = 'Bu kullanıcı adı veya e-posta zaten kullanılıyor.';
        } else {
            $hash = password_hash($sifre, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO kullanicilar (kullanici_adi, eposta, sifre) VALUES (?, ?, ?)");
            $stmt->execute([$kullanici_adi, $eposta, $hash]);

            $yeni_id = $pdo->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['kullanici_id'] = $yeni_id;
            $_SESSION['kullanici_adi'] = $kullanici_adi;

            header('Location: /index.php');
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
    <title>Kayıt Ol - PodWave</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include 'partials/nav.php'; ?>

<div class="sayfa-baslik">
    <div class="container">
        <h1>Kayıt Ol</h1>
        <p>Ücretsiz hesap oluştur, podcast yükle ve beğen</p>
    </div>
</div>

<section class="bolum">
    <div class="container">
        <div class="auth-form-wrapper">

            <?php if ($hata): ?>
                <div class="hata-mesaj"><?= htmlspecialchars($hata) ?></div>
            <?php endif; ?>

            <form method="POST" action="/register.php">
                <div class="form-group">
                    <label for="kullanici_adi">Kullanıcı Adı</label>
                    <input type="text" id="kullanici_adi" name="kullanici_adi" placeholder="kullanici_adi"
                           value="<?= isset($_POST['kullanici_adi']) ? htmlspecialchars($_POST['kullanici_adi']) : '' ?>"
                           minlength="3" required>
                </div>

                <div class="form-group">
                    <label for="eposta">E-posta</label>
                    <input type="email" id="eposta" name="eposta" placeholder="eposta@ornek.com"
                           value="<?= isset($_POST['eposta']) ? htmlspecialchars($_POST['eposta']) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="sifre">Şifre</label>
                    <input type="password" id="sifre" name="sifre" placeholder="En az 6 karakter" minlength="6" required>
                </div>

                <div class="form-group">
                    <label for="sifre2">Şifre Tekrar</label>
                    <input type="password" id="sifre2" name="sifre2" placeholder="Şifrenizi tekrar girin" required>
                </div>

                <button type="submit" class="btn btn-mor" style="width:100%; margin-bottom:14px;">Kayıt Ol</button>

                <p style="text-align:center; color:var(--acik-gri); font-size:0.9rem;">
                    Zaten hesabın var mı? <a href="/login.php" style="color:var(--mor-acik);">Giriş Yap</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<script src="/script.js"></script>
</body>
</html>
