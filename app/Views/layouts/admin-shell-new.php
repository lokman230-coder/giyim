<?php
/**
 * Ahost One v25 — YENİ ADMIN SHELL LAYOUT
 * Sıfırdan yeniden tasarlanmış admin panel layout
 */
$adminUser = $adminUser ?? null;
$adminName = $adminUser['name'] ?? $adminUser['full_name'] ?? 'Admin';
$adminRole = $adminUser['role'] ?? 'Yönetici';
$adminInitials = strtoupper(substr($adminName, 0, 1));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin Panel') ?> — Ahost One</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('assets/css/ao-new-theme.css') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/ao-new-theme-admin.css') ?>">
</head>
<body class="nt-admin-body">

<!-- Sidebar Overlay (Mobile) -->
<div class="nt-admin-overlay" id="adminOverlay" onclick="toggleAdminSidebar()"></div>

<!-- Admin Sidebar -->
<aside class="nt-admin__sidebar" id="adminSidebar">
  
  <!-- Sidebar Header -->
  <div class="nt-admin-sidebar__header">
    <a href="<?= url('admin') ?>" class="nt-admin-sidebar__logo">
      <span class="nt-admin-sidebar__logo-icon">A</span>
      <span>Ahost One</span>
    </a>
    <button class="nt-admin-sidebar__toggle" onclick="toggleAdminSidebar()">✕</button>
  </div>
  
  <!-- Sidebar Navigation -->
  <nav class="nt-admin-sidebar__nav">
    
    <div class="nt-admin-sidebar__section">
      <div class="nt-admin-sidebar__section-title">Dashboard</div>
      <a href="<?= url('admin') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.dashboard') ?>">
        <b>📊</b>
        <span>Dashboard</span>
      </a>
      <a href="<?= url('admin/customers') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.customers') ?>">
        <b>👥</b>
        <span>Müşteriler</span>
        <?php if ($newCustomersCount ?? 0 > 0): ?>
          <span class="nt-badge nt-badge--danger"><?= $newCustomersCount ?></span>
        <?php endif; ?>
      </a>
    </div>
    
    <div class="nt-admin-sidebar__section">
      <div class="nt-admin-sidebar__section-title">Ürün & Satış</div>
      <a href="<?= url('admin/orders') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.orders') ?>">
        <b>🛒</b>
        <span>Siparişler</span>
      </a>
      <a href="<?= url('admin/product-center') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.product-center') ?>">
        <b>📦</b>
        <span>Ürün Merkezi</span>
      </a>
      <a href="<?= url('admin/domain-center') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.domain-center') ?>">
        <b>🌐</b>
        <span>Domain Merkezi</span>
      </a>
      <a href="<?= url('admin/invoices') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.invoices') ?>">
        <b>📄</b>
        <span>Faturalar</span>
      </a>
    </div>
    
    <div class="nt-admin-sidebar__section">
      <div class="nt-admin-sidebar__section-title">Hosting & Sunucu</div>
      <a href="<?= url('admin/hosting-server') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.hosting-server') ?>">
        <b>🖥️</b>
        <span>Hosting & Sunucu</span>
      </a>
      <a href="<?= url('admin/build-center') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.build-center') ?>">
        <b>🔨</b>
        <span>Build Center</span>
      </a>
      <a href="<?= url('admin/health-center') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.health-center') ?>">
        <b>❤️</b>
        <span>Health Center</span>
      </a>
    </div>
    
    <div class="nt-admin-sidebar__section">
      <div class="nt-admin-sidebar__section-title">Otomasyon</div>
      <a href="<?= url('admin/automation') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.automation') ?>">
        <b>⚡</b>
        <span>Otomasyon</span>
      </a>
      <a href="<?= url('admin/ai-center') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.ai-center') ?>">
        <b>🤖</b>
        <span>AI Center</span>
      </a>
      <a href="<?= url('admin/support') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.support') ?>">
        <b>🎧</b>
        <span>Destek</span>
      </a>
    </div>
    
    <div class="nt-admin-sidebar__section">
      <div class="nt-admin-sidebar__section-title">Sistem</div>
      <a href="<?= url('admin/settings') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.settings') ?>">
        <b>⚙️</b>
        <span>Ayarlar</span>
      </a>
      <a href="<?= url('admin/module-center') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.module-center') ?>">
        <b>🧩</b>
        <span>Modül Merkezi</span>
      </a>
      <a href="<?= url('admin/update-center') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.update-center') ?>">
        <b>🔄</b>
        <span>Güncellemeler</span>
        <?php if ($updateCount ?? 0 > 0): ?>
          <span class="nt-badge nt-badge--danger"><?= $updateCount ?></span>
        <?php endif; ?>
      </a>
      <a href="<?= url('admin/logs') ?>" class="nt-admin-sidebar__link <?= isActiveRoute('admin.logs') ?>">
        <b>📋</b>
        <span>Sistem Logları</span>
      </a>
    </div>
    
  </nav>
  
  <!-- Sidebar Footer -->
  <div class="nt-admin-sidebar__footer">
    <div class="nt-admin-sidebar__user">
      <div class="nt-admin-sidebar__avatar"><?= e($adminInitials) ?></div>
      <div class="nt-admin-sidebar__user-info">
        <div class="nt-admin-sidebar__user-name"><?= e($adminName) ?></div>
        <div class="nt-admin-sidebar__user-role"><?= e($adminRole) ?></div>
      </div>
    </div>
  </div>
  
</aside>

<!-- Main Content Area -->
<main class="nt-admin__main">
  
  <!-- Top Bar -->
  <header class="nt-admin__topbar">
    <div class="nt-admin-topbar__left">
      <button class="nt-admin-topbar__toggle" onclick="toggleAdminSidebar()" aria-label="Menüyü aç/kapat">
        ☰
      </button>
      <div class="nt-admin-topbar__breadcrumb">
        <a href="<?= url('admin') ?>">Admin</a>
        <?php if (isset($breadcrumb)): foreach ($breadcrumb as $item): ?>
          <span>/</span>
          <a href="<?= e($item['url'] ?? '#') ?>"><?= e($item['label'] ?? '') ?></a>
        <?php endforeach; endif; ?>
      </div>
    </div>
    
    <div class="nt-admin-topbar__search">
      <input type="text" placeholder="Ara...">
    </div>
    
    <div class="nt-admin-topbar__actions">
      <a href="<?= url('') ?>" class="nt-btn nt-btn--sm nt-btn--ghost" target="_blank">
        🏠 Site
      </a>
      <a href="<?= url('admin/notifications') ?>" class="nt-btn nt-btn--icon nt-btn--secondary nt-btn--badge" data-badge="0">
        🔔
      </a>
      <a href="<?= url('admin/logout') ?>" class="nt-btn nt-btn--sm nt-btn--ghost">
        🚪
      </a>
    </div>
  </header>
  
  <!-- Page Content -->
  <div class="nt-admin__content">
    <?= $content ?? '' ?>
  </div>
  
</main>

<!-- Mobile Bottom Navigation -->
<nav class="nt-admin-mobile-nav">
  <div class="nt-admin-mobile-nav__inner">
    <a class="nt-admin-mobile-nav__item <?= isActiveRoute('admin.dashboard') ?>" href="<?= url('admin') ?>">
      <b>📊</b>
      <span>Panel</span>
    </a>
    <a class="nt-admin-mobile-nav__item <?= isActiveRoute('admin.orders') ?>" href="<?= url('admin/orders') ?>">
      <b>🛒</b>
      <span>Sipariş</span>
    </a>
    <a class="nt-admin-mobile-nav__item <?= isActiveRoute('admin.customers') ?>" href="<?= url('admin/customers') ?>">
      <b>👥</b>
      <span>Müşteri</span>
    </a>
    <a class="nt-admin-mobile-nav__item <?= isActiveRoute('admin.support') ?>" href="<?= url('admin/support') ?>">
      <b>🎧</b>
      <span>Destek</span>
    </a>
    <a class="nt-admin-mobile-nav__item <?= isActiveRoute('admin.settings') ?>" href="<?= url('admin/settings') ?>">
      <b>⚙️</b>
      <span>Ayarlar</span>
    </a>
  </div>
</nav>

<script>
function toggleAdminSidebar() {
  const sidebar = document.getElementById('adminSidebar');
  const overlay = document.getElementById('adminOverlay');
  sidebar.classList.toggle('open');
  overlay.classList.toggle('active');
  document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
}

// Quick search functionality
document.querySelector('.nt-admin-topbar__search input')?.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    const query = this.value.trim();
    if (query) {
      window.location.href = '<?= url('admin/search') ?>?q=' + encodeURIComponent(query);
    }
  }
});
</script>

</body>
</html>