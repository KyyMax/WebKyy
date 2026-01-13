<section class="section">
  <div class="section__head">
    <h1 class="h2">UI Kit</h1>
    <p class="muted">Komponen siap pakai biar kamu nggak mulai dari nol. Semua responsif dan konsisten.</p>
  </div>

  <div class="grid grid--2">
    <div class="card">
      <h3 class="h4">Buttons</h3>
      <div class="stack wrap">
        <button class="btn btn--primary" type="button">Primary</button>
        <button class="btn btn--soft" type="button">Soft</button>
        <button class="btn btn--ghost" type="button">Ghost</button>
        <button class="btn btn--danger" type="button">Danger</button>
        <button class="btn btn--primary" type="button" disabled>Disabled</button>
      </div>
      <p class="muted">Tip: gunakan <code>.btn--sm</code> untuk versi kecil.</p>
    </div>

    <div class="card">
      <h3 class="h4">Dropdown</h3>
      <div class="stack row">
        <div class="dropdown" data-dropdown>
          <button class="btn btn--soft dropdown__trigger" type="button" aria-haspopup="menu" aria-expanded="false">
            Pilih Aksi <span class="chev" aria-hidden="true">▾</span>
          </button>
          <div class="dropdown__menu" role="menu">
            <button role="menuitem" class="dropdown__item" type="button" data-toast="Kamu memilih: Simpan">Simpan</button>
            <button role="menuitem" class="dropdown__item" type="button" data-toast="Kamu memilih: Duplikat">Duplikat</button>
            <div class="dropdown__sep" role="separator"></div>
            <button role="menuitem" class="dropdown__item" type="button" data-modal-open data-modal-content="<h4 class='h4'>Konfirmasi</h4><p class='muted'>Ini contoh modal dari dropdown.</p>">Buka Modal</button>
          </div>
        </div>
        <button class="btn btn--ghost" type="button" data-toast="Dropdown punya focus trap sederhana dan bisa ditutup dengan klik di luar.">Info</button>
      </div>
    </div>

    <div class="card">
      <h3 class="h4">Tabs</h3>
      <div class="tabs" data-tabs>
        <div class="tabs__list" role="tablist">
          <button class="tabs__tab" type="button" role="tab" aria-selected="true" data-tab="one">Ringkas</button>
          <button class="tabs__tab" type="button" role="tab" aria-selected="false" data-tab="two">Detail</button>
          <button class="tabs__tab" type="button" role="tab" aria-selected="false" data-tab="three">Catatan</button>
        </div>
        <div class="tabs__panel" role="tabpanel" data-panel="one">
          <p class="muted">Cocok untuk halaman produk, profil, atau dokumentasi.</p>
        </div>
        <div class="tabs__panel" role="tabpanel" hidden data-panel="two">
          <p class="muted">Panel ini bisa berisi apa saja: tabel, card, sampai form.</p>
          <div class="grid grid--2">
            <div class="mini">
              <div class="badge badge--soft">Cepat</div>
              <p class="muted">Tanpa library berat.</p>
            </div>
            <div class="mini">
              <div class="badge badge--soft">Rapi</div>
              <p class="muted">Gaya konsisten.</p>
            </div>
          </div>
        </div>
        <div class="tabs__panel" role="tabpanel" hidden data-panel="three">
          <p class="muted">Kalau mau aksesibilitas lebih lengkap, kamu bisa tambah fokus keyboard & ARIA lebih detail.</p>
        </div>
      </div>
    </div>

    <div class="card">
      <h3 class="h4">Accordion</h3>
      <div class="accordion" data-accordion>
        <button class="accordion__head" type="button">Apakah ini aman untuk production?</button>
        <div class="accordion__body" hidden>
          <p class="muted">Ini starter template. Untuk production, tambah validasi input, CSRF, dan header keamanan sesuai kebutuhan.</p>
        </div>
        <button class="accordion__head" type="button">Bisa pakai di Nginx/Apache/OpenLiteSpeed?</button>
        <div class="accordion__body" hidden>
          <p class="muted">Bisa. Lihat folder <code>/server</code> untuk contoh rewrite config.</p>
        </div>
        <button class="accordion__head" type="button">Kenapa glass-nya tidak transparan?</button>
        <div class="accordion__body" hidden>
          <p class="muted">Supaya konten tetap “nendang” dan mudah dibaca. Ada sedikit efek depth via border dan shadow.</p>
        </div>
      </div>
    </div>

    <div class="card">
      <h3 class="h4">Forms</h3>
      <form class="form" onsubmit="event.preventDefault();">
        <div class="grid grid--2">
          <label class="field">
            <span class="field__label">Nama</span>
            <input class="input" type="text" placeholder="Misal: Kyy" />
          </label>
          <label class="field">
            <span class="field__label">Email</span>
            <input class="input" type="email" placeholder="nama@email.com" />
          </label>
        </div>
        <label class="field">
          <span class="field__label">Kategori</span>
          <select class="input">
            <option>Kolaborasi</option>
            <option>Support</option>
            <option>Lainnya</option>
          </select>
        </label>
        <label class="field">
          <span class="field__label">Pesan</span>
          <textarea class="input" rows="4" placeholder="Tulis pesan singkat..."></textarea>
        </label>
        <div class="stack row">
          <button class="btn btn--primary" type="submit" data-toast="Form demo (tidak mengirim).">Kirim (Demo)</button>
          <button class="btn btn--ghost" type="button" data-modal-open data-modal-content="<h4 class='h4'>Heads up</h4><p class='muted'>Ini hanya demo UI. Tambahkan endpoint sendiri untuk submit.</p>">Lihat Catatan</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h3 class="h4">Badges & Alerts</h3>
      <div class="stack wrap">
        <span class="badge badge--primary">New</span>
        <span class="badge badge--soft">Beta</span>
        <span class="badge badge--danger">Hot</span>
      </div>
      <div class="alert alert--info">
        <strong>Tip:</strong> gunakan toast untuk feedback singkat, modal untuk konfirmasi, dan alert untuk info yang menetap.
      </div>
      <div class="alert alert--success">
        <strong>Nice:</strong> semua komponen di halaman ini bisa kamu copy-paste.
      </div>
    </div>
  </div>

  <div class="section__head mt">
    <h2 class="h2">Demo API UI (JavaScript)</h2>
    <p class="muted">Kalau kamu butuh kontrol lewat kode, sudah ada helper kecil di <code>assets/js/app.js</code>.</p>
  </div>

  <div class="card code">
<pre><code>// Toast
WebKyy.toast('Berhasil disimpan!');

// Modal
WebKyy.modal({
  title: 'Konfirmasi',
  html: '&lt;p class=&quot;muted&quot;&gt;Lanjutkan aksi ini?&lt;/p&gt;',
  onOkay: () =&gt; WebKyy.toast('Oke!')
});
</code></pre>
  </div>
</section>
