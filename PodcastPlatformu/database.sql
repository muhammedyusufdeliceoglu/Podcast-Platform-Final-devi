-- PodWave Veritabanı
-- Bu proje SQLite kullanmaktadır. MySQL ile kullanmak isteyenler bu dosyayı import edebilir.

CREATE TABLE IF NOT EXISTS `podcasts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `baslik` VARCHAR(255) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `aciklama` TEXT NOT NULL,
  `kapak_gorseli` VARCHAR(255) DEFAULT 'images/default.svg',
  `ses_linki` VARCHAR(500) NOT NULL,
  `yayin_tarihi` DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `iletisim` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `isim` VARCHAR(100) NOT NULL,
  `eposta` VARCHAR(150) NOT NULL,
  `mesaj` TEXT NOT NULL,
  `tarih` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `podcasts` (`baslik`, `kategori`, `aciklama`, `kapak_gorseli`, `ses_linki`, `yayin_tarihi`) VALUES
('Teknoloji ve Gelecek', 'Teknoloji', 'Yapay zeka, robotik ve geleceğin dünyasını konuşuyoruz. Her bölümde farklı bir konuya odaklanıyoruz.', 'images/podcast1.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', '2024-01-15'),
('Girişimcilik Hikayeleri', 'İş Dünyası', 'Başarılı girişimcilerin yolculuklarını ve deneyimlerini dinliyoruz.', 'images/podcast2.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3', '2024-02-10'),
('Tarihten Sayfalar', 'Tarih', 'Türk ve dünya tarihinden ilginç olayları ve hikayeleri ele alıyoruz.', 'images/podcast3.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3', '2024-03-05'),
('Sağlıklı Yaşam', 'Sağlık', 'Beslenme, egzersiz ve zihinsel sağlık üzerine uzman görüşleri.', 'images/podcast4.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3', '2024-03-20'),
('Bilim ve Merak', 'Bilim', 'Gündelik hayatımızda bilimin nasıl bir rol oynadığını keşfediyoruz.', 'images/podcast5.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3', '2024-04-01'),
('Müzik ve Sanat', 'Sanat', 'Müzisyenler, sanatçılar ve kültür üzerine derinlemesine sohbetler.', 'images/podcast6.svg', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3', '2024-04-15');
