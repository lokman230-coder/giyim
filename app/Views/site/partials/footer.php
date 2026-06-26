</main>

<!-- YENİ FOOTER -->
<footer class="nt-footer">
  <div class="nt-container">
    <div class="nt-footer__grid">
      <div class="nt-footer__brand">
        <div class="nt-footer__logo">
          <span class="nt-brand__icon">A</span>
          <span>Ahost One</span>
        </div>
        <p class="nt-footer__description">
          İşinizi büyüten tüm dijital çözümler tek merkezde.
        </p>
        <div class="nt-footer__social">
          <a href="#">𝕏</a>
          <a href="#">in</a>
          <a href="#">⌂</a>
        </div>
      </div>
      <div class="nt-footer__column">
        <h4>Hizmetler</h4>
        <ul class="nt-footer__links">
          <li><a href="<?= url('hosting') ?>">Web Hosting</a></li>
          <li><a href="<?= url('vps') ?>">VPS Sunucular</a></li>
          <li><a href="<?= url('domain') ?>">Domain Kayıt</a></li>
          <li><a href="<?= url('ssl') ?>">SSL Sertifikaları</a></li>
        </ul>
      </div>
      <div class="nt-footer__column">
        <h4>Şirket</h4>
        <ul class="nt-footer__links">
          <li><a href="<?= url('hakkimizda') ?>">Hakkımızda</a></li>
          <li><a href="<?= url('blog') ?>">Blog</a></li>
          <li><a href="<?= url('referanslar') ?>">Referanslar</a></li>
        </ul>
      </div>
      <div class="nt-footer__column">
        <h4>Destek</h4>
        <ul class="nt-footer__links">
          <li><a href="<?= url('bilgi-bankasi') ?>">Bilgi Bankası</a></li>
          <li><a href="<?= url('destek') ?>">Destek Merkezi</a></li>
          <li><a href="<?= url('sikca-sorulan-sorular') ?>">SSS</a></li>
        </ul>
      </div>
    </div>
    <div class="nt-footer__bottom">
      <span>© <?= date('Y') ?> Ahost One. Tüm hakları saklıdır.</span>
      <span>Tüm fiyatlar TL cinsindendir.</span>
    </div>
  </div>
</footer>

<!-- Mobile Bottom Nav -->
<nav class="nt-mobile-bottom-nav" aria-label="Mobil menü">
  <a href="<?= url('') ?>"><b>⌂</b><span>Ana</span></a>
  <a href="<?= url('domain') ?>"><b>🌐</b><span>Domain</span></a>
  <a href="<?= url('hosting') ?>"><b>📦</b><span>Paket</span></a>
  <a href="<?= url('bilgi-bankasi') ?>"><b>📖</b><span>Destek</span></a>
  <a href="<?= url('client') ?>"><b>👤</b><span>Panel</span></a>
</nav>

<script>
function toggleMobileMenu() {
  const menu = document.getElementById('mobileMenu');
  const overlay = document.getElementById('mobileOverlay');
  const icon = document.getElementById('menuIcon');
  menu.classList.toggle('active');
  overlay.classList.toggle('active');
  document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
  icon.textContent = menu.classList.contains('active') ? '✕' : '☰';
}
window.addEventListener('scroll', function() {
  const header = document.getElementById('mainHeader');
  header.classList.toggle('scrolled', window.scrollY > 10);
});
</script>
</body></html>
