<?php
/**
 * Ahost One v25 — YENİ UNİFİED HEADER
 * Sıfırdan yeniden tasarlanmış modern header
 */
$aoHeaderContext = $aoHeaderContext ?? 'site';
$aoIsAuth = in_array($aoHeaderContext, ['auth','admin-login','customer-login'], true);
$aoIsClient = $aoHeaderContext === 'client';
$aoCustomer = function_exists('current_customer') ? current_customer() : null;
$aoCartCount = function_exists('ao_cart_count') ? (int)ao_cart_count() : 0;
$aoLogo = function_exists('ao_brand_logo_url') ? ao_brand_logo_url() : '';
$aoMenu = [
  ['Hosting', 'hosting'],
  ['Domain', 'domain'],
  ['Sunucular', 'vps'],
  ['Site Builder', 'sitebuilder'],
  ['Mobile Builder', 'mobilebuilder'],
  ['Marketplace', 'marketplace'],
  ['Blog', 'blog'],
  ['Destek', 'bilgi-bankasi'],
];
?>
<!-- YENİ HEADER -->
<header class="nt-header" id="mainHeader" data-header-context="<?= e($aoHeaderContext) ?>">
  <div class="nt-header__inner">
    
    <!-- Brand -->
    <a class="nt-brand" href="<?= url('') ?>" aria-label="Ahost One Ana Sayfa">
      <span class="nt-brand__icon">A</span>
      <?php if($aoLogo): ?>
        <img src="<?= e($aoLogo) ?>" alt="Ahost One" onerror="this.remove()">
      <?php else: ?>
        <span>Ahost One</span>
      <?php endif; ?>
    </a>
    
    <!-- Mobile Menu Toggle -->
    <button class="nt-menu-toggle" type="button" aria-label="Menüyü aç/kapat" onclick="toggleMobileMenu()">
      <span id="menuIcon">☰</span>
    </button>
    
    <!-- Navigation -->
    <nav class="nt-nav" id="mainNav">
      <?php foreach($aoMenu as $item): ?>
        <a href="<?= url($item[1]) ?>" class="nt-nav__link" data-nav-link>
          <?= e($item[0]) ?>
        </a>
      <?php endforeach; ?>
    </nav>
    
    <!-- Header Actions -->
    <div class="nt-header__actions">
      <?php if(!$aoIsAuth): ?>
        <!-- Cart Button -->
        <a class="nt-btn nt-btn--icon nt-btn--secondary nt-btn--badge" 
           href="<?= url('cart') ?>" 
           aria-label="Sepet"
           data-badge="<?= $aoCartCount > 0 ? $aoCartCount : '' ?>">
          🛒
        </a>
      <?php endif; ?>
      
      <?php if($aoCustomer): ?>
        <!-- Customer Panel -->
        <a class="nt-btn nt-btn--secondary" href="<?= url('client') ?>">
          Panel
        </a>
        <a class="nt-btn nt-btn--primary" href="<?= url('client/logout') ?>">
          Çıkış
        </a>
      <?php else: ?>
        <!-- Login -->
        <a class="nt-btn nt-btn--ghost" href="<?= url('client/login') ?>">
          Giriş Yap
        </a>
        <a class="nt-btn nt-btn--primary" href="<?= url('client/register') ?>">
          Hemen Başla
        </a>
      <?php endif; ?>
    </div>
    
  </div>
</header>

<!-- Mobile Navigation Overlay -->
<div class="nt-mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>

<!-- Mobile Navigation Menu -->
<nav class="nt-mobile-menu" id="mobileMenu">
  <div class="nt-mobile-menu__header">
    <span class="nt-brand">
      <span class="nt-brand__icon">A</span>
      <span>Ahost One</span>
    </span>
    <button class="nt-menu-toggle" onclick="toggleMobileMenu()">✕</button>
  </div>
  <div class="nt-mobile-menu__nav">
    <?php foreach($aoMenu as $item): ?>
      <a href="<?= url($item[1]) ?>" class="nt-mobile-menu__link">
        <?= e($item[0]) ?>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="nt-mobile-menu__footer">
    <?php if($aoCustomer): ?>
      <a class="nt-btn nt-btn--primary" href="<?= url('client') ?>">Panel</a>
    <?php else: ?>
      <a class="nt-btn nt-btn--primary" href="<?= url('client/login') ?>">Giriş Yap</a>
      <a class="nt-btn nt-btn--secondary" href="<?= url('client/register') ?>">Kayıt Ol</a>
    <?php endif; ?>
  </div>
</nav>

<style>
/* Mobile Menu Styles */
.nt-mobile-overlay {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 999;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.nt-mobile-overlay.active {
  display: block;
  opacity: 1;
}

.nt-mobile-menu {
  display: none;
  position: fixed;
  top: 0;
  right: 0;
  width: min(320px, 85vw);
  height: 100vh;
  background: white;
  z-index: 1001;
  transform: translateX(100%);
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  overflow-y: auto;
}

.nt-mobile-menu.active {
  transform: translateX(0);
}

.nt-mobile-menu__header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  border-bottom: 1px solid var(--nt-border);
}

.nt-mobile-menu__nav {
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.nt-mobile-menu__link {
  display: block;
  padding: 0.875rem 1rem;
  color: var(--nt-text-secondary);
  font-weight: 600;
  border-radius: var(--nt-radius);
  text-decoration: none;
  transition: all 0.15s ease;
}

.nt-mobile-menu__link:hover {
  background: var(--nt-bg-muted);
  color: var(--nt-primary);
}

.nt-mobile-menu__footer {
  padding: 1rem;
  border-top: 1px solid var(--nt-border);
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.nt-mobile-menu__footer .nt-btn {
  width: 100%;
  justify-content: center;
}

/* Header scroll effect */
.nt-header.scrolled {
  box-shadow: var(--nt-shadow-sm);
}
</style>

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

// Header scroll effect
window.addEventListener('scroll', function() {
  const header = document.getElementById('mainHeader');
  if (window.scrollY > 10) {
    header.classList.add('scrolled');
  } else {
    header.classList.remove('scrolled');
  }
});

// Active nav link
document.addEventListener('DOMContentLoaded', function() {
  const currentPath = window.location.pathname;
  const navLinks = document.querySelectorAll('[data-nav-link]');
  
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPath || currentPath.startsWith(href + '/')) {
      link.classList.add('active');
    }
  });
});
</script>