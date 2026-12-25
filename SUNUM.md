# E2 kısa sunum akışı

1. Ziyaretçi: soru listesine gir, kategori seç, cevapsız filtreyi aç.
2. Üye: örnek bir soru aç, görsel ekle, aynı soruda iki farklı cevabı
   sırayla kabul et. Yalnızca sonuncusunun işaretli kaldığını göster.
3. Yönetici: kategori düzenleme ve soru/cevap kaldırma ekranlarını göster.
4. Açıklama: soru kaydındaki accepted_answer_id yalnızca bir cevabı gösterir.
   Sunucu oturumdan soru sahibini kontrol eder. Cevabın aynı soruya ait
   olduğunu JOIN koşulu doğrular.
5. Cevapsız test: yeni bir soruyu filtrede göster, ilk cevabı gönder ve
   filtrenin o soruyu artık listelemediğini göster.
6. Yazdığın veya değiştirdiğin dosyaları ve çalıştırdığın testleri örneklerle açıkla.

Yerel deneme hesapları README'de. Canlı site yoksa en başta yerel sürümü
gösterdiğini belirt.
