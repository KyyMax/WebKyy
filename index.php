<?php
/**
 * WebKyy - PHP Starter Template (Clean URL + Glass UI)
 * - Front Controller Router
 * - Responsive layout + UI components
 * - Friendly 404
 *
 * Works on Apache/Nginx/OpenLiteSpeed (see /server configs).
 */

declare(strict_types=1);

// ---- Basic boot ----
require __DIR__ . '/app/core/helpers.php';
require __DIR__ . '/app/core/router.php';

// Security-ish headers (safe defaults; tweak as needed)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

// NOTE: CSP can break inline scripts if you add them later; keep it permissive-ish for template use.
// header("Content-Security-Policy: default-src 'self' https: data: 'unsafe-inline' 'unsafe-eval'");

$router = new WebKyyRouter();
$router->dispatch();
