<?php
/**
 * Ahost One v25 — YENİ ANA SAYFA
 */
$homeGroups=[]; $homeProducts=[];
try{
    $homeGroups=ao_v2335_product_groups();
    $homeProducts=ao_v2335_products();
}catch(Throwable $e){}
$homeByGroup=[];
foreach($homeProducts as $item) $homeByGroup[(string)($item['group_slug']??'diger')][]=$item;
function ao_home_product_icon($type){
    $type=mb_strtolower((string)$type,'UTF-8');
    if(str_contains($type,'hosting')) return '☁️';
    if(str_contains($type,'server')||str_contains($type,'vps')) return '🖥️';
    if(str_contains($type,'domain')) return '🌐';
    if(str_contains($type,'ssl')) return '🔒';
    if(str_contains($type,'mobile')) return '📱';
    if(str_contains($type,'web')||str_contains($type,'site')) return '🎨';
    if(str_contains($type,'seo')) return '📈';
    if(str_contains($type,'market')) return 'PRO';
    return '🚀';
}
?>

<!-- HERO SECTION -->
<section class="nt-hero">
  <div class="nt-hero__inner">
    <div class="nt-hero__content">
      <span class="nt-hero__kicker">Yeni nesil dijital hizmet platformu</span>
      <h1 class="nt-hero__title">İşinizi büyüten tüm dijital çözümler <span class="gradient">tek merkezde</span>.</h1>
      <p class="nt-hero__description">Hosting, domain, sunucu, web tasarım, mobil uygulama ve dijital hizmetleri modern bir deneyimle keşfedin.</p>
      <div class="nt-hero__actions">
        <a href="#tum-urunler" class="nt-btn nt-btn--primary nt-btn--lg">Ürünleri Keşfet</a>
        <a href="<?= url('referanslar') ?>" class="nt-btn nt-btn--secondary nt-btn--lg">Referansları İncele</a>
        <a href="<?= url('domain') ?>" class="nt-btn nt-btn--soft nt-btn--lg">Domain Sorgula</a>
      </div>
    </div>
    <div class="nt-hero__visual">
      <div class="nt-hero__card">
        <span class="nt-hero__kicker">Akıllı Domain Arama</span>
        <h2 style="font-size:1.5rem;margin-bottom:1rem;">Markanız için doğru ad bulun</h2>
        <form>
          <div class="nt-form-group">
            <input type="text" class="nt-input" placeholder="ornekdomain.com" data-domain-input>
          </div>
          <button type="button" class="nt-btn nt-btn--primary" style="width:100%" data-domain-search>Sorgula</button>
          <div class="nt-tld-row">
            <span>.com <strong class="ao-price" data-price-base="<?= number_format(ao_domain_sale_price('com'),2,'.','') ?>">₺<?= number_format(ao_domain_sale_price('com'),2,',','.') ?></strong></span>
            <span>.net <strong class="ao-price" data-price-base="<?= number_format(ao_domain_sale_price('net'),2,'.','') ?>">₺<?= number_format(ao_domain_sale_price('net'),2,',','.') ?></strong></span>
            <span>.org <strong class="ao-price" data-price-base="<?= number_format(ao_domain_sale_price('org'),2,'.','') ?>">₺<?= number_format(ao_domain_sale_price('org'),2,',','.') ?></strong></span>
          </div>
        </form>
        <div class="ao-domain-search-result" data-domain-search-result></div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="nt-section" style="padding-top:0;margin-top:-3rem;position:relative;z-index:10;">
  <div class="nt-container">
    <div class="nt-stats nt-card" style="border-radius:var(--nt-radius-xl);">
      <div class="nt-stat"><div class="nt-stat__value"><?= count($homeProducts) ?>+</div><div class="nt-stat__label">Düzenlenebilir ürün</div></div>
      <div class="nt-stat"><div class="nt-stat__value"><?= count($homeGroups) ?></div><div class="nt-stat__label">Çözüm kategorisi</div></div>
      <div class="nt-stat"><div class="nt-stat__value">7/24</div><div class="nt-stat__label">Merkezi yönetim</div></div>
      <div class="nt-stat"><div class="nt-stat__value">✓</div><div class="nt-stat__label">Premium SaaS deneyimi</div></div>
    </div>
  </div>
</section>

<!-- PRODUCTS CATALOG -->
<section class="nt-section" id="tum-urunler">
  <div class="nt-container">
    <div class="nt-section-header">
      <div>
        <span class="nt-badge nt-badge--primary" style="margin-bottom:0.75rem;">Tüm ürün ve hizmetler</span>
        <h2>İhtiyacınıza uygun çözümü seçin</h2>
        <p>Bu katalog Ürün Merkezi ile senkron çalışır.</p>
      </div>
      <a href="<?= url('urunler') ?>" class="nt-btn nt-btn--soft">Katalog Görünümü →</a>
    </div>
    
    <div class="nt-pills" style="margin-bottom:2rem;">
      <?php foreach($homeGroups as $group): if(empty($homeByGroup[$group['slug']])) continue; ?>
        <a href="#grup-<?= e($group['slug']) ?>" class="nt-pill"><?= e($group['name']) ?></a>
      <?php endforeach; ?>
    </div>
    
    <?php foreach($homeGroups as $group): $groupProducts=$homeByGroup[$group['slug']]??[]; if(!$groupProducts) continue; ?>
      <div class="nt-product-section" id="grup-<?= e($group['slug']) ?>" style="margin-bottom:4rem;">
        <div class="nt-section-title">
          <div>
            <span class="nt-badge"><?= e($group['type']??'Çözüm') ?></span>
            <h3><?= e($group['name']) ?></h3>
            <p><?= e($group['description']??'') ?></p>
          </div>
          <a href="<?= url('urun-grubu/'.$group['slug']) ?>" class="nt-btn nt-btn--ghost">Grubu incele →</a>
        </div>
        <div class="nt-grid nt-grid--auto">
          <?php foreach($groupProducts as $product): $price=ao_v2335_primary_price($product); $amount=(float)($price['amount']??0); ?>
            <div class="nt-product-card">
              <span class="nt-product-card__badge"><?= e($group['name']) ?></span>
              <div class="nt-product-card__icon"><?= e(ao_home_product_icon(($product['type']??'').' '.($group['type']??''))) ?></div>
              <span class="nt-product-card__category"><?= e($group['name']) ?></span>
              <h4 class="nt-product-card__title"><?= e($product['name']) ?></h4>
              <p class="nt-product-card__description"><?= e(mb_substr(strip_tags((string)($product['short_description']??$product['description']??'')),0,120)) ?></p>
              <div class="nt-product-card__price">
                <?php if($amount>0): ?>
                  <strong class="ao-price" data-price-base="<?= e(number_format($amount,2,'.','')) ?>">₺<?= number_format($amount,2,',','.') ?></strong>
                  <span>/ <?= e(ao_v2335_cycle_label($price['cycle']??'monthly')) ?></span>
                <?php else: ?><strong>Teklif Al</strong><?php endif; ?>
              </div>
              <div class="nt-product-card__actions">
                <a href="<?= url('urun/'.$product['slug']) ?>" class="nt-btn nt-btn--secondary nt-btn--sm">İncele</a>
                <a href="<?= url('cart/add?product='.rawurlencode($product['slug'])) ?>" class="nt-btn nt-btn--primary nt-btn--sm">Satın Al</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- REFERENCE CTA -->
<section class="nt-section nt-section-cta">
  <div class="nt-container">
    <div class="nt-cta-box">
      <div>
        <span class="nt-badge nt-badge--primary">Web ve Android projeleri</span>
        <h2>Fikirden yayına uzanan seçili çalışmalar</h2>
        <p>10 web sitesi ve 10 Android uygulama referansını inceleyin.</p>
      </div>
      <a href="<?= url('referanslar') ?>" class="nt-btn nt-btn--primary nt-btn--lg">Referansları Gör →</a>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="nt-section">
  <div class="nt-container">
    <div class="text-center" style="margin-bottom:3rem;">
      <span class="nt-badge nt-badge--primary" style="margin-bottom:1rem;">Premium müşteri deneyimi</span>
      <h2>İncelemeden satın almaya kadar sade bir yolculuk</h2>
    </div>
    <div class="nt-grid nt-grid--3">
      <div class="nt-feature-card"><div class="nt-feature-card__icon">📋</div><h3 class="nt-feature-card__title">Şeffaf Katalog</h3><p class="nt-feature-card__description">Ürün grupları, içerikler ve güncel fiyatlar tek sayfada karşılaştırılır.</p></div>
      <div class="nt-feature-card"><div class="nt-feature-card__icon">🔍</div><h3 class="nt-feature-card__title">Detaylı İnceleme</h3><p class="nt-feature-card__description">Her ürünün açıklaması, özellikleri ve fiyat seçenekleri ayrı sayfada sunulur.</p></div>
      <div class="nt-feature-card"><div class="nt-feature-card__icon">⚡</div><h3 class="nt-feature-card__title">Merkezi Yönetim</h3><p class="nt-feature-card__description">Admin panelindeki değişiklikler siteye otomatik yansır.</p></div>
    </div>
  </div>
</section>

<style>
.nt-section-cta .nt-cta-box { background:var(--nt-gradient-hero); border-radius:var(--nt-radius-xl); padding:3rem; display:flex; justify-content:space-between; align-items:center; gap:2rem; }
.nt-tld-row { display:grid; grid-template-columns:repeat(3,1fr); gap:0.75rem; margin-top:1.5rem; }
.nt-tld-row span { display:flex; flex-direction:column; align-items:center; padding:0.75rem; background:var(--nt-bg-muted); border-radius:var(--nt-radius); font-size:0.875rem; color:var(--nt-text-muted); }
.nt-tld-row strong { font-size:1rem; font-weight:700; color:var(--nt-text-primary); }
.nt-section-header { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:2rem; }
@media(max-width:768px){ .nt-section-cta .nt-cta-box{flex-direction:column;text-align:center} }
</style>
