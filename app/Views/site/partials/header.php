<?php
/**
 * Ahost One v25 — YENİ SITE HEADER
 * Sıfırdan yeniden tasarlanmış modern header
 */
$pageTitle = $pageTitle ?? 'Ahost One';
$aoHeadContext = 'site';
$aoHeadTitleSuffix = 'Ahost One';
require __DIR__ . '/../../shared/layout-head.php';
?>
<body data-app="site" class="nt-body site-body">
  
<!-- YENİ HEADER -->
<header class="nt-header" id="mainHeader">
  <div class="nt-header__inner">
    
    <!-- Brand -->
    <a class="nt-brand" href="<?= url('') ?>">
      <span class="nt-brand__icon">A</span>
      <span>Ahost One</span>
    </a>
    
    <!-- Mobile Toggle -->
    <button class="nt-menu-toggle" onclick="toggleMobileMenu()" aria-label="Menü">
      <span id="menuIcon">☰</span>
    </button>
    
    <!-- Navigation -->
    <nav class="nt-nav" id="mainNav">
      <a href="<?= url('hosting') ?>" class="nt-nav__link">Hosting</a>
      <a href="<?= url('domain') ?>" class="nt-nav__link">Domain</a>
      <a href="<?= url('vps') ?>" class="nt-nav__link">Sunucular</a>
      <a href="<?= url('sitebuilder') ?>" class="nt-nav__link">Site Builder</a>
      <a href="<?= url('mobilebuilder') ?>" class="nt-nav__link">Mobile Builder</a>
      <a href="<?= url('marketplace') ?>" class="nt-nav__link">Marketplace</a>
      <a href="<?= url('blog') ?>" class="nt-nav__link">Blog</a>
      <a href="<?= url('bilgi-bankasi') ?>" class="nt-nav__link">Destek</a>
    </nav>
    
    <!-- Actions -->
    <div class="nt-header__actions">
      <a href="<?= url('cart') ?>" class="nt-btn nt-btn--icon nt-btn--secondary nt-btn--badge" data-badge="0">🛒</a>
      <?php if (function_exists('current_customer') && current_customer()): ?>
        <a href="<?= url('client') ?>" class="nt-btn nt-btn--secondary">Panel</a>
      <?php else: ?>
        <a href="<?= url('client/login') ?>" class="nt-btn nt-btn--ghost">Giriş</a>
        <a href="<?= url('client/register') ?>" class="nt-btn nt-btn--primary">Başla</a>
      <?php endif; ?>
    </div>
    
  </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="nt-mobile-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>

<!-- Mobile Menu -->
<nav class="nt-mobile-menu" id="mobileMenu">
  <div class="nt-mobile-menu__header">
    <span class="nt-brand"><span class="nt-brand__icon">A</span> Ahost One</span>
    <button onclick="toggleMobileMenu()">✕</button>
  </div>
  <div class="nt-mobile-menu__nav">
    <a href="<?= url('hosting') ?>">Hosting</a>
    <a href="<?= url('domain') ?>">Domain</a>
    <a href="<?= url('vps') ?>">Sunucular</a>
    <a href="<?= url('sitebuilder') ?>">Site Builder</a>
    <a href="<?= url('mobilebuilder') ?>">Mobile Builder</a>
    <a href="<?= url('marketplace') ?>">Marketplace</a>
    <a href="<?= url('blog') ?>">Blog</a>
    <a href="<?= url('bilgi-bankasi') ?>">Destek</a>
  </div>
  <div class="nt-mobile-menu__footer">
    <?php if (function_exists('current_customer') && current_customer()): ?>
      <a href="<?= url('client') ?>" class="nt-btn nt-btn--primary" style="width:100%;justify-content:center;">Panel</a>
    <?php else: ?>
      <a href="<?= url('client/login') ?>" class="nt-btn nt-btn--secondary" style="width:100%;justify-content:center;">Giriş Yap</a>
      <a href="<?= url('client/register') ?>" class="nt-btn nt-btn--primary" style="width:100%;justify-content:center;">Kayıt Ol</a>
    <?php endif; ?>
  </div>
</nav>

<!-- Main Content -->
<main class="nt-main site-main">
