# Podcast Platformu Final Proje Ödevi

Türkçe podcast içeriklerini listeleyen, detay sayfaları ve yönetim paneli sunan bir web uygulaması.

## Teknolojiler

- PHP 8+
- SQLite (ya da MySQL, `database.sql` dosyasıyla)
- HTML5 / CSS3
- JavaScript (vanilla)

## Kurulum

### 1. Gereksinimleri Karşıla

- PHP 8.0 veya üzeri
- PHP PDO ve SQLite eklentileri etkin olmalı

### 2. Projeyi İndir

```bash
git clone https://github.com/kullanici/podwave.git
cd podwave
```

### 3. Sunucuyu Başlat

Yerel geliştirme için PHP'nin yerleşik sunucusunu kullanabilirsin:

```bash
php -S localhost:8000
```

Tarayıcıda aç: `http://localhost:8000`

### 4. Veritabanı

Proje SQLite kullanmaktadır. İlk çalıştırmada `database.php` dosyası otomatik olarak:
- `database.sqlite` dosyasını oluşturur
- Gerekli tabloları kurar
- Örnek podcast verilerini ekler

Herhangi bir manuel kurulum gerekmez.

### MySQL Kullanımı (İsteğe Bağlı)

MySQL tercih edersen `database.sql` dosyasını veritabanına import et, ardından `database.php` dosyasındaki bağlantı satırını şu şekilde değiştir:

```php
$pdo = new PDO('mysql:host=localhost;dbname=podwave;charset=utf8mb4', 'kullanici', 'sifre');
```

## Dosya Yapısı

```
podwave/
├── index.php           → Ana sayfa
├── podcasts.php        → Podcast listeleme
├── podcast-detail.php  → Podcast detay sayfası
├── contact.php         → İletişim formu
├── database.php        → Veritabanı bağlantısı
├── style.css           → Stil dosyası
├── script.js           → JavaScript
├── database.sql        → MySQL için SQL dosyası
├── admin/
│   ├── index.php       → Yönetim paneli ana sayfa
│   ├── add.php         → Podcast ekleme
│   ├── edit.php        → Podcast düzenleme
│   └── delete.php      → Podcast silme
├── uploads/            → Yüklenen kapak görselleri
└── images/             → Varsayılan görseller
```

## Sayfalar

| Sayfa | URL |
|-------|-----|
| Ana Sayfa | `/index.php` |
| Podcastler | `/podcasts.php` |
| Podcast Detay | `/podcast-detail.php?id=1` |
| İletişim | `/contact.php` |
| Yönetim Paneli | `/admin/index.php` |

## Özellikler

- Podcast listeleme ve detay sayfası
- Kategoriye göre filtreleme
- Ses dosyası oynatıcı
- İletişim formu
- Admin paneli (ekleme, düzenleme, silme)
- Responsive tasarım (mobil uyumlu)
- SQLite ile kolay kurulum

## Notlar

- `uploads/` klasörünün yazma iznine sahip olması gerekir
- Ses linkleri için harici URL kullanılabilir (Spotify, SoundCloud vb.)
- Admin paneline giriş kısıtlaması eklenmek istenirse `session_start()` ve basit şifre kontrolü eklenebilir
