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
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
<link rel="icon" href="assets/images/favicon.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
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
