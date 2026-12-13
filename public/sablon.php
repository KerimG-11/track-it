<?php
// Giriş yapılmış sayfaların ortak üst ve alt kısmı.
require_once __DIR__ . '/oturum.php';
require_once __DIR__ . '/api/veri.php';

function sayfaBasi(string $baslik, string $aktif, string $betik): void
{
    oturumuBaslat();
    if (!isset($_SESSION['kullanici_id'])) {
        header('Location: giris.php');
        exit;
    }
    $ad = $_SESSION['kullanici_adi'];
    try {
        $ad = kullaniciBul($_SESSION['kullanici_id'])['ad_soyad'] ?? $ad;
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
    
    $menu = [
        'index.php' => ['Genel Bakış', 'M4 4h6v8H4zM14 4h6v5h-6zM4 16h6v4H4zM14 13h6v7h-6z'],
        'abonelikler.php' => ['Aboneliklerim', 'M20 11a8 8 0 0 0-14-4L4 9m0-5v5h5M4 13a8 8 0 0 0 14 4l2-2m0 5v-5h-5'],
        'takvim.php' => ['Takvim', 'M4 6h16v14H4zM4 10h16M8 3v5M16 3v5'],
        'profil.php' => ['Profil', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 3.500-6 8-6s8 2 8 6'],
    ];
    $csrf = html(csrfTokeni());
    ?>
<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= $csrf ?>">
<title><?= html($baslik) ?> · Track It</title>
<link rel="icon" href="img/ikon.png">
<link rel="stylesheet" href="style.css">
<script src="tema.js"></script>
<script src="app.js" defer></script>
<script src="<?= html($betik) ?>" defer></script>
</head>
<body>
<div class="duzen">
<aside class="menu">
<a class="logo" href="index.php"><img src="img/ikon.png" alt=""><b>Track <em>It</em></b></a>
<nav>
<?php foreach ($menu as $adres => [$etiket, $cizim]): ?>
<a href="<?= $adres ?>" class="<?= $aktif === $adres ? 'aktif' : '' ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $cizim ?>"/></svg><?= $etiket ?></a>
<?php endforeach; ?>
</nav>
<form method="post" action="cikis.php"><input type="hidden" name="csrf" value="<?= $csrf ?>"><button class="cikis">Çıkış yap</button></form>
</aside>
<main class="icerik">
<header class="ust">
<h1 id="baslik" data-ad="<?= html(explode(' ', $ad)[0]) ?>"><?= html($baslik) ?></h1>
<div class="araclar">
<details class="bildirimler">
<summary aria-label="Bildirimler"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 21h4"/></svg><b id="bildirimSayisi" hidden></b></summary>
<ul id="bildirimListesi"></ul>
</details>
<button type="button" id="temaDugmesi" class="yuvarlak" aria-label="Temayı değiştir">◐</button>
<a href="profil.php" class="profil-baglanti" title="<?= html($ad) ?>"><span class="avatar"><?= html(preg_match('/^./u', $ad, $harf) ? $harf[0] : '?') ?></span></a>
</div>
</header>
<p id="mesaj" role="status"></p>
<?php
}

function sayfaSonu(): void
{
    echo "</main>\n</div>\n</body>\n</html>\n";
}
