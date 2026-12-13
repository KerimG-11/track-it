<?php

const KATEGORILER = ['Eğlence', 'Müzik', 'Fatura', 'Yazılım', 'Eğitim', 'Sağlık ve Spor', 'Alışveriş', 'Diğer'];


const SIKLIKLAR = [
    'aylik' => ['etiket' => 'Aylık', 'ay' => 1],
    'uc_aylik' => ['etiket' => 'Üç aylık', 'ay' => 3],
    'alti_aylik' => ['etiket' => 'Altı aylık', 'ay' => 6],
    'yillik' => ['etiket' => 'Yıllık', 'ay' => 12],
];

function abonelikDosyasi(): string
{
    return __DIR__ . '/../../data/abonelikler.json';
}

function abonelikleriOku(): array
{
    $metin = file_get_contents(abonelikDosyasi());
    if ($metin === false || substr(ltrim($metin), 0, 1) !== '[') {
        throw new RuntimeException('Abonelik verisi okunamadı veya liste değil.');
    }
    return json_decode($metin, true, 512, JSON_THROW_ON_ERROR);
}

function abonelikleriKaydet(array $abonelikler): void
{
    $json = json_encode(array_values($abonelikler),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
    if (file_put_contents(abonelikDosyasi(), $json, LOCK_EX) !== strlen($json)) {
        throw new RuntimeException('Abonelik verisi yazılamadı.');
    }
}


function sonrakiOdeme(string $ilkOdeme, int $ayAraligi, DateTimeImmutable $bugun): DateTimeImmutable
{
    $ilk = new DateTimeImmutable($ilkOdeme);
    $gun = (int) $ilk->format('j');
    $ayBasi = $ilk->modify('first day of this month');
    while (true) {
        
        $aday = $ayBasi->setDate((int) $ayBasi->format('Y'), (int) $ayBasi->format('n'),
            min($gun, (int) $ayBasi->format('t')));
        if ($aday >= $bugun) {
            return $aday;
        }
        $ayBasi = $ayBasi->modify('+' . $ayAraligi . ' months');
    }
}


function kullaniciAbonelikleri(string $kullaniciId): array
{
    $bugun = new DateTimeImmutable('today', new DateTimeZone('Europe/Istanbul'));
    $bugun = new DateTimeImmutable($bugun->format('Y-m-d'));
    $sonuc = [];
    foreach (abonelikleriOku() as $abonelik) {
        if ($abonelik['user_id'] !== $kullaniciId) {
            continue;
        }
        $ay = SIKLIKLAR[$abonelik['siklik']]['ay'];
        $sonraki = sonrakiOdeme($abonelik['ilk_odeme'], $ay, $bugun);
        $abonelik['sonraki'] = $sonraki->format('Y-m-d');
        $abonelik['kalan'] = $bugun->diff($sonraki)->days;
        $abonelik['aylik'] = $abonelik['ucret'] / $ay;
        $abonelik['siklik_etiketi'] = SIKLIKLAR[$abonelik['siklik']]['etiket'];
        $sonuc[] = $abonelik;
    }
    return $sonuc;
}

function kullaniciDosyasi(): string
{
    return __DIR__ . '/../../data/kullanicilar.json';
}

function kullanicilariOku(): array
{
    $metin = file_get_contents(kullaniciDosyasi());
    if ($metin === false || substr(ltrim($metin), 0, 1) !== '[') {
        throw new RuntimeException('Kullanıcı verisi okunamadı.');
    }
    return json_decode($metin, true, 512, JSON_THROW_ON_ERROR);
}

function kullanicilariKaydet(array $kullanicilar): void
{
    $json = json_encode(array_values($kullanicilar),
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
    if (file_put_contents(kullaniciDosyasi(), $json, LOCK_EX) !== strlen($json)) {
        throw new RuntimeException('Kullanıcı verisi yazılamadı.');
    }
}

function kullaniciBul(string $id): ?array
{
    foreach (kullanicilariOku() as $kullanici) {
        if ($kullanici['id'] === $id) {
            return $kullanici;
        }
    }
    return null;
}
