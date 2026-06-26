<?php
/**
 * Ahost One v25 — YENİ ÜRÜN KATALOĞU
 */
$groups = $groups ?? [];
$products = $products ?? [];
$selectedGroup = $selectedGroup ?? null;

function ao_v2339_product_icon($type){
  $type = mb_strtolower((string)$type,'UTF-8');
  if(str_contains($type,'hosting')) return '☁️';
  if(str_contains($type,'server') || str_contains($type,'vps')) return '🖥️';
  if(str_contains($type,'domain')) return '🌐';
  if(str_contains($type,'ssl')) return '🔒';
  if(str_contains($type,'web')) return '🎨';
  if(str_contains($type,'mobile')) return '📱';
  if(str_contains($type,'seo')) return '📈';
  return '🚀';
}
function ao_v2339_product_features($p){
  $text = trim(strip_tags((string)($p['short_description'] ?? $p['description'] ?? '')));
  $features = [];
  $patterns = [
    'DISK\s+([^A-Z]+?)(?=\s+(TRAF|TRAFİK|BANDWIDTH|DATABASE|EMAIL|TLD|$))' => '$1 SSD Disk',
    '(TRAF|TRAFİK|BANDWIDTH)\s+([^A-Z]+?)(?=\s+(DATABASE|EMAIL|TLD|DISK|$))' => '$2 Trafik',
    'DATABASE\s+([^A-Z]+?)(?=\s+(EMAIL|TLD|DISK|TRAF|$))' => '$1 Veritabanı',
    'EMAIL\s+([^A-Z]+?)(?=\s+(TLD|DISK|TRAF|DATABASE|$))' => '$1 E-posta',
  ];
  foreach($patterns as $rx => $fmt){
    if(preg_match('~'.$rx.'~iu', $text, $m)){
      $val = trim($m[count($m)-1]);
      $val = preg_replace('~\s+~',' ',$val);
      $features[] = trim(str_replace(['$1','$2'], [$m[1]??$val,$m[2]??$val], $fmt));
    }
  }
  $features = array_values(array_filter(array_unique($features)));
  if(count($features) >= 2) return array_slice($features,0,5);
  $type = mb_strtolower((string)($p['type'] ?? $p['group_name'] ?? ''),'UTF-8');
  if(str_contains($type,'hosting')) return ['NVMe SSD altyapı','Ücretsiz SSL','7/24 destek'];
  if(str_contains($type,'server') || str_contains($type,'vps')) return ['Yüksek performans','Ölçeklenebilir','Anlık teslimat'];
  if(str_contains($type,'domain')) return ['Hızlı kayıt','DNS yönetimi','Transfer desteği'];
  return ['Kurumsal çözüm','Hızlı teslimat','Uzman destek'];
}
?>

<!-- HERO -->
<section class="nt-hero nt-hero--compact">
  <div class="nt-container">
    <div class="nt-hero__inner" style="grid-template-columns:1fr auto;">
      <div class="nt-hero__content">
        <span class="nt-hero__kicker">Ürün Merkezi</span>
        <h1 class="nt-hero__title" style="font-size:clamp(2rem,4vw,3rem);">
          <?= $selectedGroup ? e($selectedGroup['name']) : 'Ahost One Ürünleri' ?>
        </h1>
        <p class="nt-hero__description">
          <?= $selectedGroup ? e($selectedGroup['description'] ?? 'Bu gruba ait ürünler.') : 'Hosting, VPS, domain, SiteBuilder ve dijital hizmet paketlerini inceleyin.' ?>
        </p>
        <div class="nt-hero__actions">
          <a href="<?= url('client/register') ?>" class="nt-btn nt-btn--primary nt-btn--lg">Sipariş Başlat</a>
          <a href="<?= url('domain') ?>" class="nt-btn nt-btn--secondary nt-btn--lg">Domain Sorgula</a>
        </div>
      </div>
      <div class="nt-hero__visual" style="display:grid;place-items:center;">
        <div style="width:120px;height:120px;background:var(--nt-gradient-primary);border-radius:var(--nt-radius-xl);display:grid;place-items:center;font-size:3rem;">🚀</div>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCTS -->
<section class="nt-section">
  <div class="nt-container">
    
    <!-- Filter Pills -->
    <?php if($groups): ?>
    <div class="nt-pills" style="margin-bottom:2rem;background:var(--nt-bg-surface);padding:0.75rem;border-radius:var(--nt-radius-lg);border:1px solid var(--nt-border);">
      <a href="<?= url('urunler') ?>" class="nt-pill <?= !$selectedGroup ? 'active' : '' ?>">Tüm Ürünler</a>
      <?php foreach($groups as $g): if((int)($g['product_count'] ?? 0) <= 0) continue; ?>
        <a href="<?= url('urun-grubu/'.$g['slug']) ?>" class="nt-pill <?= ($selectedGroup && $selectedGroup['slug']===$g['slug']) ? 'active' : '' ?>">
          <?= e($g['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <!-- Products Grid -->
    <?php if(!$products): ?>
      <div class="nt-empty-state">
        <div class="nt-empty-state__icon">📦</div>
        <h3>Henüz yayında ürün yok</h3>
        <p>Admin panelinden aktif ürün eklediğinizde otomatik listelenir.</p>
        <a href="<?= url('client/register') ?>" class="nt-btn nt-btn--primary">Bilgi Al →</a>
      </div>
    <?php else: ?>
      <div class="nt-grid nt-grid--auto">
        <?php foreach($products as $p): 
          $price = ao_v2335_primary_price($p);
          $features = ao_v2339_product_features($p);
        ?>
          <div class="nt-product-card">
            <span class="nt-product-card__badge"><?= e($p['group_name'] ?? 'Ürün') ?></span>
            <div class="nt-product-card__icon"><?= e(ao_v2339_product_icon($p['type'] ?? $p['group_name'] ?? '')) ?></div>
            <span class="nt-product-card__category"><?= e($p['group_name'] ?? 'Ürün') ?></span>
            <h3 class="nt-product-card__title"><?= e($p['name']) ?></h3>
            <p class="nt-product-card__description"><?= e(mb_substr(strip_tags((string)($p['short_description'] ?? $p['description'] ?? '')),0,130)) ?></p>
            <ul class="nt-product-card__features">
              <?php foreach($features as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
            </ul>
            <div class="nt-product-card__price">
              <?php if(($price['amount'] ?? 0) > 0): ?>
                <strong class="ao-price" data-price-base="<?= e(number_format((float)$price['amount'],2,'.','')) ?>">₺<?= number_format((float)$price['amount'],2,',','.') ?></strong>
                <span>/ <?= e(ao_v2335_cycle_label($price['cycle'] ?? 'monthly')) ?></span>
              <?php else: ?><strong>Teklif Al</strong><?php endif; ?>
            </div>
            <div class="nt-product-card__actions">
              <a href="<?= url('urun/'.$p['slug']) ?>" class="nt-btn nt-btn--secondary nt-btn--sm">İncele</a>
              <a href="<?= url('cart/add?product='.rawurlencode($p['slug'])) ?>" class="nt-btn nt-btn--primary nt-btn--sm">Satın Al</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    
  </div>
</section>

<style>
.nt-hero--compact { padding:3rem 0; }
.nt-empty-state { text-align:center; padding:4rem 2rem; background:var(--nt-bg-surface); border:1px solid var(--nt-border); border-radius:var(--nt-radius-xl); }
.nt-empty-state__icon { font-size:4rem; margin-bottom:1.5rem; }
.nt-empty-state h3 { margin-bottom:0.75rem; }
.nt-empty-state p { max-width:400px; margin:0 auto 1.5rem; }
@media(max-width:768px){ .nt-hero--compact .nt-hero__inner{grid-template-columns:1fr!important;text-align:center} .nt-hero--compact .nt-hero__actions{justify-content:center} .nt-hero__visual{display:none} }
</style>
