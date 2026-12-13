<?php
declare(strict_types=1);


function oturumuBaslat(): void
{
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
    header('Cache-Control: no-store');
}

function csrfTokeni(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfGecerli($gelen): bool
{
    return isset($_SESSION['csrf']) && is_string($gelen)
        && hash_equals($_SESSION['csrf'], $gelen);
}

function html(string $metin): string
{
    return htmlspecialchars($metin, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
