</main>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-about">
      <div class="logo">
        <span class="logo-mark"><?php echo icon('logo'); ?></span>
        <span class="logo-text">Gündoğdu <strong>Tesisat</strong></span>
      </div>
      <p>Çekmeköy merkezli doğalgaz iç tesisat, kombi montajı, bakım ve dönüşüm hizmetleri.</p>
    </div>

    <div class="footer-links">
      <h4>Sayfalar</h4>
      <ul>
        <li><a href="/index.php">Anasayfa</a></li>
        <li><a href="/hizmetler.php">Hizmetlerimiz</a></li>
        <li><a href="/bakim-bilgileri.php">Bakım Bilgileri</a></li>
        <li><a href="/galeri.php">Galeri</a></li>
        <li><a href="/hakkimizda.php">Hakkımızda</a></li>
        <li><a href="/iletisim.php">İletişim</a></li>
      </ul>
    </div>

    <div class="footer-contact">
      <h4>İletişim</h4>
      <p><?php echo icon('pin', 'icon-sm'); ?> <?php echo htmlspecialchars($address); ?></p>
      <p><?php echo icon('phone', 'icon-sm'); ?> <a href="tel:<?php echo $phone_tel; ?>"><?php echo htmlspecialchars($phone_display); ?></a></p>
      <p><?php echo whatsapp_icon('icon-sm'); ?> <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener">WhatsApp'tan Yaz</a></p>
      <div class="footer-map">
        <iframe src="<?php echo $maps_embed_src; ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Gündoğdu Tesisat konumu"></iframe>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($site_name); ?>. Tüm hakları saklıdır.</p>
    </div>
  </div>
</footer>

<a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="whatsapp-float" aria-label="WhatsApp'tan yazın">
  <?php echo whatsapp_icon(); ?>
</a>

<div class="mobile-contact-bar">
  <a href="tel:<?php echo $phone_tel; ?>" class="mobile-bar-item">
    <?php echo icon('phone'); ?>
    <span>Ara</span>
  </a>
  <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="mobile-bar-item whatsapp">
    <?php echo whatsapp_icon(); ?>
    <span>WhatsApp</span>
  </a>
  <a href="<?php echo $maps_directions_link; ?>" target="_blank" rel="noopener" class="mobile-bar-item">
    <?php echo icon('pin'); ?>
    <span>Yol Tarifi</span>
  </a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>
