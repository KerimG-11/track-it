<?php
require_once __DIR__ . '/sablon.php';
sayfaBasi('Profil', 'profil.php', 'profil.js');
?>
<section class="panel profil-karti">
<span id="buyukAvatar" class="avatar buyuk"></span>
<div><h2 id="profilAd"></h2><p id="profilEposta"></p><small id="profilOzet"></small></div>
</section>
<div class="ikili">
<section class="panel">
<h2>Bilgilerim</h2>
<form id="profilFormu">
<label class="genis">Ad soyad <input name="ad_soyad" required maxlength="60"></label>
<label class="genis">E-posta <input name="eposta" type="email" required></label>
<label class="genis">Aylık abonelik bütçesi (₺) <input name="butce" inputmode="decimal" required></label>
<div class="eylemler genis"><button>Kaydet</button></div>
</form>
</section>
<section class="panel">
<h2>Parola değiştir</h2>
<form id="parolaFormu">
<label class="genis">Mevcut parola <input name="mevcut_parola" type="password" autocomplete="current-password" required></label>
<label class="genis">Yeni parola (en az 8 karakter) <input name="yeni_parola" type="password" autocomplete="new-password" required></label>
<label class="genis">Yeni parola (tekrar) <input name="tekrar" type="password" autocomplete="new-password" required></label>
<div class="eylemler genis"><button>Parolayı güncelle</button></div>
</form>
</section>
</div>
<?php sayfaSonu(); ?>
