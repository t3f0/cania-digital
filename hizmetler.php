<?php
$page_title = "Hizmetlerimiz";
$page_description = "Doğalgaz iç tesisat, kombi montajı, bakım ve acil servis, doğalgaza dönüşüm — Gündoğdu Tesisat'ın tüm hizmetleri.";
$current_page = "hizmetler";
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/data.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="section-eyebrow">Hizmetlerimiz</span>
    <h1 class="section-title">Doğalgaz Sisteminizin Her Aşamasında Yanınızdayız</h1>
    <p>İç tesisattan dönüşüm işlemlerine, periyodik bakımdan acil servise kadar tüm doğalgaz ihtiyaçlarınız için tek adres.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php foreach ($services as $i => $service): ?>
    <div class="service-detail<?php echo $i % 2 === 1 ? ' reverse' : ''; ?>" id="<?php echo $service['slug']; ?>">
      <div class="reveal">
        <div class="service-detail-icon"><?php echo icon($service['icon']); ?></div>
        <h2><?php echo htmlspecialchars($service['title']); ?></h2>
        <p><?php echo htmlspecialchars($service['short']); ?></p>
        <ul>
          <?php foreach ($service['items'] as $item): ?>
          <li><?php echo icon('check'); ?> <?php echo htmlspecialchars($item); ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Sorun</a>
      </div>
      <div class="service-detail-image reveal">
        <img src="<?php echo $service['image']; ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" width="800" height="600" loading="lazy">
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="cta-banner">
  <div class="container">
    <h2 class="section-title reveal">Aklınıza Takılan Bir Şey mi Var?</h2>
    <p class="section-lede reveal">Hangi hizmete ihtiyacınız olduğundan emin değilseniz, bize ulaşın — birlikte netleştirelim.</p>
    <div class="cta-actions reveal">
      <a href="tel:<?php echo $phone_tel; ?>" class="btn btn-primary"><?php echo icon('phone'); ?> <?php echo htmlspecialchars($phone_display); ?></a>
      <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
