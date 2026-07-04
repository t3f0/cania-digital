<?php
$page_title = "İletişim";
$page_description = "Gündoğdu Tesisat Doğal Gaz Sistemleri ile iletişime geçin — telefon, WhatsApp ve konum bilgileri.";
$current_page = "iletisim";
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="section-eyebrow">İletişim</span>
    <h1 class="section-title">Hemen Ulaşın</h1>
    <p>Sorularınız ve talepleriniz için telefon, WhatsApp veya harita üzerinden bize ulaşabilirsiniz.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div>
        <div class="contact-card reveal">
          <div class="service-detail-icon"><?php echo icon('phone'); ?></div>
          <div>
            <h3>Telefon</h3>
            <a href="tel:<?php echo $phone_tel; ?>"><?php echo htmlspecialchars($phone_display); ?></a>
          </div>
        </div>
        <div class="contact-card reveal">
          <div class="service-detail-icon"><?php echo whatsapp_icon(); ?></div>
          <div>
            <h3>WhatsApp</h3>
            <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener">WhatsApp'tan Yaz</a>
          </div>
        </div>
        <div class="contact-card reveal">
          <div class="service-detail-icon"><?php echo icon('pin'); ?></div>
          <div>
            <h3>Adres</h3>
            <p><?php echo htmlspecialchars($address); ?></p>
          </div>
        </div>
        <div class="contact-card reveal">
          <div class="service-detail-icon"><?php echo icon('clock'); ?></div>
          <div>
            <h3>Çalışma Saatleri</h3>
            <p><?php echo htmlspecialchars($working_hours_line1); ?><br><?php echo htmlspecialchars($working_hours_line2); ?></p>
          </div>
        </div>
        <div class="cta-actions reveal" style="justify-content:flex-start; margin-top:8px;">
          <a href="tel:<?php echo $phone_tel; ?>" class="btn btn-primary"><?php echo icon('phone'); ?> Hemen Ara</a>
          <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
        </div>
      </div>

      <div class="contact-map reveal">
        <iframe src="<?php echo $maps_embed_src; ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Gündoğdu Tesisat konumu"></iframe>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
