<?php
require_once __DIR__ . '/oturum.php';
require_once __DIR__ . '/api/veri.php';
oturumuBaslat();

if (!isset($_SESSION['kullanici_id'])) {
    header('Location: giris.php');
    exit;
}


function hucre(string $metin): string
{
    return preg_match('/^[=+\-@\t\r]/', $metin) ? "'" . $metin : $metin;
}

try {
    $abonelikler = kullaniciAbonelikleri($_SESSION['kullanici_id']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Veri okunamadı.');
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="track-it-abonelikler.csv"');
$cikti = fopen('php://output', 'w');
fwrite($cikti, "\xEF\xBB\xBF"); // Türkçe karakterler için
fputcsv($cikti, ['Abonelik', 'Kategori', 'Ücret', 'Sıklık', 'Sonraki ödeme', 'Durum', 'Not'], ';', '"', '');
foreach ($abonelikler as $a) {
    fputcsv($cikti, [hucre($a['ad']), $a['kategori'], number_format($a['ucret'], 2, ',', ''),
        $a['siklik_etiketi'], $a['sonraki'], $a['durum'], hucre($a['not'])], ';', '"', '');
}
