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
$kullaniciId = $_SESSION['kullanici_id'];

$yontem = $_SERVER['REQUEST_METHOD'];
if (!in_array($yontem, ['GET', 'POST', 'PATCH', 'DELETE'], true)) {
    header('Allow: GET, POST, PATCH, DELETE');
    yanit(['mesaj' => 'Bu yöntem desteklenmiyor.'], 405);
}

try {
    if ($yontem === 'GET') {
        yanit(kullaniciAbonelikleri($kullaniciId));
    }
    if (!csrfGecerli($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        yanit(['mesaj' => 'İstek doğrulanamadı.'], 403);
    }
    try {
        $girdi = json_decode(file_get_contents('php://input'), false, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $e) {
        yanit(['mesaj' => 'JSON biçimi hatalı.'], 400);
    }
    if (!$girdi instanceof stdClass) {
        yanit(['mesaj' => 'JSON gövdesi bir nesne olmalı.'], 400);
    }
    $abonelikler = abonelikleriOku();
    $indeks = null;
    if ($yontem !== 'POST') {
        if (!is_string($girdi->id ?? null) || $girdi->id === '') {
            yanit(['mesaj' => 'Kayıt kimliği gerekli.'], 422);
        }
        foreach ($abonelikler as $i => $abonelik) {
            if ($abonelik['id'] === $girdi->id && $abonelik['user_id'] === $kullaniciId) {
                $indeks = $i;
                break;
            }
        }
        if ($indeks === null) {
            yanit(['mesaj' => 'Abonelik bulunamadı.'], 404);
        }
    }
    if ($yontem === 'DELETE') {
        unset($abonelikler[$indeks]);
        abonelikleriKaydet($abonelikler);
        yanit(['mesaj' => 'Abonelik silindi.']);
    }

    
    $eski = $indeks === null ? [] : $abonelikler[$indeks];
    $alan = static function (string $ad, $varsayilan = '') use ($girdi, $eski) {
        return property_exists($girdi, $ad) ? $girdi->$ad : ($eski[$ad] ?? $varsayilan);
    };
    $ad = $alan('ad');
    $ucret = $alan('ucret');
    $siklik = $alan('siklik');
    $tarih = $alan('ilk_odeme');
    $kategori = $alan('kategori');
    $durum = $alan('durum', 'aktif');
    $not = $alan('not');

    if (!is_string($ad) || preg_match('/^.{2,60}$/us', trim($ad)) !== 1) {
        yanit(['mesaj' => 'Abonelik adı 2–60 karakter olmalı.'], 422);
    }
    
    $ucret = is_int($ucret) || is_float($ucret) ? (string) $ucret : $ucret;
    $ucret = is_string($ucret) ? str_replace(',', '.', trim($ucret)) : '';
    if (preg_match('/^\d+(\.\d{1,2})?$/', $ucret) !== 1 || (float) $ucret <= 0 || (float) $ucret > 1000000) {
        yanit(['mesaj' => 'Ücret 0’dan büyük, en fazla 1000000 ve en çok 2 ondalıklı bir sayı olmalı (örnek: 229,99).'], 422);
    }
    if (!is_string($siklik) || !isset(SIKLIKLAR[$siklik])) {
        yanit(['mesaj' => 'Geçerli bir ödeme sıklığı seçin.'], 422);
    }
    if (!is_string($tarih) || preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tarih, $parca) !== 1
        || !checkdate((int) $parca[2], (int) $parca[3], (int) $parca[1])
        || $tarih < '2000-01-01' || $tarih > date('Y-m-d', strtotime('+5 years'))) {
        yanit(['mesaj' => 'Ödeme tarihi 2000 ile 5 yıl sonrası arasında geçerli bir tarih olmalı.'], 422);
    }
    if (!in_array($kategori, KATEGORILER, true)) {
        yanit(['mesaj' => 'Geçerli bir kategori seçin.'], 422);
    }
    if (!in_array($durum, ['aktif', 'durduruldu'], true)) {
        yanit(['mesaj' => 'Geçerli bir durum seçin.'], 422);
    }
    if (!is_string($not) || preg_match('/^.{0,200}$/us', trim($not)) !== 1) {
        yanit(['mesaj' => 'Not en fazla 200 karakter olabilir.'], 422);
    }

    $deneme = $alan('deneme_bitis');
    if (!is_string($deneme) || ($deneme !== '' && (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $deneme, $d) !== 1
        || !checkdate((int) $d[2], (int) $d[3], (int) $d[1])))) {
        yanit(['mesaj' => 'Deneme bitiş tarihi geçerli bir tarih olmalı.'], 422);
    }
    
    $eskiUcret = $eski['eski_ucret'] ?? 0;
    if (isset($eski['ucret']) && (float) $eski['ucret'] !== (float) $ucret) {
        $eskiUcret = $eski['ucret'];
    }

    $kayit = [
        'id' => $eski['id'] ?? bin2hex(random_bytes(8)),
        'user_id' => $kullaniciId,
        'ad' => trim($ad),
        'kategori' => $kategori,
        'ucret' => (float) $ucret,
        'siklik' => $siklik,
        'ilk_odeme' => $tarih,
        'durum' => $durum,
        'not' => trim($not),
        'deneme_bitis' => $deneme,
        'eski_ucret' => $eskiUcret,
    ];
    if ($yontem === 'POST') {
        $abonelikler[] = $kayit;
    } else {
        $abonelikler[$indeks] = $kayit;
    }
    abonelikleriKaydet($abonelikler);
    yanit($kayit, $yontem === 'POST' ? 201 : 200);
} catch (Throwable $e) {
    error_log($e->getMessage());
    yanit(['mesaj' => 'Veri okunamadı veya kaydedilemedi.'], 500);
}
