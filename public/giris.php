<?php
require_once __DIR__ . '/oturum.php';
oturumuBaslat();

if (isset($_SESSION['kullanici_id'])) {
    header('Location: index.php', true, 303);
    exit;
}

$hata = '';
$ad = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $girdi = $_POST['kullanici_adi'] ?? null;
    $parola = $_POST['parola'] ?? null;
    if (is_string($girdi)) {
        $ad = trim($girdi);
    }
    if (!csrfGecerli($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $hata = 'İstek doğrulanamadı. Formu yeniden gönderin.';
    } elseif (!is_string($girdi) || !is_string($parola) || $ad === '' || $parola === '') {
        $hata = 'Giriş bilgilerini kontrol edin.';
    } else {
        try {
            
            $metin = file_get_contents(__DIR__ . '/../data/kullanicilar.json');
            if ($metin === false) {
                throw new RuntimeException('Kullanıcı kaydı okunamadı.');
            }
            $kullanicilar = json_decode($metin, true, 512, JSON_THROW_ON_ERROR);
            $kullanici = null;
            foreach ($kullanicilar as $kayit) {
                if ($kayit['kullanici_adi'] === $ad) {
                    $kullanici = $kayit;
                    break;
                }
            }
            if ($kullanici !== null && password_verify($parola, $kullanici['parola_hash'])) {
                session_regenerate_id(true);
                $_SESSION = ['kullanici_id' => $kullanici['id'], 'kullanici_adi' => $ad];
                header('Location: index.php', true, 303);
                exit;
            }
            $hata = 'Kullanıcı adı veya parola hatalı.';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $hata = 'Kullanıcı kaydı okunamadı. README’deki kurulum adımını kontrol edin.';
        }
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Giriş · Track It</title>
<link rel="icon" href="img/ikon.png">
<link rel="stylesheet" href="style.css">
<script src="tema.js"></script>
</head>
<body class="giris">
<main class="panel giris-panel">
<h1><img class="giris-logo" src="img/logo.jpg" alt="Track It - Subscription Tracker" width="280" height="300"></h1>
<p>Aboneliklerinizi yönetmek için giriş yapın.</p>
<?php if ($hata !== ''): ?><p class="hata" role="alert"><?= html($hata) ?></p><?php endif; ?>
<form method="post" action="giris.php">
<input type="hidden" name="csrf" value="<?= html(csrfTokeni()) ?>">
<label>Kullanıcı adı <input name="kullanici_adi" value="<?= html($ad) ?>" autocomplete="username" required></label>
<label>Parola <input name="parola" type="password" autocomplete="current-password" required></label>
<button>Giriş yap</button>
</form>
<p class="gecis">Hesabın yok mu? <a href="kayit.php">Kayıt ol</a></p>
</main>
</body>
</html>
