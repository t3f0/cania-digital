<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

$nav_links = [
    'index' => ['label' => 'Anasayfa', 'href' => 'index.php'],
    'hizmetler' => ['label' => 'Hizmetlerimiz', 'href' => 'hizmetler.php'],
    'bakim-bilgileri' => ['label' => 'Bakım Bilgileri', 'href' => 'bakim-bilgileri.php'],
    'galeri' => ['label' => 'Galeri', 'href' => 'galeri.php'],
    'hakkimizda' => ['label' => 'Hakkımızda', 'href' => 'hakkimizda.php'],
    'iletisim' => ['label' => 'İletişim', 'href' => 'iletisim.php'],
];

$canonical_url = $site_url . '/' . $nav_links[$current_page]['href'];
$og_image = $site_url . '/assets/images/photos/hero-bg.webp';

$local_business_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Plumber',
    'name' => $site_name,
    'image' => $og_image,
    'telephone' => $phone_tel,
    'url' => $site_url,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Mehmet Akif Mahallesi',
        'addressLocality' => 'Çekmeköy',
        'addressRegion' => 'İstanbul',
        'postalCode' => '34757',
        'addressCountry' => 'TR',
    ],
    'areaServed' => 'İstanbul Anadolu Yakası',
    'openingHours' => 'Mo-Sa 08:00-19:00',
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="tr_TR">
<meta property="og:site_name" content="<?php echo htmlspecialchars($site_name); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($canonical_url); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($og_image); ?>">
<link rel="icon" href="assets/images/favicon.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script type="application/ld+json"><?php echo json_encode($local_business_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
</head>
<body>
<header class="site-header">
  <div class="container site-header-inner">
    <a href="index.php" class="logo">
      <img src="assets/images/logo1.png" alt="Gündoğdu Doğalgaz Sistemleri" class="logo-img">
    </a>

    <nav class="main-nav" id="main-nav">
      <ul class="nav-list">
        <?php foreach ($nav_links as $key => $link): ?>
        <li>
          <a href="<?php echo $link['href']; ?>" class="nav-link<?php echo $current_page === $key ? ' active' : ''; ?>">
            <?php echo $link['label']; ?>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="nav-actions">
      <a href="tel:<?php echo $phone_tel; ?>" class="icon-btn" aria-label="Telefon ile ara"><?php echo icon('phone'); ?></a>
      <a href="<?php echo $whatsapp_link; ?>" target="_blank" rel="noopener" class="icon-btn whatsapp" aria-label="WhatsApp'tan yaz"><?php echo whatsapp_icon(); ?></a>
      <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Menüyü aç/kapat" aria-expanded="false" aria-controls="main-nav">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
<main>
