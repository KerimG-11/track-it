# Track It

İnternet Programcılığı II projesi. Aylık ve yıllık düzenli ödemeleri tek yerde toplar.

## Çalışan özellikler

- Abonelik ekleme, listeleme, güncelleme, silme (fetch ile GET, POST, PATCH, DELETE)
- Genel bakış: bu ay/geçen ay ödeme grafiği ve bütçe çizgisi, özet, son ödemeler, 7 günlük yaklaşan ödemeler, kategori ve 6 aylık grafik
- Bildirim zili ve telefonda alt menü
- Deneme süresi uyarısı ve ücret değişikliği (zam/indirim) etiketi
- Hazır servisler, arama, filtreleme, sıralama, CSV indirme
- Ödeme takvimi
- Kayıt olma: benzersiz kullanıcı adı ve e-posta; her kullanıcı yalnızca kendi aboneliklerini görür
- Profil: ad, e-posta, aylık bütçe ve parola değiştirme
- Açık/koyu tema, mobil uyumlu arayüz
- `password_hash` / `password_verify`, PHP session, CSRF kontrolü ve PHP tarafında doğrulama

## Çalıştırma (PHP 8+)

Proje klasöründe (public, data ve tools görünmeli):

    php -S 127.0.0.1:8000 -t public

Adres: http://127.0.0.1:8000/

`php` komutu tanınmıyorsa:

- Windows / XAMPP: `& 'C:\xampp\php\php.exe' -S 127.0.0.1:8000 -t public`
- macOS / MAMP: `/Applications/MAMP/bin/php/php8.x.x/bin/php -S 127.0.0.1:8000 -t public` (sürüm klasörünü kendi bilgisayarınıza göre yazın)

Veritabanı kurulumu gerekmez.

## Deneme hesabı

Kullanıcı adı: `demo` · Parola: `Demo1234`

Profil sayfasından parola değiştirilirse `data/kullanicilar.json` da değişir.

## Veri dosyaları

- `data/abonelikler.json`: abonelik kayıtları (sentetik örnek veri)
- `data/kullanicilar.json`: kullanıcı bilgileri, bütçe ve parola hash'i

`data` klasörü `public` dışında olduğu için tarayıcıdan açılamaz.

## localStorage

`abonelik_tema`, `abonelik_arama`, `abonelik_kategoriFiltre`, `abonelik_durumFiltre`, `abonelik_siklikFiltre`, `abonelik_sirala`.
Parola veya oturum bilgisi saklanmaz.

## Bilinen eksikler

- Yalnızca TL desteklenir.
- E-posta/telefon ile ödeme bildirimi ve parola sıfırlama yoktur.
- Yerel bir ders uygulamasıdır; aynı anda yapılan yazmalar için ayrı bir koruma yoktur.
