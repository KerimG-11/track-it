<?php
// PHP'nin yerel sunucusu bulunamayan bazı yolları index.php'ye iletir.
$istekYolu = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$anaDizin = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if (!in_array($istekYolu, [$anaDizin . '/', $anaDizin . '/index.php'], true)) {
    http_response_code(404);
    exit('Sayfa bulunamadı.');
}
require_once __DIR__ . '/sablon.php';
sayfaBasi('Genel Bakış', 'index.php', 'genel.js');
?>
<div class="tuval">
<div class="pano">
<section class="panel">
<div class="panel-ust">
<div><h2>Bu ayki ödemeler</h2><strong id="buAy" class="dev">–</strong></div>
<p id="karsilastirma" class="karsilastirma"></p>
</div>
<div id="grafik"></div>
<div class="gosterge"><span><i class="bu"></i>Bu ay (kesik: planlanan)</span><span><i class="gecen"></i>Geçen ay</span></div>
</section>

<section class="panel">
<div class="panel-ust"><h2>Özet</h2><a href="profil.php">Bütçeyi düzenle</a></div>
<ul id="ozet" class="sade"></ul>
</section>

<section class="panel">
<div class="panel-ust"><h2>Son ödemeler</h2><a class="hap" href="abonelikler.php">Tüm abonelikler ›</a></div>
<ul id="sonOdemeler" class="sade"></ul>
<small>Ödeme tarihlerine göre hesaplanır; banka hareketi değildir.</small>
</section>

<section class="panel">
<div class="panel-ust"><h2>Yaklaşan</h2><span id="siradaki" class="hap iyi"></span></div>
<p id="haftaOzeti" class="soluk"></p>
<div id="hafta" class="hafta"></div>
<a class="cerceveli" href="takvim.php">Tüm takvimi gör</a>
</section>

<section class="panel"><h2>Kategori dağılımı</h2><div class="halka-alani"><div id="halka" class="halka"></div><ul id="kategoriler" class="sade"></ul></div></section>
<section class="panel"><h2>Önümüzdeki 6 ay</h2><div id="sutunlar" class="sutunlar"></div></section>
</div>
</div>
<?php sayfaSonu(); ?>
