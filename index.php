<?php
$page_title = "Anasayfa";
$page_description = "Gündoğdu Tesisat Doğal Gaz Sistemleri — Çekmeköy merkezli doğalgaz iç tesisat, kombi montajı, bakım ve dönüşüm hizmetleri. Hemen WhatsApp'tan yazın.";
$current_page = "index";
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/data.php';

$hero_words = ["Doğal", "Gazda", "Güvenilir", "Çözüm", "Ortağınız"];
?>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-image">
    <img src="https://images.pexels.com/photos/1029635/pexels-photo-1029635.jpeg?auto=compress&cs=tinysrgb&w=1920" alt="">
  </div>
  <div class="hero-content">
    <div class="hero-badge"><span class="dot"></span> Çekmeköy &amp; Çevresi | Doğalgaz Sistemleri</div>
    <h1 class="hero-title">
      <?php foreach ($hero_words as $word): ?>
        <span class="word"><?php echo $word; ?></span>
      <?php endforeach; ?>
    </h1>
    <p class="hero-subtitle">İç tesisat, kombi montajı, periyodik bakım ve doğalgaza dönüşüm hizmetlerinde uzman ekip. Çekmeköy ve çevresinde hızlı ve güvenli hizmet.</p>
    <div class="hero-actions">
      <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
      <a href="/hizmetler.php" class="btn btn-outline">Hizmetlerimizi İncele</a>
    </div>
    <ul class="hero-trust">
      <li><?php echo icon('shield'); ?> Güvenli Uygulama</li>
      <li><?php echo icon('clock'); ?> Hızlı Randevu</li>
      <li><?php echo icon('phone'); ?> 7/24 Acil Hat</li>
      <li><?php echo icon('pin'); ?> Çekmeköy Merkezli</li>
    </ul>
  </div>
</section>

<section class="section" id="hizmetler">
  <div class="container">
    <div class="section-head reveal">
      <span class="section-eyebrow">Hizmetlerimiz</span>
      <h2 class="section-title">Doğalgaz Sisteminiz İçin İhtiyacınız Olan Her Şey</h2>
    </div>
    <div class="service-grid">
      <?php foreach ($services as $service): ?>
      <div class="service-card reveal">
        <div class="service-card-image">
          <img src="<?php echo $service['image']; ?>" alt="<?php echo htmlspecialchars($service['title']); ?>">
        </div>
        <div class="service-card-body">
          <div class="service-card-icon"><?php echo icon($service['icon']); ?></div>
          <h3><?php echo htmlspecialchars($service['title']); ?></h3>
          <p><?php echo htmlspecialchars($service['short']); ?></p>
          <a href="/hizmetler.php#<?php echo $service['slug']; ?>" class="service-link">İncele →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="section-eyebrow">Neden Gündoğdu Tesisat</span>
      <h2 class="section-title">Güvenilir ve Hızlı Hizmet Anlayışı</h2>
    </div>
    <div class="value-grid">
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('shield'); ?></div>
        <h3>Deneyimli Ekip</h3>
        <p>Doğalgaz sistemleri konusunda uzmanlaşmış bir ekiple çalışıyoruz.</p>
      </div>
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('clock'); ?></div>
        <h3>Hızlı Randevu</h3>
        <p>Talebinizi ilettikten kısa süre sonra yerinde inceleme yapıyoruz.</p>
      </div>
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('phone'); ?></div>
        <h3>7/24 Acil Servis Hattı</h3>
        <p>Gaz kaçağı ve arıza gibi acil durumlarda anında ulaşabilirsiniz.</p>
      </div>
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('pin'); ?></div>
        <h3>Çekmeköy Merkezli Hizmet</h3>
        <p>Bölgeyi ve ihtiyaçlarını yakından bilen yerel bir ekip olarak hizmet veriyoruz.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="service-detail" style="border-bottom:none; padding-bottom:0;">
      <div class="reveal">
        <span class="section-eyebrow">Bakım Bilgileri</span>
        <h2 style="font-size:32px; font-weight:800; margin:14px 0 16px; letter-spacing:-0.01em;">Doğalgaz Sisteminizin Bakımını İhmal Etmeyin</h2>
        <p>Düzenli bakım hem güvenliğiniz hem de sisteminizin verimli çalışması için önemlidir. İşte birkaç hızlı ipucu:</p>
        <ul>
          <li><?php echo icon('check'); ?> Kombi bakımını yılda bir kez, tercihen kış öncesi yaptırın</li>
          <li><?php echo icon('check'); ?> Kış öncesi tesisatınızı kontrol ettirin</li>
          <li><?php echo icon('check'); ?> Gaz kokusu fark ederseniz hemen havalandırın ve bizi arayın</li>
        </ul>
        <a href="/bakim-bilgileri.php" class="btn btn-outline-dark">Bakım Bilgilerini İncele</a>
      </div>
      <div class="service-detail-image reveal">
        <img src="https://images.pexels.com/photos/34938442/pexels-photo-34938442/free-photo-of-technician-maintaining-heating-system-in-workshop.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Doğalgaz sistemi bakım çalışması">
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="section-eyebrow">Galeri</span>
      <h2 class="section-title">Yaptığımız İşlerden Örnekler</h2>
    </div>
    <div class="gallery-grid" style="grid-template-columns: repeat(4, 1fr);">
      <div class="gallery-item reveal">
        <img src="https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Doğalgaz iç tesisat çalışması">
      </div>
      <div class="gallery-item reveal">
        <img src="https://images.pexels.com/photos/29226620/pexels-photo-29226620/free-photo-of-professional-plumber-installing-a-radiator-pipe.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Kombi ve radyatör montajı">
      </div>
      <div class="gallery-item reveal">
        <img src="https://images.pexels.com/photos/16832204/pexels-photo-16832204/free-photo-of-gas-meters-on-the-building-facade.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Doğalgaz sayaç uygulaması">
      </div>
      <div class="gallery-item reveal">
        <img src="https://images.pexels.com/photos/32588548/pexels-photo-32588548/free-photo-of-plumber-repairing-pipe-with-wrench-indoors.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Periyodik bakım çalışması">
      </div>
    </div>
    <div style="text-align:center; margin-top:40px;">
      <a href="/galeri.php" class="btn btn-outline-dark">Tüm Galeriyi Gör</a>
    </div>
  </div>
</section>

<section class="cta-banner">
  <div class="container">
    <h2 class="section-title reveal">Doğalgaz Tesisatınız İçin Hemen Teklif Alın</h2>
    <p class="section-lede reveal">Sorularınız için WhatsApp'tan yazın veya doğrudan arayın.</p>
    <div class="cta-actions reveal">
      <a href="tel:<?php echo $phone_tel; ?>" class="btn btn-primary"><?php echo icon('phone'); ?> <?php echo htmlspecialchars($phone_display); ?></a>
      <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
