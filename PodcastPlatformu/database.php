<?php
require_once __DIR__ . '/session.php';

$db_path = __DIR__ . '/database.sqlite';
$pdo = new PDO('sqlite:' . $db_path);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$pdo->exec("CREATE TABLE IF NOT EXISTS podcasts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    baslik TEXT NOT NULL,
    kategori TEXT NOT NULL,
    aciklama TEXT NOT NULL,
    kapak_gorseli TEXT DEFAULT 'images/default.svg',
    ses_linki TEXT NOT NULL,
    yayin_tarihi DATE NOT NULL,
    yuklayan_id INTEGER DEFAULT NULL
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS iletisim (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    isim TEXT NOT NULL,
    eposta TEXT NOT NULL,
    mesaj TEXT NOT NULL,
    tarih DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS kullanicilar (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kullanici_adi TEXT UNIQUE NOT NULL,
    eposta TEXT UNIQUE NOT NULL,
    sifre TEXT NOT NULL,
    kayit_tarihi DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS begeni (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    kullanici_id INTEGER NOT NULL,
    podcast_id INTEGER NOT NULL,
    UNIQUE(kullanici_id, podcast_id)
)");

$count = $pdo->query("SELECT COUNT(*) FROM podcasts")->fetchColumn();
if ($count == 0) {
    $sample = [
        ['Teknoloji ve Gelecek', 'Teknoloji', 'Yapay zeka, robotik ve geleceğin dünyasını konuşuyoruz. Her bölümde farklı bir konuya odaklanıyoruz.', 'images/podcast1.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', '2024-01-15'],
        ['Girişimcilik Hikayeleri', 'İş Dünyası', 'Başarılı girişimcilerin yolculuklarını ve deneyimlerini dinliyoruz.', 'images/podcast2.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3', '2024-02-10'],
        ['Tarihten Sayfalar', 'Tarih', 'Türk ve dünya tarihinden ilginç olayları ve hikayeleri ele alıyoruz.', 'images/podcast3.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3', '2024-03-05'],
        ['Sağlıklı Yaşam', 'Sağlık', 'Beslenme, egzersiz ve zihinsel sağlık üzerine uzman görüşleri.', 'images/podcast4.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3', '2024-03-20'],
        ['Bilim ve Merak', 'Bilim', 'Gündelik hayatımızda bilimin nasıl bir rol oynadığını keşfediyoruz.', 'images/podcast5.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3', '2024-04-01'],
        ['Müzik ve Sanat', 'Sanat', 'Müzisyenler, sanatçılar ve kültür üzerine derinlemesine sohbetler.', 'images/podcast6.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3', '2024-04-15'],
    ];
    $stmt = $pdo->prepare("INSERT INTO podcasts (baslik, kategori, aciklama, kapak_gorseli, ses_linki, yayin_tarihi) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($sample as $row) {
        $stmt->execute($row);
    }
}
