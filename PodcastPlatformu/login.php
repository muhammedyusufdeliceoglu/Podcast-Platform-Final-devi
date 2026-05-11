<?php
require_once 'database.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit;
}

$hata = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '/index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $giris = trim($_POST['giris'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    $redirect = $_POST['redirect'] ?? '/index.php';

    if (empty($giris) || empty($sifre)) {
        $hata = 'Lütfen tüm alanları doldurun.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM kullanicilar WHERE kullanici_adi = ? OR eposta = ?");
        $stmt->execute([$giris, $giris]);
        $kullanici = $stmt->fetch();

        if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
            session_regenerate_id(true);
            $_SESSION['kullanici_id'] = $kullanici['id'];
            $_SESSION['kullanici_adi'] = $kullanici['kullanici_adi'];

            header('Location: ' . $redirect);
            exit;
        } else {
            $hata = 'Kullanıcı adı/e-posta veya şifre hatalı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - PodWave</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<?php include 'partials/nav.php'; ?>

<div class="sayfa-baslik">
    <div class="container">
        <h1>Giriş Yap</h1>
        <p>Hesabına giriş yap, like at ve podcast yükle</p>
    </div>
</div>

<section class="bolum">
    <div class="container">
        <div class="auth-form-wrapper">

            <?php if ($hata): ?>
                <div class="hata-mesaj"><?= htmlspecialchars($hata) ?></div>
            <?php endif; ?>

            <form method="POST" action="/login.php">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">

                <div class="form-group">
                    <label for="giris">Kullanıcı Adı veya E-posta</label>
                    <input type="text" id="giris" name="giris" placeholder="kullanici_adi veya eposta@ornek.com"
                           value="<?= isset($_POST['giris']) ? htmlspecialchars($_POST['giris']) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="sifre">Şifre</label>
                    <input type="password" id="sifre" name="sifre" placeholder="Şifreniz" required>
                </div>

                <button type="submit" class="btn btn-mor" style="width:100%; margin-bottom:14px;">Giriş Yap</button>

                <p style="text-align:center; color:var(--acik-gri); font-size:0.9rem;">
                    Hesabın yok mu? <a href="/register.php" style="color:var(--mor-acik);">Kayıt Ol</a>
                </p>
            </form>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<script src="/script.js"></script>
</body>
</html>
