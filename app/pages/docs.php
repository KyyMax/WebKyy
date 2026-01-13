<section class="section">
  <div class="section__head">
    <h1 class="h2">Dokumentasi Singkat</h1>
    <p class="muted">Panduan deploy + clean URL untuk Apache, Nginx, dan OpenLiteSpeed.</p>
  </div>

  <div class="grid grid--2">
    <div class="card">
      <h3 class="h4">1) Jalankan lokal</h3>
      <p class="muted">Kalau kamu punya PHP di komputer:</p>
      <div class="card code"><pre><code>cd WebKyy
php -S 127.0.0.1:8000
# buka http://127.0.0.1:8000
</code></pre></div>
      <div class="alert alert--info">
        Server built-in PHP tidak support .htaccess. Clean URL tetap jalan karena router menangani canonical URL.
      </div>
    </div>

    <div class="card">
      <h3 class="h4">2) Tambah halaman baru</h3>
      <ol class="list list--ordered">
        <li>Buat file: <code>app/pages/nama-halaman.php</code></li>
        <li>Daftarkan route di: <code>app/core/router.php</code></li>
        <li>Link-kan via <code>url('nama-halaman')</code></li>
      </ol>
    </div>
  </div>

  <div class="card">
    <h3 class="h4">Clean URL + Sembunyikan .php/.html</h3>
    <p class="muted">Template ini pakai <em>front controller</em> (index.php). Jadi URL yang rapi adalah default: <code>/about</code>, <code>/ui</code>, dll.</p>
    <div class="grid grid--3">
      <div class="mini">
        <div class="badge badge--soft">Apache</div>
        <p class="muted">Copy <code>server/apache.htaccess</code> jadi <code>.htaccess</code> di root project.</p>
      </div>
      <div class="mini">
        <div class="badge badge--soft">Nginx</div>
        <p class="muted">Gunakan snippet <code>server/nginx.conf.example</code> pada block <code>server {}</code>.</p>
      </div>
      <div class="mini">
        <div class="badge badge--soft">OpenLiteSpeed</div>
        <p class="muted">Biasanya bisa pakai <code>.htaccess</code>. Lihat <code>server/openlitespeed.txt</code>.</p>
      </div>
    </div>

    <div class="alert alert--success">
      <strong>Catatan:</strong> kalau user masih akses <code>/about.php</code>, sistem akan redirect 301 ke <code>/about</code>.
    </div>
  </div>

  <div class="card">
    <h3 class="h4">Keamanan dasar (disarankan)</h3>
    <ul class="list">
      <li>Blok akses langsung ke folder <code>/app</code> via server config (sudah dicontohkan).</li>
      <li>Validasi input di server-side untuk semua form.</li>
      <li>Tambah CSRF token jika ada POST penting.</li>
      <li>Aktifkan HTTPS (terutama kalau login / data user).</li>
    </ul>
  </div>
</section>
