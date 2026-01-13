<section class="section">
  <div class="section__head">
    <h1 class="h2">Kontak</h1>
    <p class="muted">Halaman contoh: form rapi, validasi ringan di sisi UI, dan siap kamu sambung ke backend.</p>
  </div>

  <div class="grid grid--2">
    <div class="card">
      <h3 class="h4">Kirim pesan (demo)</h3>
      <form class="form" id="contactForm">
        <label class="field">
          <span class="field__label">Nama</span>
          <input class="input" name="name" required placeholder="Nama kamu" />
        </label>
        <label class="field">
          <span class="field__label">Email</span>
          <input class="input" name="email" type="email" required placeholder="nama@email.com" />
        </label>
        <label class="field">
          <span class="field__label">Pesan</span>
          <textarea class="input" name="message" rows="5" required placeholder="Tulis yang jelas ya 🙂"></textarea>
        </label>
        <div class="stack row wrap">
          <button class="btn btn--primary" type="submit">Kirim</button>
          <button class="btn btn--ghost" type="button" data-modal-open data-modal-content="<h4 class='h4'>Catatan</h4><p class='muted'>Form ini belum mengirim ke server. Tambahkan endpoint kamu sendiri, lalu proses di PHP (validasi + simpan/kirim email).</p>">Cara sambung backend</button>
        </div>
      </form>
    </div>

    <div class="card card--glass">
      <h3 class="h4">Info singkat</h3>
      <p class="muted">Kalau ini project beneran, bagian yang biasanya kamu tambahkan:</p>
      <ul class="list">
        <li>Validasi input server-side</li>
        <li>CSRF token</li>
        <li>Rate limit sederhana</li>
        <li>SMTP / API email (opsional)</li>
      </ul>
      <div class="alert alert--success">
        <strong>Good news:</strong> layout & UI-nya sudah beres. Kamu tinggal fokus ke logika.
      </div>
    </div>
  </div>
</section>

<script>
  // Demo submit (no network)
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    if (!form) return;
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      if (window.WebKyy) {
        window.WebKyy.toast('Terkirim (demo). Sambungkan endpoint kamu untuk produksi.');
      }
      form.reset();
    });
  });
</script>
