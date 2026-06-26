<?php
/**
 * Ahost One v25 — YENİ FOOTER
 * Sıfırdan yeniden tasarlanmış modern footer
 */
?>
<!-- YENİ FOOTER -->
<footer class="nt-footer">
  <div class="nt-container">
    
    <!-- Footer Grid -->
    <div class="nt-footer__grid">
      
      <!-- Brand Column -->
      <div class="nt-footer__brand">
        <div class="nt-footer__logo">
          <span class="nt-brand__icon">A</span>
          <span>Ahost One</span>
        </div>
        <p class="nt-footer__description">
          İşinizi büyüten tüm dijital çözümler tek merkezde. 
          Hosting, domain, sunucu ve daha fazlası için güvenilir çözüm ortağınız.
        </p>
        <div class="nt-footer__social">
          <a href="#" aria-label="Twitter">𝕏</a>
          <a href="#" aria-label="LinkedIn">in</a>
          <a href="#" aria-label="GitHub">⌂</a>
          <a href="#" aria-label="YouTube">▶</a>
        </div>
      </div>
      
      <!-- Services Column -->
      <div class="nt-footer__column">
        <h4>Hizmetler</h4>
        <ul class="nt-footer__links">
          <li><a href="<?= url('hosting') ?>">Web Hosting</a></li>
          <li><a href="<?= url('vps') ?>">VPS Sunucular</a></li>
          <li><a href="<?= url('domain') ?>">Domain Kayıt</a></li>
          <li><a href="<?= url('ssl') ?>">SSL Sertifikaları</a></li>
          <li><a href="<?= url('sitebuilder') ?>">Site Builder</a></li>
          <li><a href="<?= url('mobilebuilder') ?>">Mobile Builder</a></li>
        </ul>
      </div>
      
      <!-- Company Column -->
      <div class="nt-footer__column">
        <h4>Şirket</h4>
        <ul class="nt-footer__links">
          <li><a href="<?= url('hakkimizda') ?>">Hakkımızda</a></li>
          <li><a href="<?= url('blog') ?>">Blog</a></li>
          <li><a href="<?= url('referanslar') ?>">Referanslar</a></li>
          <li><a href="<?= url('iletisim') ?>">İletişim</a></li>
          <li><a href="<?= url('kariyer') ?>">Kariyer</a></li>
        </ul>
      </div>
      
      <!-- Support Column -->
      <div class="nt-footer__column">
        <h4>Destek</h4>
        <ul class="nt-footer__links">
          <li><a href="<?= url('bilgi-bankasi') ?>">Bilgi Bankası</a></li>
          <li><a href="<?= url('destek') ?>">Destek Merkezi</a></li>
          <li><a href="<?= url('sikca-sorulan-sorular') ?>">SSS</a></li>
          <li><a href="<?= url('guvenlik') ?>">Güvenlik</a></li>
          <li><a href="<?= url('gizlilik') ?>">Gizlilik Politikası</a></li>
          <li><a href="<?= url('kullanim-kosullari') ?>">Kullanım Koşulları</a></li>
        </ul>
      </div>
      
    </div>
    
    <!-- Footer Bottom -->
    <div class="nt-footer__bottom">
      <span>© <?= date('Y') ?> Ahost One. Tüm hakları saklıdır.</span>
      <span>Tüm fiyatlar TL cinsindendir ve KDV hariçtir.</span>
    </div>
    
  </div>
</footer>

<!-- Mobile Bottom Navigation -->
<nav class="nt-mobile-nav" aria-label="Mobil hızlı menü">
  <div class="nt-mobile-nav__inner">
    <a class="nt-mobile-nav__item" href="<?= url('') ?>">
      <b>⌂</b>
      <span>Ana Sayfa</span>
    </a>
    <a class="nt-mobile-nav__item" href="<?= url('domain') ?>">
      <b>🌐</b>
      <span>Domain</span>
    </a>
    <a class="nt-mobile-nav__item" href="<?= url('hosting') ?>">
      <b>📦</b>
      <span>Hosting</span>
    </a>
    <a class="nt-mobile-nav__item" href="<?= url('bilgi-bankasi') ?>">
      <b>📖</b>
      <span>Destek</span>
    </a>
    <a class="nt-mobile-nav__item" href="<?= url('client') ?>">
      <b>👤</b>
      <span>Panel</span>
    </a>
  </div>
</nav>