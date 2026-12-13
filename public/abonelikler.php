<?php
require_once __DIR__ . '/sablon.php';
sayfaBasi('Aboneliklerim', 'abonelikler.php', 'abonelik.js');
?>
<div class="eylemler ust-eylemler">
<button type="button" id="yeni">+ Yeni abonelik</button>
<a class="dugme ikincil" href="csv.php">CSV indir</a>
</div>

<section class="panel">
<div class="filtreler">
<label>Ara <input id="arama" type="search" placeholder="Netflix…"></label>
<label>Kategori <select id="kategoriFiltre"><option value="">Tümü</option>
<?php foreach (KATEGORILER as $kategori): ?><option><?= html($kategori) ?></option><?php endforeach; ?>
</select></label>
<label>Sıklık <select id="siklikFiltre"><option value="">Tümü</option>
<?php foreach (SIKLIKLAR as $deger => $bilgi): ?><option value="<?= html($deger) ?>"><?= html($bilgi['etiket']) ?></option><?php endforeach; ?>
</select></label>
<label>Durum <select id="durumFiltre"><option value="">Tümü</option><option value="aktif">Aktif</option><option value="durduruldu">Durduruldu</option></select></label>
<label>Sırala <select id="sirala"><option value="tarih">Yaklaşan ödeme</option><option value="ad">Ad (A-Z)</option><option value="pahali">Pahalıdan ucuza</option><option value="ucuz">Ucuzdan pahalıya</option></select></label>
</div>
<div class="eylemler"><button type="button" id="temizle" class="ikincil">Filtreleri temizle</button><small id="sayac"></small></div>
</section>

<ul id="liste" class="kartlar"></ul>

<dialog id="pencere">
<h2 id="formBaslik">Abonelik ekle</h2>
<div id="hazirlar" class="hazirlar" aria-label="Hazır servisler"></div>
<form id="abonelikFormu">
<label class="genis">Abonelik adı <input name="ad" required maxlength="60"></label>
<label>Ücret (₺) <input name="ucret" inputmode="decimal" placeholder="229,99" required></label>
<label>Ödeme sıklığı <select name="siklik">
<?php foreach (SIKLIKLAR as $deger => $bilgi): ?><option value="<?= html($deger) ?>"><?= html($bilgi['etiket']) ?></option><?php endforeach; ?>
</select></label>
<label>Ödeme tarihi <input name="ilk_odeme" type="date" required></label>
<label>Kategori <select name="kategori">
<?php foreach (KATEGORILER as $kategori): ?><option><?= html($kategori) ?></option><?php endforeach; ?>
</select></label>
<label>Durum <select name="durum"><option value="aktif">Aktif</option><option value="durduruldu">Durduruldu</option></select></label>
<label>Deneme bitişi (isteğe bağlı) <input name="deneme_bitis" type="date"></label>
<label class="genis">Not (isteğe bağlı) <input name="not" maxlength="200"></label>
<p id="formHata" class="hata genis" role="alert"></p>
<div class="eylemler genis"><button id="kaydet">Ekle</button><button type="button" id="vazgec" class="ikincil">Vazgeç</button></div>
</form>
</dialog>
<?php sayfaSonu(); ?>
