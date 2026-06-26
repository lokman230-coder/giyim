<?php
/**
 * Ahost One v25 — YENİ CUSTOMER SHELL LAYOUT
 * Sıfırdan yeniden tasarlanmış müşteri paneli layout
 */
$customer = function_exists('current_customer') ? current_customer() : null;
$customerName = $customer['name'] ?? $customer['full_name'] ?? 'Kullanıcı';
$customerEmail = $customer['email'] ?? '';
$customerInitials = strtoupper(substr($customerName, 0, 1));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Müşteri Panel') ?> — Ahost One</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/css/ao-new-theme.css') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/ao-new-theme-customer.css') ?>">
</head>
<body class="nt-customer-body">

<!-- Sidebar Overlay (Mobile) -->
<div class="nt-sidebar__overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- Customer Sidebar -->
<aside class="nt-customer__sidebar" id="customerSidebar">
  
  <!-- Sidebar Header -->
  <div class="nt-sidebar__header">
    <a href="<?= url('client') ?>" class="nt-sidebar__brand">
      <span class="nt-sidebar__logo">A</span>
      <span>Ahost One</span>
    </a>
  </div>
  
  <!-- Sidebar Navigation -->
  <nav class="nt-sidebar__nav">
    
    <div class="nt-sidebar__section">
      <div class="nt-sidebar__section-title">Genel</div>
      <a href="<?= url('client') ?>" class="nt-sidebar__link <?= isActiveRoute('client.dashboard') ?>">
        <b>⌂</b>
        <span>Dashboard</span>
      </a>
      <a href="<?= url('client/services') ?>" class="nt-sidebar__link <?= isActiveRoute('client.services') ?>">
        <b>📦</b>
        <span>Hizmetlerim</span>
      </a>
      <a href="<?= url('client/domains') ?>" class="nt-sidebar__link <?= isActiveRoute('client.domains') ?>">
        <b>🌐</b>
        <span>Domainler</span>
      </a>
      <a href="<?= url('client/invoices') ?>" class="nt-sidebar__link <?= isActiveRoute('client.invoices') ?>">
        <b>📄</b>
        <span>Faturalar</span>
        <?php if ($unpaidInvoices ?? 0 > 0): ?>
          <span class="nt-badge"><?= $unpaidInvoices ?></span>
        <?php endif; ?>
      </a>
    </div>
    
    <div class="nt-sidebar__section">
      <div class="nt-sidebar__section-title">Hesap</div>
      <a href="<?= url('client/profile') ?>" class="nt-sidebar__link <?= isActiveRoute('client.profile') ?>">
        <b>👤</b>
        <span>Profil</span>
      </a>
      <a href="<?= url('client/security') ?>" class="nt-sidebar__link <?= isActiveRoute('client.security') ?>">
        <b>🔒</b>
        <span>Güvenlik</span>
      </a>
      <a href="<?= url('client/credit') ?>" class="nt-sidebar__link <?= isActiveRoute('client.credit') ?>">
        <b>💳</b>
        <span>Kredi/Yükle</span>
      </a>
    </div>
    
    <div class="nt-sidebar__section">
      <div class="nt-sidebar__section-title">Araçlar</div>
      <a href="<?= url('client/builder') ?>" class="nt-sidebar__link <?= isActiveRoute('client.builder') ?>">
        <b>🎨</b>
        <span>Site Builder</span>
      </a>
      <a href="<?= url('client/seo-tools') ?>" class="nt-sidebar__link <?= isActiveRoute('client.seo-tools') ?>">
        <b>📈</b>
        <span>SEO Araçları</span>
      </a>
      <a href="<?= url('bilgi-bankasi') ?>" class="nt-sidebar__link">
        <b>📖</b>
        <span>Bilgi Bankası</span>
      </a>
    </div>
    
  </nav>
  
  <!-- Sidebar Footer -->
  <div class="nt-sidebar__footer">
    <div class="nt-sidebar__user">
      <div class="nt-sidebar__avatar"><?= e($customerInitials) ?></div>
      <div class="nt-sidebar__user-info">
        <div class="nt-sidebar__user-name"><?= e($customerName) ?></div>
        <div class="nt-sidebar__user-email"><?= e($customerEmail) ?></div>
      </div>
    </div>
    <div style="margin-top: 1rem; display: flex; gap: 0.5rem;">
      <a href="<?= url('client/settings') ?>" class="nt-btn nt-btn--sm nt-btn--ghost" style="flex: 1; justify-content: center;">
        ⚙️
      </a>
      <a href="<?= url('client/logout') ?>" class="nt-btn nt-btn--sm nt-btn--ghost" style="flex: 1; justify-content: center;">
        🚪
      </a>
    </div>
  </div>
  
</aside>

<!-- Main Content Area -->
<main class="nt-customer__main">
  
  <!-- Top Bar -->
  <header class="nt-customer__topbar">
    <div class="nt-topbar__left">
      <button class="nt-topbar__toggle" onclick="toggleSidebar()" aria-label="Menüyü aç/kapat">
        ☰
      </button>
      <div>
        <h1 class="nt-topbar__title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
        <div class="nt-topbar__breadcrumb">
          <a href="<?= url('client') ?>">Panel</a>
          <?php if (isset($breadcrumb)): foreach ($breadcrumb as $item): ?>
            <span>/</span>
            <a href="<?= e($item['url'] ?? '#') ?>"><?= e($item['label'] ?? '') ?></a>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>
    <div class="nt-topbar__actions">
      <a href="<?= url('cart') ?>" class="nt-btn nt-btn--icon nt-btn--secondary nt-btn--badge" data-badge="0">
        🛒
      </a>
      <a href="<?= url('client/notifications') ?>" class="nt-btn nt-btn--icon nt-btn--secondary nt-btn--badge" data-badge="0">
        🔔
      </a>
    </div>
  </header>
  
  <!-- Page Content -->
  <div class="nt-customer__content">
    <?= $content ?? '' ?>
  </div>
  
</main>

<!-- Mobile Bottom Navigation -->
<nav class="nt-mobile-bottom-nav">
  <div class="nt-mobile-bottom-nav__inner">
    <a class="nt-mobile-bottom-nav__item <?= isActiveRoute('client.dashboard') ?>" href="<?= url('client') ?>">
      <b>⌂</b>
      <span>Panel</span>
    </a>
    <a class="nt-mobile-bottom-nav__item <?= isActiveRoute('client.services') ?>" href="<?= url('client/services') ?>">
      <b>📦</b>
      <span>Hizmet</span>
    </a>
    <a class="nt-mobile-bottom-nav__item <?= isActiveRoute('client.domains') ?>" href="<?= url('client/domains') ?>">
      <b>🌐</b>
      <span>Domain</span>
    </a>
    <a class="nt-mobile-bottom-nav__item <?= isActiveRoute('client.invoices') ?>" href="<?= url('client/invoices') ?>">
      <b>📄</b>
      <span>Fatura</span>
    </a>
    <a class="nt-mobile-bottom-nav__item <?= isActiveRoute('client.profile') ?>" href="<?= url('client/profile') ?>">
      <b>👤</b>
      <span>Profil</span>
    </a>
  </div>
</nav>

<script>
function toggleSidebar() {
  const sidebar = document.getElementById('customerSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  sidebar.classList.toggle('open');
  overlay.classList.toggle('active');
  document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
}
</script>

</body>
</html>