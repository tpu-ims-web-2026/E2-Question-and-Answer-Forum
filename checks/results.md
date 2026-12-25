# Test edilenler

## Yerel Windows kurulumu

PHP 8.4 ve MariaDB 11.8 ile Soru Meydanı ayağa kaldırıldı.
Tarayıcıda ana sayfa, cevapsız filtre, üye girişi, soru sayfasındaki kabul
kontrolleri ve çıkış denendi.

Yerel sunucuya gerçek isteklerle yönetici erişim kontrolü, kategori ekleme
ve silme, soru ekleme/düzenleme/silme, görsel boyutu sınırı, geçerli PNG
yükleme, HTML çıktısının kaçışlanması, ilk cevaptan sonra cevapsız listenin
güncellenmesi, yanıt ekleme ve silme, yetkisiz kabulün reddi, kabulün başka
cevaba aktarılması, form anahtarı ve kişisel kayıtlar doğrulandı.
Deneme soruları ve kategorisi kaldırıldı.

## Ek kontroller

PHP sözdizimi ve JavaScript sözdizimi kontrolü geçti. MariaDB üzerinde
örnek SQL içe aktarıldı; 8 veritabanı kontrolü geçti.

Teslim düzenlemesinde yalnızca ana sayfa başlığı ve açıklaması kısaltıldı;
iş kuralları ve SQL, test edilen sürümle aynı. InfinityFree üzerinde 22 web dosyası yüklendi. HTTPS ana sayfası, örnek
kayıtlar, üye girişi, cevapsız filtre ve yönetici paneli tarayıcıda doğrulandı.
GitHub yüklemesi ve ALMS teslimi yapılmadı.
