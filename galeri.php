<?php
$page_title = "Galeri";
$page_description = "Gündoğdu Tesisat'ın doğalgaz iç tesisat, kombi montajı, dönüşüm ve bakım çalışmalarından örnekler.";
$current_page = "galeri";
require __DIR__ . '/includes/header.php';

$gallery_items = [
    ['category' => 'ic-tesisat', 'label' => 'İç Tesisat', 'caption' => 'Doğalgaz iç tesisat borulama çalışması', 'image' => 'assets/images/photos/ic-tesisat.webp'],
    ['category' => 'ic-tesisat', 'label' => 'İç Tesisat', 'caption' => 'Kolon hattı boru döşeme çalışması', 'image' => 'assets/images/photos/ic-tesisat-2.webp'],
    ['category' => 'ic-tesisat', 'label' => 'İç Tesisat', 'caption' => 'İç tesisat bağlantı noktası uygulaması', 'image' => 'assets/images/photos/ic-tesisat-3.webp'],
    ['category' => 'kombi', 'label' => 'Kombi Montaj', 'caption' => 'Kombi ve radyatör bağlantı montajı', 'image' => 'assets/images/photos/kombi-isitma.webp'],
    ['category' => 'kombi', 'label' => 'Kombi Montaj', 'caption' => 'Isıtma sistemi bakım çalışması', 'image' => 'assets/images/photos/teknisyen-bakim.webp'],
    ['category' => 'kombi', 'label' => 'Kombi Montaj', 'caption' => 'Isıtma sistemi onarım çalışması', 'image' => 'assets/images/photos/kombi-3.webp'],
    ['category' => 'donusum', 'label' => 'Dönüşüm', 'caption' => 'Doğalgaz sayaç uygulaması', 'image' => 'assets/images/photos/donusum.webp'],
    ['category' => 'donusum', 'label' => 'Dönüşüm', 'caption' => 'Sayaç kutusu montajı', 'image' => 'assets/images/photos/donusum-2.webp'],
    ['category' => 'donusum', 'label' => 'Dönüşüm', 'caption' => 'Bina cephesi gaz hattı uygulaması', 'image' => 'assets/images/photos/donusum-3.webp'],
    ['category' => 'bakim', 'label' => 'Bakım', 'caption' => 'Periyodik bakım ve anahtar kontrolü', 'image' => 'assets/images/photos/bakim-servis.webp'],
    ['category' => 'bakim', 'label' => 'Bakım', 'caption' => 'Kaynak ve boru birleşim kontrolü', 'image' => 'assets/images/photos/bakim-2.webp'],
    ['category' => 'bakim', 'label' => 'Bakım', 'caption' => 'Tesisat güvenlik kontrolü', 'image' => 'assets/images/photos/bakim-3.webp'],
];

$filters = [
    'all' => 'Tümü',
    'ic-tesisat' => 'İç Tesisat',
    'kombi' => 'Kombi Montaj',
    'donusum' => 'Dönüşüm',
    'bakim' => 'Bakım',
];
?>

<section class="page-banner">
  <div class="container">
    <span class="section-eyebrow">Galeri</span>
    <h1 class="section-title">Yaptığımız İşlerden Örnekler</h1>
    <p>Doğalgaz iç tesisat, kombi montajı, dönüşüm ve bakım çalışmalarımızdan görseller.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="gallery-filters reveal">
      <?php foreach ($filters as $key => $label): ?>
      <button type="button" class="filter-btn<?php echo $key === 'all' ? ' active' : ''; ?>" data-filter="<?php echo $key; ?>"><?php echo $label; ?></button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-grid">
      <?php foreach ($gallery_items as $item): ?>
      <div class="gallery-item reveal" data-category="<?php echo $item['category']; ?>">
        <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['caption']); ?>" width="800" height="600" loading="lazy">
        <div class="gallery-item-caption"><?php echo htmlspecialchars($item['caption']); ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<div class="lightbox" id="lightbox">
  <div class="lightbox-content">
    <button type="button" class="lightbox-close" id="lightbox-close" aria-label="Kapat">&times;</button>
    <img src="" alt="" id="lightbox-img">
    <p class="lightbox-caption" id="lightbox-caption"></p>
  </div>
</div>

<section class="cta-banner">
  <div class="container">
    <h2 class="section-title reveal">Benzer Bir İş İçin Teklif Alın</h2>
    <p class="section-lede reveal">Projenizi anlatın, size en uygun çözümü sunalım.</p>
    <div class="cta-actions reveal">
      <a href="tel:<?php echo $phone_tel; ?>" class="btn btn-primary"><?php echo icon('phone'); ?> <?php echo htmlspecialchars($phone_display); ?></a>
      <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
