<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$parola = 'Demo1234';
$hash = password_hash($parola, PASSWORD_DEFAULT);
echo json_encode([[
    'id' => 'u1',
    'kullanici_adi' => 'demo',
    'parola_hash' => $hash,
]], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), PHP_EOL;
