<?php
require_once __DIR__ . '/../oturum.php';
require_once __DIR__ . '/veri.php';

function yanit($veri, int $kod = 200): void
{
    http_response_code($kod);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($veri, JSON_UNESCAPED_UNICODE);
    exit;
}

oturumuBaslat();
if (!isset($_SESSION['kullanici_id'])) {
    yanit(['mesaj' => 'Önce giriş yapmalısınız.'], 401);
}

$yontem = $_SERVER['REQUEST_METHOD'];
if (!in_array($yontem, ['GET', 'PATCH'], true)) {
    header('Allow: GET, PATCH');
    yanit(['mesaj' => 'Bu yöntem desteklenmiyor.'], 405);
}

try {
    $kullanicilar = kullanicilariOku();
    $indeks = null;
    foreach ($kullanicilar as $i => $kayit) {
        if ($kayit['id'] === $_SESSION['kullanici_id']) {
            $indeks = $i;
        }
    }
    if ($indeks === null) {
        yanit(['mesaj' => 'Kullanıcı bulunamadı.'], 404);
    }
    $kullanici = $kullanicilar[$indeks];

    if ($yontem === 'PATCH') {
        if (!csrfGecerli($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
            yanit(['mesaj' => 'İstek doğrulanamadı.'], 403);
        }
        $girdi = json_decode(file_get_contents('php://input'));
        if (!$girdi instanceof stdClass) {
            yanit(['mesaj' => 'JSON gövdesi bir nesne olmalı.'], 400);
        }

        if (property_exists($girdi, 'yeni_parola')) {
            
            $mevcut = $girdi->mevcut_parola ?? null;
            $yeni = $girdi->yeni_parola;
            if (!is_string($mevcut) || !password_verify($mevcut, $kullanici['parola_hash'])) {
                yanit(['mesaj' => 'Mevcut parola hatalı.'], 422);
            }
            if (!is_string($yeni) || strlen($yeni) < 8 || strlen($yeni) > 72) {
                yanit(['mesaj' => 'Yeni parola 8–72 karakter olmalı.'], 422);
            }
            if ($yeni !== ($girdi->tekrar ?? null)) {
                yanit(['mesaj' => 'Yeni parolalar birbiriyle aynı değil.'], 422);
            }
            $kullanici['parola_hash'] = password_hash($yeni, PASSWORD_DEFAULT);
            session_regenerate_id(true);
        } else {
            $adSoyad = $girdi->ad_soyad ?? null;
            $eposta = $girdi->eposta ?? null;
            $butce = str_replace(',', '.', trim((string) (is_scalar($girdi->butce ?? null) ? $girdi->butce : '')));
            if (!is_string($adSoyad) || preg_match('/^.{2,60}$/us', trim($adSoyad)) !== 1) {
                yanit(['mesaj' => 'Ad soyad 2–60 karakter olmalı.'], 422);
            }
            if (!is_string($eposta) || !filter_var(trim($eposta), FILTER_VALIDATE_EMAIL)) {
                yanit(['mesaj' => 'Geçerli bir e-posta adresi girin.'], 422);
            }
            if (preg_match('/^\d+(\.\d{1,2})?$/', $butce) !== 1 || (float) $butce > 1000000) {
                yanit(['mesaj' => 'Aylık bütçe 0 ile 1000000 arasında bir sayı olmalı.'], 422);
            }
            foreach ($kullanicilar as $i => $diger) {
                if ($i !== $indeks && strcasecmp($diger['eposta'] ?? '', trim($eposta)) === 0) {
                    yanit(['mesaj' => 'Bu e-posta adresi başka bir hesapta kullanılıyor.'], 422);
                }
            }
            $kullanici['ad_soyad'] = trim($adSoyad);
            $kullanici['eposta'] = trim($eposta);
            $kullanici['butce'] = (float) $butce;
        }
        $kullanicilar[$indeks] = $kullanici;
        kullanicilariKaydet($kullanicilar);
    }

    unset($kullanici['parola_hash']); 
    yanit($kullanici);
} catch (Throwable $e) {
    error_log($e->getMessage());
    yanit(['mesaj' => 'Veri okunamadı veya kaydedilemedi.'], 500);
}
