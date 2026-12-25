# E2 teslim öncesi

1. ZIP'i çıkar. `E2_Report.pdf` iki sayfalık doldurulabilir rapor.
   Her üyenin adını, öğrenci numarasını, GitHub adını ve gerçekten yaptığı işi ekle.
   Canlı HTTPS adresi rapora işlendi. Doğrulanmış bir repo adresi yoksa bunu belirt.
2. Raporu kaydet ve yeniden açıp bilgilerin kaldığını kontrol et. `site/`,
   `database.sql` ve doldurulmuş PDF'yi aynı ZIP'te tut.
3. Kılavuzdaki adlandırma: `OgrenciNo_E2_Project.zip`. Gerçek DB parolası,
   `runtime/`, günlük dosyaları ya da yerel veritabanı klasörünü ekleme.
4. Doğru öğrenci hesabıyla ALMS'ye yükle. Yükleme ekranında dosyanın adını ve
   yükleme kaydını kontrol et. Bu paket ALMS'ye gönderilmedi.
5. Sunum için çalışan yerel kopyayı hazır tut. Canlı ve yerel test hesaplarının parolaları farklıdır. Canlı test parolalarını yalnızca öğrenciye ve değerlendiriciye özel ilet.

## GitHub'dan önce

Yalnızca doğrulanmış ders deposunu kullan. Katılımcılar yalnızca kendi
yaptıkları değişiklikleri ve testleri yazmalı; eski tarihli veya başkası
adına commit ekleme.

## İsteğe bağlı geliştirmeler

- Soru listesine “En yeni / En çok cevaplanan” seçeneği ekle. Sıralama
  alanını formdan alıp SQL'e aynen yapıştırma; iki izinli sorgu düzeninden
  birini seç. Ardından kategori ve cevapsız filtreyi birlikte dene.
- Bir cevap kabul edildiğinde onu diğer cevaplardan önce göster. Sıra
  değişse de yalnızca bir cevabın işaretli kaldığını ve kabul edilen cevap
  silinince işaretin temizlendiğini test et.

Değişiklik yaparsan ilgili dosyaları ve test sonuçlarını rapora ekle.
