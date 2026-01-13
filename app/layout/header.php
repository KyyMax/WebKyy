<?php
/** @var string $title */
/** @var string $description */
/** @var string $active */
?>
<!doctype html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="<?= e($description ?? WEBKYY_APP_TAGLINE) ?>" />
  <meta name="theme-color" content="#0b1020" />

  <title><?= e($title ?? WEBKYY_APP_NAME) ?></title>

  <link rel="icon" type="image/svg+xml" href="<?= asset('img/favicon.svg') ?>" />
  <script>
    // Apply theme before CSS loads to avoid flash
    (function () {
      try {
        var key = 'webkyy:theme';
        var saved = localStorage.getItem(key);
        var theme = saved === 'dark' || saved === 'light'
          ? saved
          : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        document.documentElement.setAttribute('data-theme', theme);
      } catch (e) {}
    })();
  </script>
  <link rel="stylesheet" href="<?= asset('css/app.css') ?>" />
</head>
<body>
  <a class="skip-link" href="#content">Lewati ke konten</a>

  <div class="bg">
    <div class="blob blob--a" aria-hidden="true"></div>
    <div class="blob blob--b" aria-hidden="true"></div>
    <div class="noise" aria-hidden="true"></div>
  </div>

  <header class="topbar" role="banner">
    <div class="container topbar__inner">
      <a class="brand" href="<?= url('') ?>" aria-label="<?= e(WEBKYY_APP_NAME) ?> Home">
        <span class="brand__mark" aria-hidden="true">◆</span>
        <span class="brand__name"><?= e(WEBKYY_APP_NAME) ?></span>
        <span class="badge badge--soft">starter</span>
      </a>

      <nav class="nav" aria-label="Navigasi utama">
        <a class="nav__link <?= ($active ?? '') === 'home' ? 'is-active' : '' ?>" href="<?= url('') ?>">Home</a>
        <a class="nav__link <?= ($active ?? '') === 'ui' ? 'is-active' : '' ?>" href="<?= url('ui') ?>">UI Kit</a>
        <a class="nav__link <?= ($active ?? '') === 'docs' ? 'is-active' : '' ?>" href="<?= url('docs') ?>">Docs</a>
        <a class="nav__link <?= ($active ?? '') === 'about' ? 'is-active' : '' ?>" href="<?= url('about') ?>">Tentang</a>

        <div class="dropdown" data-dropdown>
          <button class="nav__link dropdown__trigger" type="button" aria-haspopup="menu" aria-expanded="false">
            Lainnya
            <span class="chev" aria-hidden="true">▾</span>
          </button>
          <div class="dropdown__menu" role="menu">
            <a role="menuitem" class="dropdown__item" href="<?= url('contact') ?>">Kontak</a>
            <a role="menuitem" class="dropdown__item" href="<?= url('404-demo') ?>" data-route-demo="404">Coba 404</a>
            <div class="dropdown__sep" role="separator"></div>
            <button role="menuitem" class="dropdown__item" type="button" data-toast="Selamat datang di WebKyy 👋">Munculkan Toast</button>
          </div>
        </div>

        <button class="btn btn--ghost btn--icon" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" aria-pressed="false">
          <span data-theme-icon aria-hidden="true">☾</span>
        </button>

        <a class="btn btn--primary" href="<?= url('ui') ?>">Lihat Komponen</a>
      </nav>

      <button class="hamburger" type="button" aria-label="Buka menu" aria-controls="mobileMenu" aria-expanded="false" data-mobile-toggle>
        <span></span><span></span><span></span>
      </button>
    </div>

    <div class="mobile" id="mobileMenu" hidden>
      <div class="container mobile__inner">
        <a class="mobile__link" href="<?= url('') ?>">Home</a>
        <a class="mobile__link" href="<?= url('ui') ?>">UI Kit</a>
        <a class="mobile__link" href="<?= url('docs') ?>">Docs</a>
        <a class="mobile__link" href="<?= url('about') ?>">Tentang</a>
        <a class="mobile__link" href="<?= url('contact') ?>">Kontak</a>

        <div class="mobile__row">
          <button class="btn btn--soft" type="button" data-theme-toggle aria-label="Aktifkan mode gelap" aria-pressed="false"><span data-theme-icon aria-hidden="true">☾</span> <span>Tema</span></button>
          <button class="btn btn--ghost" type="button" data-toast="Sip! Ini toast dari mode mobile.">Tes Toast</button>
        </div>
      </div>
    </div>
  </header>

  <main id="content" class="main" role="main">
    <div class="container">