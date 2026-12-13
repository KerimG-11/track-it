<?php
require_once __DIR__ . '/sablon.php';
sayfaBasi('Ödeme Takvimi', 'takvim.php', 'takvim.js');
?>
<section class="panel">
<div class="takvim-ust">
<button type="button" id="onceki" class="ikincil" aria-label="Önceki ay">←</button>
<div><h2 id="ayAdi"></h2><small id="ayToplami"></small></div>
<button type="button" id="sonraki" class="ikincil" aria-label="Sonraki ay">→</button>
</div>
<div id="takvim" class="takvim"></div>
</section>
<section class="panel"><h2>Seçili ayın ödemeleri</h2><ul id="ayListesi" class="sade"></ul></section>
<?php sayfaSonu(); ?>
