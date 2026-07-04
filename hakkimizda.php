<?php
$page_title = "Hakkımızda";
$page_description = "Gündoğdu Tesisat Doğal Gaz Sistemleri — Çekmeköy merkezli doğalgaz iç tesisat, kombi montajı, bakım ve dönüşüm hizmetleri.";
$current_page = "hakkimizda";
require __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <span class="section-eyebrow">Hakkımızda</span>
    <h1 class="section-title">Gündoğdu Tesisat Doğal Gaz Sistemleri</h1>
    <p>Çekmeköy merkezli, doğalgaz sistemlerinde uzmanlaşmış bir tesisat ekibi.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="about-intro">
      <div class="reveal">
        <p>Gündoğdu Tesisat Doğal Gaz Sistemleri, Çekmeköy merkezli olarak doğalgaz iç tesisat, kombi montajı, periyodik bakım ve doğalgaza dönüşüm alanlarında hizmet veren bir tesisat ekibidir. Amacımız, evinizde ve işyerinizde doğalgaz sisteminizin güvenli, verimli ve sorunsuz çalışmasını sağlamaktır.</p>
        <p>İstanbul Anadolu Yakası genelinde konut ve işyerlerine hizmet veriyor; iç tesisat projelendirmeden dönüşüm işlemlerine, periyodik bakımdan acil servise kadar sürecin her aşamasında yanınızda oluyoruz.</p>
        <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
      </div>
      <div class="about-intro-image reveal">
        <img src="https://images.pexels.com/photos/34938442/pexels-photo-34938442/free-photo-of-technician-maintaining-heating-system-in-workshop.jpeg?auto=compress&cs=tinysrgb&w=1200" alt="Doğalgaz sistemi bakım çalışması">
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="section-eyebrow">Değerlerimiz</span>
      <h2 class="section-title">Nasıl Çalışıyoruz</h2>
    </div>
    <div class="value-grid">
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('check'); ?></div>
        <h3>Güvenilirlik</h3>
        <p>İşimizi zamanında ve söz verdiğimiz şekilde tamamlamaya özen gösteriyoruz.</p>
      </div>
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('shield'); ?></div>
        <h3>Güvenli Uygulama</h3>
        <p>Doğalgaz sistemlerinde güvenlik standartlarına tam uyum ile çalışıyoruz.</p>
      </div>
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('clock'); ?></div>
        <h3>Hızlı Çözüm</h3>
        <p>Arıza ve acil taleplerde mümkün olan en kısa sürede yanınızda oluyoruz.</p>
      </div>
      <div class="value-card reveal">
        <div class="value-card-icon"><?php echo icon('gauge'); ?></div>
        <h3>Şeffaf Fiyatlandırma</h3>
        <p>İşe başlamadan önce net ve anlaşılır fiyatlandırma sunuyoruz.</p>
      </div>
    </div>
  </div>
</section>

<section class="cta-banner">
  <div class="container">
    <h2 class="section-title reveal">Bizimle Çalışmak İster misiniz?</h2>
    <p class="section-lede reveal">Doğalgaz sisteminizle ilgili her türlü soru için buradayız.</p>
    <div class="cta-actions reveal">
      <a href="tel:<?php echo $phone_tel; ?>" class="btn btn-primary"><?php echo icon('phone'); ?> <?php echo htmlspecialchars($phone_display); ?></a>
      <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
