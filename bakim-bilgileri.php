<?php
$page_title = "Bakım Bilgileri";
$page_description = "Doğalgaz sistemi bakımı neden önemli, kombi bakımı ne sıklıkla yapılmalı, gaz kaçağında ne yapılmalı — merak edilenler.";
$current_page = "bakim-bilgileri";
require __DIR__ . '/includes/header.php';

$winter_checklist = [
    'Kombi bakımını kış öncesinde yaptırın',
    'Radyatör vanalarını kontrol edin ve gerekiyorsa hava alın',
    'Baca ve menfezlerin tıkalı olmadığından emin olun',
    'Görünür gaz hattı ve bağlantı noktalarını gözle kontrol edin',
    'Karbonmonoksit dedektörünüzü test edin',
    'Tesisat basınç ve sızdırmazlık kontrolü yaptırın',
];

$faq_items = [
    [
        'q' => 'Kombi bakımını kendim yapabilir miyim?',
        'a' => 'Hayır. Doğalgaz ve basınçlı sistemler ciddi güvenlik riski taşır, bakım ve onarım mutlaka yetkili/uzman bir ekip tarafından yapılmalıdır.',
    ],
    [
        'q' => 'Doğalgaza dönüşüm süreci ne kadar sürer?',
        'a' => 'Süre bina durumuna ve dağıtım şirketinin onay sürecine göre değişir. Proje çiziminden tesisatın devreye alınmasına kadar sürecin tamamında yanınızdayız.',
    ],
    [
        'q' => 'Acil durumda ne kadar sürede gelirsiniz?',
        'a' => 'Çekmeköy ve çevresinde mümkün olan en kısa sürede müdahale etmeye çalışıyoruz. Acil durumlarda hemen WhatsApp veya telefon ile ulaşabilirsiniz.',
    ],
    [
        'q' => 'Düzenli bakım anlaşması yapıyor musunuz?',
        'a' => 'Evet. Doğalgaz sisteminizin yıllık periyodik bakımı için bizimle iletişime geçerek uygun bir plan oluşturabiliriz.',
    ],
    [
        'q' => 'Hangi bölgelere hizmet veriyorsunuz?',
        'a' => 'Çekmeköy merkezli olarak İstanbul Anadolu Yakası genelinde hizmet veriyoruz. Bölgeniz için bize WhatsApp veya telefon üzerinden ulaşabilirsiniz.',
    ],
];
?>

<section class="page-banner">
  <div class="container">
    <span class="section-eyebrow">Bakım Bilgileri</span>
    <h1 class="section-title">Doğalgaz Sisteminiz Hakkında Bilmeniz Gerekenler</h1>
    <p>Güvenli ve verimli bir doğalgaz sistemi için düzenli bakım şart. İşte en sık merak edilenler.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:820px;">
    <div class="reveal" style="margin-bottom:48px;">
      <h2 style="font-size:26px; font-weight:800; margin-bottom:14px;">Doğalgaz Sistemi Bakımı Neden Önemli?</h2>
      <p style="color:var(--color-gray-500); line-height:1.75; font-size:16px;">Doğalgaz sistemleri; boru hattı, sayaç, kombi ve ısıtma ekipmanlarından oluşan bütünleşik bir yapıdır. Düzenli bakım yapılmadığında hem güvenlik riski oluşur hem de sistem verimsiz çalışarak daha fazla yakıt tüketir. Periyodik bakım; olası arızaları erken tespit etmenizi, cihazlarınızın ömrünü uzatmanızı ve enerji faturalarınızı kontrol altında tutmanızı sağlar.</p>
    </div>

    <div class="reveal" style="margin-bottom:48px;">
      <h2 style="font-size:26px; font-weight:800; margin-bottom:14px;">Kombi Bakımı Ne Sıklıkla Yapılmalı?</h2>
      <p style="color:var(--color-gray-500); line-height:1.75; font-size:16px;">Genel kural olarak kombi bakımının yılda bir kez, tercihen ısıtma sezonu başlamadan önce (sonbahar aylarında) yaptırılması önerilir. Yoğun kullanılan sistemlerde veya arıza belirtisi (garip ses, alev renginde değişim, verim düşüklüğü) fark ettiğinizde beklemeden bakım/kontrol talep etmelisiniz.</p>
    </div>

    <div class="reveal" style="margin-bottom:56px;">
      <h2 style="font-size:26px; font-weight:800; margin-bottom:20px;">Kış Öncesi Kontrol Listesi</h2>
      <div class="checklist">
        <?php foreach ($winter_checklist as $item): ?>
        <div class="checklist-item"><?php echo icon('check'); ?> <span><?php echo htmlspecialchars($item); ?></span></div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="reveal safety-box" style="margin-bottom:56px;">
      <div class="icon-wrap"><?php echo icon('alert'); ?></div>
      <div>
        <h3>Gaz Kokusu Fark Ederseniz</h3>
        <ol>
          <li>Elektrikli anahtar/cihaz kullanmayın, kıvılcım oluşturmayın.</li>
          <li>Pencere ve kapıları açarak ortamı havalandırın.</li>
          <li>Binayı derhal terk edin.</li>
          <li>Bölgenizin doğalgaz dağıtım şirketinin acil hattını arayın (İstanbul için İGDAŞ Alo Gaz: 187).</li>
          <li>Ardından bizi arayarak tesisatınızı kontrol ettirin: <a href="tel:<?php echo $phone_tel; ?>" style="color:var(--color-navy-950); font-weight:700; text-decoration:underline;"><?php echo htmlspecialchars($phone_display); ?></a></li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="section-eyebrow">Sıkça Sorulan Sorular</span>
      <h2 class="section-title">Merak Edilenler</h2>
    </div>
    <div class="faq-list">
      <?php foreach ($faq_items as $faq): ?>
      <details class="faq-item reveal">
        <summary><?php echo htmlspecialchars($faq['q']); ?> <span class="faq-plus"></span></summary>
        <p><?php echo htmlspecialchars($faq['a']); ?></p>
      </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-banner">
  <div class="container">
    <h2 class="section-title reveal">Bakım Zamanı Geldi mi?</h2>
    <p class="section-lede reveal">Periyodik bakım veya acil servis için hemen ulaşın.</p>
    <div class="cta-actions reveal">
      <a href="tel:<?php echo $phone_tel; ?>" class="btn btn-primary"><?php echo icon('phone'); ?> <?php echo htmlspecialchars($phone_display); ?></a>
      <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="btn btn-whatsapp"><?php echo whatsapp_icon(); ?> WhatsApp'tan Yaz</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
