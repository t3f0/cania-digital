<?php
$page_title = "Galeri";
$page_description = "Gündoğdu Tesisat'ın doğalgaz iç tesisat, kombi montajı, dönüşüm ve bakım çalışmalarından örnekler.";
$current_page = "galeri";
require __DIR__ . '/includes/header.php';

$gallery_items = [
    ['category' => 'ic-tesisat', 'label' => 'İç Tesisat', 'caption' => 'Doğalgaz iç tesisat borulama çalışması', 'image' => 'https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'ic-tesisat', 'label' => 'İç Tesisat', 'caption' => 'Kolon hattı boru döşeme çalışması', 'image' => 'https://images.pexels.com/photos/27354191/pexels-photo-27354191/free-photo-of-welder-s-job.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'ic-tesisat', 'label' => 'İç Tesisat', 'caption' => 'İç tesisat bağlantı noktası uygulaması', 'image' => 'https://images.pexels.com/photos/16509869/pexels-photo-16509869/free-photo-of-close-up-of-man-using-a-spanner.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'kombi', 'label' => 'Kombi Montaj', 'caption' => 'Kombi ve radyatör bağlantı montajı', 'image' => 'https://images.pexels.com/photos/29226620/pexels-photo-29226620/free-photo-of-professional-plumber-installing-a-radiator-pipe.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'kombi', 'label' => 'Kombi Montaj', 'caption' => 'Isıtma sistemi bakım çalışması', 'image' => 'https://images.pexels.com/photos/34938442/pexels-photo-34938442/free-photo-of-technician-maintaining-heating-system-in-workshop.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'kombi', 'label' => 'Kombi Montaj', 'caption' => 'Isıtma sistemi onarım çalışması', 'image' => 'https://images.pexels.com/photos/34938439/pexels-photo-34938439/free-photo-of-technician-repairing-heating-system-in-workshop.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'donusum', 'label' => 'Dönüşüm', 'caption' => 'Doğalgaz sayaç uygulaması', 'image' => 'https://images.pexels.com/photos/16832204/pexels-photo-16832204/free-photo-of-gas-meters-on-the-building-facade.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'donusum', 'label' => 'Dönüşüm', 'caption' => 'Sayaç kutusu montajı', 'image' => 'https://images.pexels.com/photos/26777168/pexels-photo-26777168/free-photo-of-meter-box-in-wall-niche.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'donusum', 'label' => 'Dönüşüm', 'caption' => 'Bina cephesi gaz hattı uygulaması', 'image' => 'https://images.pexels.com/photos/16039791/pexels-photo-16039791/free-photo-of-pipes-and-gas-meter-painted-in-the-color-of-the-house.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'bakim', 'label' => 'Bakım', 'caption' => 'Periyodik bakım ve anahtar kontrolü', 'image' => 'https://images.pexels.com/photos/32588548/pexels-photo-32588548/free-photo-of-plumber-repairing-pipe-with-wrench-indoors.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'bakim', 'label' => 'Bakım', 'caption' => 'Kaynak ve boru birleşim kontrolü', 'image' => 'https://images.pexels.com/photos/27354192/pexels-photo-27354192/free-photo-of-welder-s-job.jpeg?auto=compress&cs=tinysrgb&w=900'],
    ['category' => 'bakim', 'label' => 'Bakım', 'caption' => 'Tesisat güvenlik kontrolü', 'image' => 'https://images.pexels.com/photos/16442684/pexels-photo-16442684/free-photo-of-water-protection-pros-poland-coat-aquaproof-vision-fabric-lightweight-waterproof-and-flexible-fitted-with-reflective-tapes-to-increase-worker-visibility-knee-length-visibility-class-3.jpeg?auto=compress&cs=tinysrgb&w=900'],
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
        <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['caption']); ?>">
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
