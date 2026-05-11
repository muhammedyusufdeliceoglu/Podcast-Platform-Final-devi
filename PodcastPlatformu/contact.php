<?php
require_once 'database.php';

$mesaj = '';
$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isim = trim($_POST['isim'] ?? '');
    $eposta = trim($_POST['eposta'] ?? '');
    $msg = trim($_POST['mesaj'] ?? '');

    if (empty($isim) || empty($eposta) || empty($msg)) {
        $hata = 'Lütfen tüm alanları doldurun.';
    } elseif (!filter_var($eposta, FILTER_VALIDATE_EMAIL)) {
        $hata = 'Geçerli bir e-posta adresi girin.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO iletisim (isim, eposta, mesaj) VALUES (?, ?, ?)");
        $stmt->execute([$isim, $eposta, $msg]);
        $mesaj = 'Mesajınız başarıyla gönderildi. En kısa sürede size dönüş yapacağız.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim - PodWave</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<?php include 'partials/nav.php'; ?>

<div class="sayfa-baslik">
    <div class="container">
        <h1>İletişim</h1>
        <p>Görüş, öneri veya sorularınız için bize yazın</p>
    </div>
</div>

<section class="bolum">
    <div class="container">
        <div class="iletisim-form-wrapper">

            <?php if ($mesaj): ?>
                <div class="basari-mesaj"><?= htmlspecialchars($mesaj) ?></div>
            <?php endif; ?>

            <?php if ($hata): ?>
                <div class="hata-mesaj"><?= htmlspecialchars($hata) ?></div>
            <?php endif; ?>

            <form method="POST" action="/contact.php">
                <div class="form-group">
                    <label for="isim">Adınız Soyadınız</label>
                    <input type="text" id="isim" name="isim" placeholder="Adınızı girin"
                           value="<?= isset($_POST['isim']) ? htmlspecialchars($_POST['isim']) : (isLoggedIn() ? htmlspecialchars(getCurrentUserName()) : '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="eposta">E-posta Adresiniz</label>
                    <input type="email" id="eposta" name="eposta" placeholder="eposta@ornek.com"
                           value="<?= isset($_POST['eposta']) ? htmlspecialchars($_POST['eposta']) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="mesaj">Mesajınız</label>
                    <textarea id="mesaj" name="mesaj" placeholder="Mesajınızı buraya yazın..." required><?= isset($_POST['mesaj']) ? htmlspecialchars($_POST['mesaj']) : '' ?></textarea>
                </div>

                <button type="submit" class="btn btn-mor" style="width: 100%;">Gönder</button>
            </form>
        </div>
    </div>
</section>

<?php include 'partials/footer.php'; ?>
<script src="/script.js"></script>
</body>
</html>
