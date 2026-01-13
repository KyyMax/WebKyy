<section class="section">
  <div class="section__head">
    <h1 class="h2">Tentang WebKyy</h1>
    <p class="muted">Starter template yang fokus ke hal penting: tampilan kece, struktur rapi, dan gampang dikembangkan.</p>
  </div>

  <div class="grid grid--2">
    <div class="card">
      <h3 class="h4">Filosofi desain</h3>
      <p class="muted">“Glass” di sini bukan berarti transparan total. Kita pakai permukaan solid + border halus + shadow lembut, biar konten tetap kontras dan kelihatan di segala layar.</p>
      <div class="alert alert--info">
        Mau lebih transparan? Kamu tinggal ubah variabel CSS <code>--surface</code> dan <code>--surface-2</code> di <code>assets/css/app.css</code>.
      </div>
    </div>

    <div class="card">
      <h3 class="h4">Struktur folder</h3>
      <p class="muted">Halaman ada di <code>app/pages</code>. Layout di <code>app/layout</code>. Aset ada di <code>assets</code>.</p>
      <div class="card code">
<pre><code>WebKyy/
├─ index.php
├─ app/
│  ├─ core/
│  │  ├─ helpers.php
│  │  └─ router.php
│  ├─ layout/
│  │  ├─ header.php
│  │  └─ footer.php
│  └─ pages/
│     ├─ home.php
│     ├─ ui.php
│     ├─ docs.php
│     ├─ about.php
│     ├─ contact.php
│     └─ 404.php
├─ assets/
│  ├─ css/app.css
│  ├─ js/app.js
│  └─ img/favicon.svg
└─ server/
   ├─ apache.htaccess
   ├─ nginx.conf.example
   └─ openlitespeed.txt
</code></pre>
      </div>
    </div>
  </div>

  <div class="card">
    <h3 class="h4">Kamu bisa lanjut ke…</h3>
    <div class="stack row wrap">
      <a class="btn btn--primary" href="<?= url('docs') ?>">Docs (Deploy & Rewrite)</a>
      <a class="btn btn--soft" href="<?= url('ui') ?>">UI Kit</a>
      <button class="btn btn--ghost" type="button" data-toast="Gas! Tinggal fork dan mulai coding 😄">Kasih Semangat</button>
    </div>
  </div>
</section>
