<?php
require_once __DIR__ . '/oturum.php';
oturumuBaslat();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Çıkış için POST gerekir.');
}
if (!csrfGecerli($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('İstek doğrulanamadı.');
}

$_SESSION = [];
$ayar = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $ayar['path'],
    'domain' => $ayar['domain'],
    'secure' => $ayar['secure'],
    'httponly' => $ayar['httponly'],
    'samesite' => $ayar['samesite'],
]);
session_destroy();
header('Location: giris.php', true, 303);
exit;
