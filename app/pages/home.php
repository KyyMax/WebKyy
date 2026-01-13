<section class="hero">
  <div class="hero__grid">
    <div class="hero__copy">
      <p class="kicker">Glass UI yang jelas (tidak transparan) · Animasi halus · Responsif</p>
      <h1 class="h1">
        Bangun website yang <span class="grad">rapi</span>, <span class="grad">modern</span>, dan siap dikembangkan.
      </h1>
      <p class="lead">
        <strong><?= e(WEBKYY_APP_NAME) ?></strong> adalah template PHP sederhana dengan Clean URL, komponen UI lengkap (button, dropdown, modal, tabs, toast), serta halaman 404 yang friendly.
      </p>

      <div class="stack row">
        <a class="btn btn--primary" href="<?= url('ui') ?>">Eksplor UI Kit</a>
        <a class="btn btn--soft" href="<?= url('docs') ?>">Baca Docs</a>
        <button class="btn btn--ghost" type="button" data-modal-open data-modal-content="<h4 class='h4'>Halo 👋</h4><p class='muted'>Modal ini contoh komponen global. Kamu bisa pakai untuk login, konfirmasi, dll.</p>">Coba Modal</button>
      </div>

      <div class="stats">
        <div class="stat">
          <div class="stat__num">Clean URL</div>
          <div class="stat__label">tanpa .php / .html</div>
        </div>
        <div class="stat">
          <div class="stat__num">Full layar</div>
          <div class="stat__label">min-height 100vh</div>
        </div>
        <div class="stat">
          <div class="stat__num">Vanilla</div>
          <div class="stat__label">CSS + JS tanpa library</div>
        </div>
      </div>
    </div>

    <div class="hero__card">
      <div class="card card--glass">
        <div class="card__head">
          <span class="badge badge--primary">Starter</span>
          <span class="badge badge--soft">PHP</span>
          <span class="badge badge--soft">Responsive</span>
        </div>
        <h2 class="h3">Yang kamu dapat</h2>
        <ul class="list">
          <li>Routing sederhana + canonical URL</li>
          <li>Layout reusable (header/footer)</li>
          <li>UI kit lengkap & konsisten</li>
          <li>404 page yang estetik</li>
          <li>Config rewrite untuk Apache/Nginx/OpenLiteSpeed</li>
        </ul>
        <div class="card__cta">
          <button class="btn btn--primary" type="button" data-toast="Mantap! Ini toast contoh dari Home.">Tes Toast</button>
          <a class="btn btn--ghost" href="<?= url('about') ?>">Lihat Detail</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="h2">Desain glass yang “tegas”</h2>
    <p class="muted">Nuansa glassmorphism tanpa bikin teks tenggelam: background dibuat lebih solid, border halus, dan shadow yang lembut.</p>
  </div>

  <div class="grid grid--3">
    <div class="card">
      <h3 class="h4">Kontras aman</h3>
      <p class="muted">Teks tetap jelas di desktop maupun mobile, dengan spacing yang lega dan tipografi yang nyaman.</p>
    </div>
    <div class="card">
      <h3 class="h4">Animasi halus</h3>
      <p class="muted">Transisi kecil yang bikin hidup, tapi tetap stabil dan tidak bikin pusing.</p>
    </div>
    <div class="card">
      <h3 class="h4">Siap dikembangkan</h3>
      <p class="muted">Struktur folder jelas. Kamu bisa tambah halaman baru hanya dengan 1 file + 1 route.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="section__head">
    <h2 class="h2">Quick Start</h2>
    <p class="muted">Buka folder, upload ke hosting, aktifkan rewrite (lihat folder <code>/server</code>), lalu jalan.</p>
  </div>

  <div class="card code">
<pre><code>// Tambah halaman baru
// 1) Buat file: app/pages/blog.php
// 2) Daftarkan route di: app/core/router.php
//    'blog' =&gt; ['view' =&gt; 'blog', ...]
// 3) Akses: /blog
</code></pre>
  </div>
</section>
