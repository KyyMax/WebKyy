<section class="section">
  <div class="card card--glass center">
    <div class="big">404</div>
    <h1 class="h2">Oops, halaman tidak ditemukan</h1>
    <p class="muted">URL <code>/<?= e($path ?? '') ?></code> tidak ada atau sudah dipindah. Coba kembali ke Home atau cari menu di atas.</p>
    <div class="stack row wrap center">
      <a class="btn btn--primary" href="<?= url('') ?>">Kembali ke Home</a>
      <a class="btn btn--soft" href="<?= url('docs') ?>">Baca Docs</a>
      <button class="btn btn--ghost" type="button" data-toast="Tidak apa-apa, kadang URL memang suka salah jalan 😄">Santai</button>
    </div>

    <div class="divider"></div>

    <div class="grid grid--3">
      <div class="mini">
        <div class="badge badge--soft">Tips</div>
        <p class="muted">Pastikan rewrite aktif biar clean URL jalan di hosting.</p>
      </div>
      <div class="mini">
        <div class="badge badge--soft">Cek</div>
        <p class="muted">File server config ada di folder <code>/server</code>.</p>
      </div>
      <div class="mini">
        <div class="badge badge--soft">Coba</div>
        <p class="muted">Buka halaman <a href="<?= url('ui') ?>">UI Kit</a> untuk lihat komponen.</p>
      </div>
    </div>
  </div>
</section>
