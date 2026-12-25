# Soru Meydanı • E2 Q&A Forum

IMS207 / IMS301 için PHP ve MySQL ile geliştirilen soru-cevap forumu.

Canlı adres: https://sorumeydani-e2.42web.io/

## Windows'ta hızlı kurulum

1. PHP 8 ve MySQL/MariaDB çalıştır. XAMPP kullanıyorsan Denetim Masası'ndan Apache ve MySQL'i başlat.
2. phpMyAdmin'de `e2_forum` adlı boş bir veritabanı oluştur. **İçe Aktar** ile `database.sql` dosyasını seç.
   SQL dosyasını aynı veritabanına ikinci kez içe aktarma.
3. `site` klasörünü XAMPP'nin `htdocs` klasörüne `e2-forum` adıyla kopyala.
   XAMPP varsayılanı değilse, yalnızca `site/config.php` içindeki yerel ayarları düzelt.
4. Tarayıcıda `http://localhost/e2-forum/` aç.
   Alternatif: Bu ZIP'in çıkarıldığı klasörde `php -S localhost:8000 -t site`
   komutunu çalıştır ve `http://localhost:8000/` aç. MySQL yine ayrıca çalışmalı.
5. PHP'nin PDO MySQL ve Fileinfo eklentileri açık olmalı. Görsel yüklemek için
   `site/uploads` yazılabilir olmalı, PHP dosyası çalıştırmamalı.

### Yerel test hesapları (kurgusal)

| Rol | E-posta | Parola |
|---|---|---|
| Üye | uye@example.test | ForumUye!2026 |
| Yönetici | yonetici@example.test | ForumYonetici!2026 |

Varsayılan örnek parolalar uzak sunucuda kabul edilmez. Canlı test için yeni
geçici parolalar üret, PHP ile hash oluştur ve ilgili kullanıcıların
`password_hash` değerlerini özel sunucuda güncelle. Canlı yönetici parolasını
koda, GitHub'a veya herkese açık bir yere ekleme. Sunumdan sonra geçici hesapları kapat.
Örneğin güvenli bir yerel terminalde `php -r "echo password_hash(trim(fgets(STDIN)), PASSWORD_DEFAULT);"`
çalıştırıp parolayı gir. Çıkan hash, parola değildir.

## Yayın

- PHP 8, MySQL/MariaDB ve HTTPS sunan, anonim ziyaretçiye açık bir host kullan.
- Canlı veritabanına `database.sql` dosyasını içe aktar. Yalnızca `site/`
  içeriğini web köküne yükle. SQL, rapor ve kılavuz web kökünün dışında kalmalı.
- `config.php` canlı ayarlarını yalnızca sunucudaki kopyaya yaz. ZIP ve
  GitHub kopyasında `***` kalsın. `E2_DB_HOST`, `E2_DB_NAME`,
  `E2_DB_USER`, `E2_DB_PASS` ortam değişkenleri de desteklenir.
- HTTPS adresini ziyaretçi, üye ve yönetici olarak ayrı ayrı test et.
  CDN/proxy arkasında HTTPS kullanılıyorsa sunucunun PHP'ye HTTPS bilgisini doğru
  aktardığından emin ol. Host ve ders deposu bu paketle otomatik oluşturulmaz.

## Dosya haritası

- `index.php`, `questions.php`, `question.php`, `my.php`: ana sayfa, arama ve filtre,
  soru detayı, kişisel sorular ve kaydedilenler.
- `question-edit.php`: soru oluşturma/düzenleme ve en fazla 1 MB görsel.
- `answer.php`, `accept.php`: cevap ekleme, soru sahibinin tek bir cevabı kabul etmesi.
- `register.php`, `login.php`, `logout.php`: parolalı hesap ve oturum.
- `admin.php`, `moderate.php`: kategoriler, soru/cevap silme.
- `includes/`: PDO yardımcıları, oturum, ortak sayfa üstü ve altı.
- `assets/`: özgün harici CSS (Flexbox ve medya sorgusu), form doğrulaması ve karakter sayacı.

## Teslimden önce

`KONTROL.md` listesindeki testleri çalıştır. Rapordaki üye bilgilerini, depo ve canlı site adreslerini kontrol et. Her üyenin katkılarını ve kullandığı araçları ilgili tablolara yaz.

Her üye aynı paketi kendi öğrenci numarasıyla `OgrenciNo_E2_Project.zip` adı altında yükler.
