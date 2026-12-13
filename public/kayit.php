<?php
require_once __DIR__ . '/oturum.php';
require_once __DIR__ . '/api/veri.php';
oturumuBaslat();

if (isset($_SESSION['kullanici_id'])) {
    header('Location: index.php', true, 303);
    exit;
}

$hata = '';
$alanlar = ['ad_soyad' => '', 'eposta' => '', 'kullanici_adi' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($alanlar) as $alan) {
        $alanlar[$alan] = is_string($_POST[$alan] ?? null) ? trim($_POST[$alan]) : '';
    }
    $parola = is_string($_POST['parola'] ?? null) ? $_POST['parola'] : '';
    $tekrar = is_string($_POST['tekrar'] ?? null) ? $_POST['tekrar'] : '';

    if (!csrfGecerli($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $hata = 'İstek doğrulanamadı. Formu yeniden gönderin.';
    } elseif (preg_match('/^.{2,60}$/us', $alanlar['ad_soyad']) !== 1) {
        $hata = 'Ad soyad 2–60 karakter olmalı.';
    } elseif (!filter_var($alanlar['eposta'], FILTER_VALIDATE_EMAIL)) {
        $hata = 'Geçerli bir e-posta adresi girin.';
    } elseif (preg_match('/^[A-Za-z0-9_]{3,20}$/', $alanlar['kullanici_adi']) !== 1) {
        $hata = 'Kullanıcı adı 3–20 karakter olmalı; yalnızca İngilizce harf, rakam ve alt çizgi kullanın.';
    } elseif (strlen($parola) < 8 || strlen($parola) > 72) {
        $hata = 'Parola 8–72 karakter olmalı.';
    } elseif ($parola !== $tekrar) {
        $hata = 'Parolalar birbiriyle aynı değil.';
    } else {
        try {
            $kullanicilar = kullanicilariOku();
            foreach ($kullanicilar as $kayit) {
                if (strcasecmp($kayit['kullanici_adi'], $alanlar['kullanici_adi']) === 0) {
                    $hata = 'Bu kullanıcı adı alınmış.';
                } elseif (strcasecmp($kayit['eposta'] ?? '', $alanlar['eposta']) === 0) {
                    $hata = 'Bu e-posta adresiyle zaten bir hesap var.';
                }
            }
            if ($hata === '') {
                $yeni = [
                    'id' => bin2hex(random_bytes(8)),
                    'kullanici_adi' => $alanlar['kullanici_adi'],
                    'parola_hash' => password_hash($parola, PASSWORD_DEFAULT),
                    'ad_soyad' => $alanlar['ad_soyad'],
                    'eposta' => $alanlar['eposta'],
                    'butce' => 0,
                ];
                $kullanicilar[] = $yeni;
                kullanicilariKaydet($kullanicilar);
                session_regenerate_id(true);
                $_SESSION = ['kullanici_id' => $yeni['id'], 'kullanici_adi' => $yeni['kullanici_adi']];
                header('Location: index.php', true, 303);
                exit;
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $hata = 'Hesap oluşturulamadı. Kullanıcı dosyasını kontrol edin.';
        }
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kayıt ol · Track It</title>
<link rel="icon" href="img/ikon.png">
<link rel="stylesheet" href="style.css">
<script src="tema.js"></script>
</head>
<body class="giris">
<main class="panel giris-panel">
<h1><img class="giris-logo kucuk" src="img/logo.jpg" alt="Track It" width="280" height="300"></h1>
<p>Yeni bir hesap oluşturun.</p>
<?php if ($hata !== ''): ?><p class="hata" role="alert"><?= html($hata) ?></p><?php endif; ?>
<form method="post" action="kayit.php">
<input type="hidden" name="csrf" value="<?= html(csrfTokeni()) ?>">
<label>Ad soyad <input name="ad_soyad" value="<?= html($alanlar['ad_soyad']) ?>" autocomplete="name" required></label>
<label>E-posta <input name="eposta" type="email" value="<?= html($alanlar['eposta']) ?>" autocomplete="email" required></label>
<label>Kullanıcı adı <input name="kullanici_adi" value="<?= html($alanlar['kullanici_adi']) ?>" autocomplete="username" required></label>
<label>Parola (en az 8 karakter) <input name="parola" type="password" autocomplete="new-password" required></label>
<label>Parola (tekrar) <input name="tekrar" type="password" autocomplete="new-password" required></label>
<button>Kayıt ol</button>
</form>
<p class="gecis">Zaten hesabın var mı? <a href="giris.php">Giriş yap</a></p>
</main>
</body>
</html>
