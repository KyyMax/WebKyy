<?php

declare(strict_types=1);

final class WebKyyRouter
{
    /** @var array<string, array{view:string,title:string,description:string}> */
    private array $routes;

    public function __construct()
    {
        $this->routes = [
            '' => [
                'view' => 'home',
                'title' => WEBKYY_APP_NAME . ' — Home',
                'description' => WEBKYY_APP_TAGLINE,
            ],
            'home' => [
                'view' => 'home',
                'title' => WEBKYY_APP_NAME . ' — Home',
                'description' => WEBKYY_APP_TAGLINE,
            ],
            'ui' => [
                'view' => 'ui',
                'title' => WEBKYY_APP_NAME . ' — UI Kit',
                'description' => 'Kumpulan komponen UI: tombol, dropdown, modal, tabs, toast, form, dan lainnya.',
            ],
            'about' => [
                'view' => 'about',
                'title' => WEBKYY_APP_NAME . ' — Tentang',
                'description' => 'Tentang template WebKyy dan cara ngembanginnya.',
            ],
            'contact' => [
                'view' => 'contact',
                'title' => WEBKYY_APP_NAME . ' — Kontak',
                'description' => 'Contoh halaman kontak yang rapi dan responsif.',
            ],
            'docs' => [
                'view' => 'docs',
                'title' => WEBKYY_APP_NAME . ' — Dokumentasi',
                'description' => 'Panduan singkat: clean URL, server config, struktur folder, dan tips deploy.',
            ],
        ];
    }

    public function dispatch(): void
    {
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
        $base = webkyy_base_path();

        // Strip base path if installed in a subfolder
        if ($base !== '' && $requestPath === $base) {
            $requestPath = '/';
        } elseif ($base !== '' && str_starts_with($requestPath, $base . '/')) {
            $requestPath = substr($requestPath, strlen($base) + 1);
        } else {
            $requestPath = ltrim($requestPath, '/');
        }

        // Canonicalize /index.php
        if ($requestPath === 'index.php' || str_ends_with($requestPath, '/index.php')) {
            redirect(url(''), 301);
        }

        // Canonicalize extensions: /about.php -> /about
        if (preg_match('/\.(php|html?)$/i', $requestPath) === 1) {
            $noExt = preg_replace('/\.(php|html?)$/i', '', $requestPath) ?? '';
            redirect(url($noExt), 301);
        }

        // Canonicalize trailing slash (except root)
        if ($requestPath !== '' && str_ends_with($requestPath, '/')) {
            redirect(url(rtrim($requestPath, '/')), 301);
        }

        $key = trim($requestPath, '/');

        // Route match
        if (!array_key_exists($key, $this->routes)) {
            render('404', [
                'title' => WEBKYY_APP_NAME . ' — 404',
                'description' => 'Halaman yang kamu cari tidak ditemukan.',
                'active' => '',
                'path' => $key,
            ], 404);
            return;
        }

        $route = $this->routes[$key];
        render($route['view'], [
            'title' => $route['title'],
            'description' => $route['description'],
            'active' => $key === '' ? 'home' : $key,
        ], 200);
    }
}
