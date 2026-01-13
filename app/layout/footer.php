    </div>
  </main>

  <footer class="footer" role="contentinfo">
    <div class="container footer__inner">
      <div>
        <div class="footer__brand">
          <span class="brand__mark" aria-hidden="true">◆</span>
          <span class="brand__name"><?= e(WEBKYY_APP_NAME) ?></span>
        </div>
        <p class="muted">Ringan, rapi, dan enak dipakai buat project beneran. Ubah teks, tambah halaman, sambung database—jalan.</p>
      </div>
      <div class="footer__links">
        <a href="<?= url('docs') ?>">Docs</a>
        <a href="<?= url('ui') ?>">UI Kit</a>
        <a href="<?= url('about') ?>">Tentang</a>
      </div>
      <div class="footer__meta">
        <span class="muted">© <?= e(year_now()) ?> <?= e(WEBKYY_APP_NAME) ?> · Build with PHP</span>
        <button class="btn btn--ghost btn--sm" type="button" data-scroll-top>Ke atas ↑</button>
      </div>
    </div>
  </footer>

  <!-- Global Modal -->
  <div class="modal" data-modal hidden>
    <div class="modal__backdrop" data-modal-close></div>
    <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <div class="modal__header">
        <h3 id="modalTitle" class="h3">Modal</h3>
        <button class="btn btn--ghost btn--icon" type="button" aria-label="Tutup" data-modal-close>✕</button>
      </div>
      <div class="modal__body" data-modal-body>
        <p class="muted">Ini modal global. Kamu bisa isi konten dari JavaScript.</p>
      </div>
      <div class="modal__footer">
        <button class="btn btn--ghost" type="button" data-modal-close>Tutup</button>
        <button class="btn btn--primary" type="button" data-modal-okay>Oke</button>
      </div>
    </div>
  </div>

  <!-- Toasts -->
  <div class="toasts" aria-live="polite" aria-relevant="additions" data-toasts></div>

  <script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
