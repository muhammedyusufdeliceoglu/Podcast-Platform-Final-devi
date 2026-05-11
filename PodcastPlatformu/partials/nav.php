<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <div class="container">
        <a href="/index.php" class="logo">Pod<span>Wave</span></a>
        <ul class="nav-links">
            <li><a href="/index.php" <?= $current === 'index.php' ? 'class="aktif"' : '' ?>>Ana Sayfa</a></li>
            <li><a href="/podcasts.php" <?= $current === 'podcasts.php' ? 'class="aktif"' : '' ?>>Podcastler</a></li>
            <li><a href="/index.php#hakkimizda">Hakkımızda</a></li>
            <li><a href="/contact.php" <?= $current === 'contact.php' ? 'class="aktif"' : '' ?>>İletişim</a></li>
        </ul>
        <div class="nav-sag">
            <?php if (isLoggedIn()): ?>
                <span class="nav-kullanici"><?= htmlspecialchars(getCurrentUserName()) ?></span>
                <a href="/upload.php" class="btn btn-mor nav-btn">+ Podcast Yükle</a>
                <a href="/logout.php" class="btn btn-outline nav-btn">Çıkış</a>
            <?php else: ?>
                <a href="/login.php" class="btn btn-outline nav-btn">Giriş Yap</a>
                <a href="/register.php" class="btn btn-mor nav-btn">Kayıt Ol</a>
            <?php endif; ?>
        </div>
        <button class="hamburger" aria-label="Menü">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
