<?php

declare(strict_types=1);

// --- App Config ---
const WEBKYY_APP_NAME = 'WebKyy';
const WEBKYY_APP_TAGLINE = 'Template PHP modern bergaya glass — cepat, responsif, dan siap kamu kembangkan.';

/**
 * Get base path when app is installed in a subfolder.
 * Example: /public_html/webkyy -> BASE = /webkyy
 */
function webkyy_base_path(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '.') {
        return '';
    }
    return rtrim($dir, '/');
}

/**
 * Build an app URL (safe for subfolder deployment).
 */
function url(string $path = ''): string
{
    $base = webkyy_base_path();
    $path = ltrim($path, '/');
    if ($path === '') {
        return $base ?: '/';
    }
    return ($base ?: '') . '/' . $path;
}

/**
 * Asset helper.
 */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/**
 * HTML escape.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirect and stop.
 */
function redirect(string $to, int $status = 302): void
{
    header('Location: ' . $to, true, $status);
    exit;
}

/**
 * Render a page inside the shared layout.
 */
function render(string $view, array $data = [], int $status = 200): void
{
    http_response_code($status);

    $viewFile = __DIR__ . '/../pages/' . $view . '.php';
    if (!is_file($viewFile)) {
        http_response_code(500);
        echo 'View not found: ' . e($view);
        return;
    }

    // Variables for the view
    $page = $data;
    $page['title'] = $page['title'] ?? WEBKYY_APP_NAME;
    $page['description'] = $page['description'] ?? WEBKYY_APP_TAGLINE;
    $page['active'] = $page['active'] ?? '';

    // Layout includes
    $layoutHeader = __DIR__ . '/../layout/header.php';
    $layoutFooter = __DIR__ . '/../layout/footer.php';

    // Provide data variables to templates
    extract($data, EXTR_SKIP);

    include $layoutHeader;
    include $viewFile;
    include $layoutFooter;
}

/**
 * Return a current year string.
 */
function year_now(): string
{
    return date('Y');
}

/**
 * Return true if request is HTTPS.
 */
function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    // Common reverse-proxy header
    return (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}
