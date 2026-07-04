# Gündoğdu Tesisat Website Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the existing Next.js/React "Cania Digital" template in this repo with a plain PHP + HTML + CSS + JS, multi-page marketing website for Gündoğdu Tesisat Doğal Gaz Sistemleri, deployable to any classic Apache/PHP host with zero build step.

**Architecture:** Six top-level `.php` pages share two includes (`includes/header.php`, `includes/footer.php`) plus a contact-data include (`includes/config.php`) and an icon-helper include (`includes/icons.php`). One hand-written stylesheet (`assets/css/style.css`, no build tool) and one vanilla JS file (`assets/js/main.js`) are shared across all pages. Animation uses GSAP + ScrollTrigger loaded from a CDN. Images are real, license-verified Pexels photo URLs (hotlinked, per user's explicit request to source photos from the internet).

**Tech Stack:** PHP 8 (includes only, no framework, no database), HTML5, hand-written CSS (CSS custom properties, no preprocessor), vanilla JavaScript (no bundler), GSAP 3.12.5 + ScrollTrigger via cdnjs, Inter font via Google Fonts CDN.

## Global Constraints

- Zero build step: everything the host needs to run is a plain file — no `npm install`, no compiler, no Node process at runtime.
- All internal links and asset references use root-relative paths (e.g. `/assets/css/style.css`, `/index.php`) — the site is assumed to be deployed at the domain root.
- Route filenames stay ASCII: `index.php`, `hizmetler.php`, `bakim-bilgileri.php`, `galeri.php`, `hakkimizda.php`, `iletisim.php`.
- GSAP entrance animations must use `gsap.from()` (never CSS `opacity: 0` as the base/default state) — this keeps content visible if JavaScript or the CDN fails to load, matching the convention already established in this repo's prior Hero component.
- Contact data (phone, WhatsApp, address, maps links, working hours) lives only in `includes/config.php` — never hardcode a phone number or address string anywhere else.
- No fabricated content: no customer testimonials, no named staff members or staff photos, no invented certification claims, no invented "years of experience" number, no invented list of serviced districts beyond "Çekmeköy merkezli, İstanbul Anadolu Yakası" (general, already agreed with user).
- No contact form / no PHP mail-sending backend (user explicitly chose WhatsApp + phone + map only).
- All external photo URLs must be exactly the verified Pexels URLs listed in the Image Manifest below — do not substitute, regenerate, or invent other image URLs.
- Turkish content throughout, `<html lang="tr">`.
- Real business data to use everywhere:
  - Site/company name: `Gündoğdu Tesisat Doğal Gaz Sistemleri`
  - Phone display: `0530 603 49 91` — `tel:` link: `+905306034991`
  - WhatsApp number: `905306034991` — link: `https://wa.me/905306034991?text=...`
  - Address: `Mehmet Akif Mahallesi, Çekmeköy/İstanbul 34757`

## Image Manifest (verified working Pexels URLs — reference only, exact URLs are repeated inline in the tasks that use them)

| Usage | Pexels photo ID | URL (base, append `?auto=compress&cs=tinysrgb&w=<size>`) |
|---|---|---|
| Hero background | 1029635 | `https://images.pexels.com/photos/1029635/pexels-photo-1029635.jpeg` |
| İç Tesisat card/gallery | 6419128 | `https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg` |
| İç Tesisat gallery #2 | 27354191 | `https://images.pexels.com/photos/27354191/pexels-photo-27354191/free-photo-of-welder-s-job.jpeg` |
| İç Tesisat gallery #3 | 16509869 | `https://images.pexels.com/photos/16509869/pexels-photo-16509869/free-photo-of-close-up-of-man-using-a-spanner.jpeg` |
| Kombi & Isıtma card/gallery | 29226620 | `https://images.pexels.com/photos/29226620/pexels-photo-29226620/free-photo-of-professional-plumber-installing-a-radiator-pipe.jpeg` |
| Kombi gallery #2 / Hakkımızda | 34938442 | `https://images.pexels.com/photos/34938442/pexels-photo-34938442/free-photo-of-technician-maintaining-heating-system-in-workshop.jpeg` |
| Kombi gallery #3 | 34938439 | `https://images.pexels.com/photos/34938439/pexels-photo-34938439/free-photo-of-technician-repairing-heating-system-in-workshop.jpeg` |
| Bakım & Servis card/gallery | 32588548 | `https://images.pexels.com/photos/32588548/pexels-photo-32588548/free-photo-of-plumber-repairing-pipe-with-wrench-indoors.jpeg` |
| Bakım gallery #2 | 27354192 | `https://images.pexels.com/photos/27354192/pexels-photo-27354192/free-photo-of-welder-s-job.jpeg` |
| Bakım gallery #3 | 16442684 | `https://images.pexels.com/photos/16442684/pexels-photo-16442684/free-photo-of-water-protection-pros-poland-coat-aquaproof-vision-fabric-lightweight-waterproof-and-flexible-fitted-with-reflective-tapes-to-increase-worker-visibility-knee-length-visibility-class-3.jpeg` |
| Dönüşüm card/gallery | 16832204 | `https://images.pexels.com/photos/16832204/pexels-photo-16832204/free-photo-of-gas-meters-on-the-building-facade.jpeg` |
| Dönüşüm gallery #2 | 26777168 | `https://images.pexels.com/photos/26777168/pexels-photo-26777168/free-photo-of-meter-box-in-wall-niche.jpeg` |
| Dönüşüm gallery #3 | 16039791 | `https://images.pexels.com/photos/16039791/pexels-photo-16039791/free-photo-of-pipes-and-gas-meter-painted-in-the-color-of-the-house.jpeg` |

All 13 URLs were fetched with `curl -o /dev/null -w "%{http_code}"` during planning and returned `200`.

## Testing Approach (adaptation note)

This is a static content site: there is no business logic to unit test. "Testable deliverable" here means **render-verify**: start PHP's built-in server (`php -S localhost:8000` from the project root), fetch the page (`curl`) to confirm HTTP 200 and expected content, and — for anything visual or interactive (CSS, JS) — use the `browse` skill to load the page, take a snapshot/screenshot, check `console` for JS errors, and use `inspect`/`css` to confirm computed styles. Every task ends with one of these checks instead of a unit test run.

---

### Task 1: Remove Next.js scaffold, create static project skeleton

**Files:**
- Delete: `package.json`, `package-lock.json`, `node_modules/`, `app/`, `components/`, `hooks/`, `lib/`, `tsconfig.json`, `next.config.ts`, `next-env.d.ts` (if present), `eslint.config.mjs`, `postcss.config.mjs`, `vercel.json`, `public/file.svg`, `public/globe.svg`, `public/next.svg`, `public/vercel.svg`, `public/window.svg`, `public/favicon.ico`
- Create: `includes/config.php`
- Create: `includes/icons.php`
- Create: `.gitignore` (replace content)
- Modify: `AGENTS.md`
- Modify: `README.md`

**Interfaces:**
- Produces: `includes/config.php` defines PHP variables `$site_name`, `$phone_display`, `$phone_tel`, `$whatsapp_number`, `$whatsapp_message`, `$whatsapp_link`, `$address`, `$maps_embed_src`, `$maps_directions_link`, `$working_hours_line1`, `$working_hours_line2`. Every later task's `header.php`/`footer.php`/page includes this file and reads those variables.
- Produces: `includes/icons.php` defines functions `icon(string $name, string $extra_class = ''): string` (returns an `<svg>` string for one of: `pipe`, `radiator`, `shield`, `gauge`, `phone`, `pin`, `clock`, `check`, `alert`, `logo`) and `whatsapp_icon(string $extra_class = ''): string`. Later tasks call these to render icons.

- [ ] **Step 1: Delete the Next.js/React scaffold**

```bash
git rm -r package.json package-lock.json app components hooks lib tsconfig.json next.config.ts eslint.config.mjs postcss.config.mjs vercel.json public/file.svg public/globe.svg public/next.svg public/vercel.svg public/window.svg public/favicon.ico
rm -rf node_modules
```

(If `next-env.d.ts` exists, also run `git rm next-env.d.ts`. If `public/` is now empty, leave the empty directory — Task 2 onward doesn't need it, `assets/` replaces it.)

- [ ] **Step 2: Create `includes/config.php`**

```php
<?php
$site_name = "Gündoğdu Tesisat Doğal Gaz Sistemleri";

$phone_display = "0530 603 49 91";
$phone_tel = "+905306034991";

$whatsapp_number = "905306034991";
$whatsapp_message = "Merhaba, doğalgaz tesisatı hakkında bilgi almak istiyorum.";
$whatsapp_link = "https://wa.me/{$whatsapp_number}?text=" . rawurlencode($whatsapp_message);

$address = "Mehmet Akif Mahallesi, Çekmeköy/İstanbul 34757";
$maps_embed_src = "https://www.google.com/maps?q=" . rawurlencode($address) . "&output=embed";
$maps_directions_link = "https://www.google.com/maps/dir/?api=1&destination=" . rawurlencode($address);

$working_hours_line1 = "Pazartesi - Cumartesi: 08:00 - 19:00";
$working_hours_line2 = "Acil Servis: 7/24";
```

- [ ] **Step 3: Create `includes/icons.php`**

```php
<?php
function icon($name, $extra_class = '') {
    $paths = [
        'pipe' => '<path d="M3 6h7a3 3 0 013 3v9"/><path d="M17 21h4v-4"/><circle cx="10" cy="9" r="1.6"/>',
        'radiator' => '<rect x="4" y="5" width="16" height="14" rx="1.5"/><path d="M8 5v14M12 5v14M16 5v14"/>',
        'shield' => '<path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
        'gauge' => '<circle cx="12" cy="13" r="8"/><path d="M12 13l4-4"/><path d="M9 3h6"/>',
        'phone' => '<path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .3 2 .6 2.9a2 2 0 01-.5 2.1L8 9.9a16 16 0 006 6l1.2-1.2a2 2 0 012.1-.5c.9.3 1.9.5 2.9.6a2 2 0 011.8 2.1z"/>',
        'pin' => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1118 0z"/><circle cx="12" cy="10" r="3"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
        'check' => '<path d="M20 6L9 17l-5-5"/>',
        'alert' => '<path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9L2.5 17a2 2 0 001.7 3h15.6a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>',
        'logo' => '<circle cx="12" cy="12" r="10"/><path d="M9 8c0 3-2 3-2 5.5A3.5 3.5 0 0010.5 17c0-1.5-1-2-1-3.5 0 1 1.2 1.2 1.2 2.7A2.3 2.3 0 0013 14c0-2.5-2-3-2-6"/>',
    ];
    $inner = isset($paths[$name]) ? $paths[$name] : '';
    $class = trim('icon ' . $extra_class);
    $strokeWidth = $name === 'check' ? '2.4' : '1.8';
    return '<svg class="' . htmlspecialchars($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="' . $strokeWidth . '" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

function whatsapp_icon($extra_class = '') {
    $class = trim('icon icon-whatsapp ' . $extra_class);
    return '<svg class="' . htmlspecialchars($class) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l5.1-1.3A10 10 0 1012 2zm0 18a8 8 0 01-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1112 20z"/><path d="M16.7 14.1c-.3-.1-1.6-.8-1.8-.9-.2-.1-.4-.1-.6.1-.2.3-.7.9-.8 1-.1.2-.3.2-.6.1-.3-.1-1.2-.4-2.2-1.4-.8-.7-1.4-1.6-1.5-1.9-.2-.3 0-.4.1-.6.1-.1.3-.3.4-.5.1-.1.2-.3.1-.5-.1-.1-.6-1.4-.8-1.9-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3 4.7 4.2.7.3 1.2.5 1.6.6.7.2 1.3.2 1.8.1.5-.1 1.6-.7 1.9-1.3.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.6-.3z"/></svg>';
}
```

- [ ] **Step 4: Replace `.gitignore`**

```
.DS_Store
Thumbs.db
*.log
```

- [ ] **Step 5: Replace `AGENTS.md`**

```markdown
# Gündoğdu Tesisat Doğal Gaz Sistemleri — Website

Plain PHP + HTML + CSS + JS site. No build step, no Node.js, no framework.

- Shared markup lives in `includes/header.php` and `includes/footer.php`.
- Contact data (phone, WhatsApp, address, maps links) lives only in `includes/config.php` — never hardcode it elsewhere.
- Icons are inline SVGs rendered via `includes/icons.php`'s `icon()` and `whatsapp_icon()` helpers.
- Styling is hand-written in `assets/css/style.css` (no preprocessor). JavaScript is hand-written in `assets/js/main.js` (no bundler). GSAP + ScrollTrigger load from cdnjs.
- To run locally: `php -S localhost:8000` from the project root.
```

- [ ] **Step 6: Replace `README.md`**

```markdown
# Gündoğdu Tesisat Doğal Gaz Sistemleri

Kurumsal tanıtım sitesi. Düz PHP + HTML + CSS + JS — build adımı gerektirmez, herhangi bir Apache/PHP hosting'e doğrudan yüklenebilir.

## Yerel geliştirme

```bash
php -S localhost:8000
```

Tarayıcıda `http://localhost:8000` adresini açın.

## Dosya yapısı

- `index.php`, `hizmetler.php`, `bakim-bilgileri.php`, `galeri.php`, `hakkimizda.php`, `iletisim.php` — sayfalar
- `includes/` — ortak header/footer, iletişim bilgileri (`config.php`), ikonlar (`icons.php`)
- `assets/css/style.css` — tüm tasarım
- `assets/js/main.js` — tüm etkileşim/animasyon
```

- [ ] **Step 7: Verify the old scaffold is gone and new files are in place**

Run: `ls` (repo root)
Expected: no `app/`, `components/`, `node_modules/`, `package.json`; `includes/config.php` and `includes/icons.php` exist.

Run: `php -l includes/config.php && php -l includes/icons.php`
Expected: `No syntax errors detected` for both files.

- [ ] **Step 8: Commit**

```bash
git add -A
git commit -m "chore: remove Next.js scaffold, add PHP contact-data and icon includes"
```

---

### Task 2: Shared header, footer, and base JS (unstyled)

**Files:**
- Create: `includes/header.php`
- Create: `includes/footer.php`
- Create: `assets/js/main.js`
- Create: `index.php` (minimal stub — full content comes in Task 4)

**Interfaces:**
- Consumes: `includes/config.php` variables (Task 1), `icon()`/`whatsapp_icon()` from `includes/icons.php` (Task 1).
- Produces: every page sets `$page_title`, `$page_description`, and `$current_page` (one of `index`, `hizmetler`, `bakim-bilgileri`, `galeri`, `hakkimizda`, `iletisim`) **before** `require 'includes/header.php'`, and calls `require 'includes/footer.php'` at the end. `header.php` opens `<main>`; `footer.php` closes it.
- Produces: `assets/js/main.js` wires up `#menu-toggle` / `#main-nav` (mobile menu) and initializes GSAP `ScrollTrigger` reveal on any element with class `.reveal`. Later tasks append additional guarded blocks to this same file (Task 4 hero animation, Task 7 gallery filter/lightbox) — they must not remove this code.

- [ ] **Step 1: Create `includes/header.php`**

```php
<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

$nav_links = [
    'index' => ['label' => 'Anasayfa', 'href' => '/index.php'],
    'hizmetler' => ['label' => 'Hizmetlerimiz', 'href' => '/hizmetler.php'],
    'bakim-bilgileri' => ['label' => 'Bakım Bilgileri', 'href' => '/bakim-bilgileri.php'],
    'galeri' => ['label' => 'Galeri', 'href' => '/galeri.php'],
    'hakkimizda' => ['label' => 'Hakkımızda', 'href' => '/hakkimizda.php'],
    'iletisim' => ['label' => 'İletişim', 'href' => '/iletisim.php'],
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?> | <?php echo htmlspecialchars($site_name); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Ccircle cx='12' cy='12' r='12' fill='%2314609f'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container site-header-inner">
    <a href="/index.php" class="logo">
      <span class="logo-mark"><?php echo icon('logo'); ?></span>
      <span class="logo-text">Gündoğdu <strong>Tesisat</strong></span>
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
```

- [ ] **Step 2: Create `includes/footer.php`**

```php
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
```

- [ ] **Step 3: Create `assets/js/main.js`**

```js
document.addEventListener('DOMContentLoaded', function () {
  var menuToggle = document.getElementById('menu-toggle');
  var mainNav = document.getElementById('main-nav');

  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', function () {
      var isOpen = mainNav.classList.toggle('is-open');
      menuToggle.classList.toggle('is-open', isOpen);
      menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    mainNav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        mainNav.classList.remove('is-open');
        menuToggle.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  if (window.gsap && window.ScrollTrigger) {
    gsap.registerPlugin(ScrollTrigger);

    document.querySelectorAll('.reveal').forEach(function (el, i) {
      gsap.from(el, {
        y: 40,
        opacity: 0,
        duration: 0.8,
        delay: (i % 3) * 0.08,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: el,
          start: 'top 88%',
          toggleActions: 'play none none none',
        },
      });
    });
  }
});
```

- [ ] **Step 4: Create minimal `index.php` stub**

```php
<?php
$page_title = "Anasayfa";
$page_description = "Gündoğdu Tesisat Doğal Gaz Sistemleri — Çekmeköy merkezli doğalgaz iç tesisat, kombi montajı, bakım ve dönüşüm hizmetleri.";
$current_page = "index";
require __DIR__ . '/includes/header.php';
?>
<p>Anasayfa içeriği (Task 4'te eklenecek).</p>
<?php
require __DIR__ . '/includes/footer.php';
```

- [ ] **Step 5: Verify with PHP's built-in server**

Run: `php -S localhost:8000 &` then `sleep 1 && curl -s http://localhost:8000/index.php | grep -o "Gündoğdu Tesisat Doğal Gaz Sistemleri" | head -1`
Expected: prints `Gündoğdu Tesisat Doğal Gaz Sistemleri`

Run (still on the running server): `curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/assets/js/main.js`
Expected: `200`

Stop the server: `kill %1` (or the PID printed by the `php -S` command).

- [ ] **Step 6: Commit**

```bash
git add includes/header.php includes/footer.php assets/js/main.js index.php
git commit -m "feat: add shared header/footer includes and base JS"
```

---

### Task 3: Design system CSS

**Files:**
- Create: `assets/css/style.css`

**Interfaces:**
- Consumes: class names referenced by `includes/header.php` / `includes/footer.php` (Task 2): `.site-header`, `.site-header-inner`, `.logo`, `.logo-mark`, `.logo-text`, `.main-nav`, `.nav-list`, `.nav-link`, `.active`, `.nav-actions`, `.icon-btn`, `.whatsapp`, `.menu-toggle`, `.is-open`, `.site-footer`, `.footer-grid`, `.footer-about`, `.footer-links`, `.footer-contact`, `.footer-map`, `.footer-bottom`, `.whatsapp-float`, `.mobile-contact-bar`, `.mobile-bar-item`, `.container`.
- Produces: reusable component classes every later page task relies on: `.container`, `.section`, `.section-eyebrow`, `.section-title`, `.reveal`, `.btn`, `.btn-primary`, `.btn-whatsapp`, `.btn-outline`, `.page-banner`, `.hero`, `.hero-bg`, `.hero-badge`, `.hero-title`, `.word`, `.hero-subtitle`, `.hero-actions`, `.hero-trust`, `.service-card`, `.value-card`, `.checklist`, `.faq-item`, `.safety-box`, `.gallery-grid`, `.gallery-item`, `.filter-btn`, `.lightbox`, `.contact-card`.

- [ ] **Step 1: Create `assets/css/style.css`**

```css
/* Reset & base */
* { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  font-family: var(--font-sans);
  color: var(--color-gray-900);
  background: var(--color-white);
  overflow-x: hidden;
  line-height: 1.55;
}
img { max-width: 100%; display: block; }
a { color: inherit; text-decoration: none; }
ul { list-style: none; }
button { font: inherit; cursor: pointer; }
.icon { width: 20px; height: 20px; flex-shrink: 0; }
.icon-sm { width: 16px; height: 16px; }

/* Design tokens */
:root {
  --color-navy-950: #071b2e;
  --color-navy-900: #0a2a45;
  --color-navy-800: #0f3a5f;
  --color-blue-700: #0f4c81;
  --color-blue-600: #14609f;
  --color-blue-500: #1c7ec2;
  --color-blue-400: #3b9fe0;
  --color-blue-100: #e7f2fb;
  --color-amber-600: #e67e0a;
  --color-amber-500: #f5941f;
  --color-amber-100: #fef3e2;
  --color-whatsapp: #25d366;
  --color-whatsapp-dark: #1ebe5d;
  --color-white: #ffffff;
  --color-gray-50: #f7f9fb;
  --color-gray-100: #eef2f6;
  --color-gray-200: #dde3ea;
  --color-gray-400: #9aa7b4;
  --color-gray-500: #5b6b7b;
  --color-gray-700: #33414f;
  --color-gray-900: #12181f;
  --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  --ease-apple: cubic-bezier(0.76, 0, 0.24, 1);
  --radius-sm: 8px;
  --radius-md: 16px;
  --radius-lg: 24px;
  --radius-full: 999px;
  --shadow-md: 0 8px 30px rgba(15, 58, 95, 0.1);
  --shadow-lg: 0 20px 60px rgba(15, 58, 95, 0.16);
  --container-width: 1180px;
}

/* Layout */
.container { max-width: var(--container-width); margin: 0 auto; padding: 0 24px; }
.section { padding: 96px 0; }
.section-alt { background: var(--color-gray-50); }
.section-head { text-align: center; max-width: 640px; margin: 0 auto 56px; }
.section-eyebrow {
  color: var(--color-blue-600);
  font-size: 13px;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
}
.section-title { font-size: clamp(30px, 4vw, 44px); font-weight: 800; letter-spacing: -0.02em; margin-top: 12px; line-height: 1.15; }
.section-lede { color: var(--color-gray-500); font-size: 17px; margin-top: 16px; line-height: 1.7; }

/* Buttons */
.btn {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  padding: 15px 30px; border-radius: var(--radius-full); font-weight: 600; font-size: 15px;
  border: 1px solid transparent; transition: transform 0.25s var(--ease-apple), box-shadow 0.25s var(--ease-apple), background 0.25s var(--ease-apple);
}
.btn:hover { transform: translateY(-2px); }
.btn-primary { background: linear-gradient(135deg, var(--color-amber-500), var(--color-amber-600)); color: var(--color-white); box-shadow: 0 10px 30px rgba(230, 126, 10, 0.35); }
.btn-primary:hover { box-shadow: 0 14px 40px rgba(230, 126, 10, 0.45); }
.btn-whatsapp { background: var(--color-whatsapp); color: var(--color-white); box-shadow: 0 10px 30px rgba(37, 211, 102, 0.35); }
.btn-whatsapp:hover { background: var(--color-whatsapp-dark); box-shadow: 0 14px 40px rgba(37, 211, 102, 0.45); }
.btn-outline { background: rgba(255,255,255,0.06); color: var(--color-white); border-color: rgba(255,255,255,0.25); backdrop-filter: blur(10px); }
.btn-outline:hover { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.4); }
.btn-outline-dark { background: transparent; color: var(--color-blue-700); border-color: var(--color-gray-200); }
.btn-outline-dark:hover { border-color: var(--color-blue-500); color: var(--color-blue-600); }
.btn-block { width: 100%; }

/* Header */
.site-header { position: fixed; top: 0; left: 0; right: 0; z-index: 100; background: rgba(255,255,255,0.92); backdrop-filter: blur(16px); border-bottom: 1px solid var(--color-gray-200); }
.site-header-inner { height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
.logo { display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 18px; color: var(--color-navy-900); }
.logo-mark { width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; background: var(--color-blue-600); color: var(--color-white); border-radius: 10px; }
.logo-mark .icon { width: 22px; height: 22px; }
.logo-text strong { color: var(--color-blue-600); }
.nav-list { display: flex; align-items: center; gap: 28px; }
.nav-link { font-size: 15px; font-weight: 500; color: var(--color-gray-700); position: relative; padding: 6px 0; transition: color 0.2s; }
.nav-link:hover, .nav-link.active { color: var(--color-blue-600); }
.nav-link.active::after { content: ''; position: absolute; left: 0; right: 0; bottom: -2px; height: 2px; background: var(--color-blue-600); border-radius: 2px; }
.nav-actions { display: flex; align-items: center; gap: 10px; }
.icon-btn { width: 40px; height: 40px; border-radius: var(--radius-full); display: flex; align-items: center; justify-content: center; background: var(--color-gray-100); color: var(--color-blue-700); transition: background 0.2s, color 0.2s; }
.icon-btn:hover { background: var(--color-blue-100); }
.icon-btn.whatsapp { background: rgba(37,211,102,0.12); color: var(--color-whatsapp-dark); }
.icon-btn.whatsapp:hover { background: rgba(37,211,102,0.22); }
.menu-toggle { display: none; width: 40px; height: 40px; border-radius: var(--radius-full); background: var(--color-gray-100); border: none; flex-direction: column; align-items: center; justify-content: center; gap: 4px; }
.menu-toggle span { width: 18px; height: 2px; background: var(--color-gray-900); border-radius: 2px; transition: transform 0.25s, opacity 0.25s; }
.menu-toggle.is-open span:nth-child(1) { transform: translateY(6px) rotate(45deg); }
.menu-toggle.is-open span:nth-child(2) { opacity: 0; }
.menu-toggle.is-open span:nth-child(3) { transform: translateY(-6px) rotate(-45deg); }

main { padding-top: 76px; }

/* Mobile nav */
@media (max-width: 860px) {
  .nav-list { position: fixed; top: 76px; left: 0; right: 0; flex-direction: column; align-items: stretch; gap: 0; background: var(--color-white); border-bottom: 1px solid var(--color-gray-200); transform: translateY(-8px); opacity: 0; pointer-events: none; transition: transform 0.25s var(--ease-apple), opacity 0.25s var(--ease-apple); }
  .main-nav.is-open .nav-list { transform: translateY(0); opacity: 1; pointer-events: auto; }
  .nav-link { display: block; padding: 16px 24px; border-bottom: 1px solid var(--color-gray-100); }
  .nav-link.active::after { display: none; }
  .nav-link.active { background: var(--color-blue-100); }
  .menu-toggle { display: flex; }
}

/* Floating WhatsApp button */
.whatsapp-float {
  position: fixed; right: 24px; bottom: 96px; z-index: 90;
  width: 58px; height: 58px; border-radius: 50%;
  background: var(--color-whatsapp); color: var(--color-white);
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 10px 30px rgba(37,211,102,0.45);
  animation: whatsapp-pulse 2.4s ease-in-out infinite;
}
.whatsapp-float .icon { width: 30px; height: 30px; }
@keyframes whatsapp-pulse {
  0%, 100% { box-shadow: 0 10px 30px rgba(37,211,102,0.45); }
  50% { box-shadow: 0 10px 30px rgba(37,211,102,0.45), 0 0 0 10px rgba(37,211,102,0.15); }
}
@media (min-width: 861px) { .whatsapp-float { bottom: 32px; } }

/* Mobile contact bar */
.mobile-contact-bar { display: none; }
@media (max-width: 860px) {
  .mobile-contact-bar {
    display: grid; grid-template-columns: repeat(3, 1fr);
    position: fixed; left: 0; right: 0; bottom: 0; z-index: 89;
    background: var(--color-navy-950); border-top: 1px solid rgba(255,255,255,0.08);
  }
  .mobile-bar-item { display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 10px 0 12px; color: rgba(255,255,255,0.75); font-size: 11px; }
  .mobile-bar-item .icon { width: 20px; height: 20px; }
  .mobile-bar-item.whatsapp { color: var(--color-whatsapp); }
  .whatsapp-float { bottom: 78px; }
}

/* Footer */
.site-footer { background: var(--color-navy-950); color: rgba(255,255,255,0.7); }
.footer-grid { display: grid; grid-template-columns: 1.4fr 1fr 1.4fr; gap: 48px; padding: 72px 0 48px; }
.footer-about .logo { color: var(--color-white); margin-bottom: 14px; }
.footer-about p { line-height: 1.7; max-width: 320px; }
.footer-links h4, .footer-contact h4 { color: var(--color-white); font-size: 13px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 18px; }
.footer-links ul { display: flex; flex-direction: column; gap: 10px; }
.footer-links a:hover { color: var(--color-white); }
.footer-contact p { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 12px; }
.footer-contact a:hover { color: var(--color-white); }
.footer-map { margin-top: 8px; border-radius: var(--radius-md); overflow: hidden; height: 160px; }
.footer-map iframe { width: 100%; height: 100%; border: 0; filter: grayscale(0.3) invert(0.92) contrast(0.9); }
.footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding: 22px 0; font-size: 13px; }
@media (max-width: 900px) { .footer-grid { grid-template-columns: 1fr; gap: 36px; } }

/* Page banner (inner pages) */
.page-banner {
  background: radial-gradient(ellipse at top, var(--color-navy-800) 0%, var(--color-navy-950) 65%);
  color: var(--color-white); padding: 76px 0 64px; text-align: center;
}
.page-banner .section-eyebrow { color: var(--color-blue-400); }
.page-banner .section-title { color: var(--color-white); }
.page-banner p { color: rgba(255,255,255,0.7); max-width: 560px; margin: 16px auto 0; font-size: 17px; }

/* Hero */
.hero { position: relative; min-height: 92vh; display: flex; align-items: center; overflow: hidden; background: var(--color-navy-950); color: var(--color-white); padding-top: 76px; }
.hero-bg { position: absolute; inset: 0; z-index: 0; }
.hero-bg::before, .hero-bg::after {
  content: ''; position: absolute; border-radius: 50%; filter: blur(60px);
}
.hero-bg::before { top: -10%; left: 50%; transform: translateX(-50%); width: 900px; height: 700px; background: radial-gradient(ellipse at center, rgba(20,96,159,0.5) 0%, rgba(10,42,69,0.2) 45%, transparent 70%); }
.hero-bg::after { bottom: -10%; right: -10%; width: 600px; height: 600px; background: radial-gradient(ellipse at center, rgba(245,148,31,0.18) 0%, transparent 65%); }
.hero-image { position: absolute; inset: 0; z-index: 0; }
.hero-image img { width: 100%; height: 100%; object-fit: cover; opacity: 0.22; }
.hero-image::after { content: ''; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(7,27,46,0.4), rgba(7,27,46,0.95)); }
.hero-content { position: relative; z-index: 1; max-width: 780px; margin: 0 auto; padding: 60px 24px; text-align: center; }
.hero-badge {
  display: inline-flex; align-items: center; gap: 8px; padding: 9px 20px; border-radius: var(--radius-full);
  background: rgba(20,96,159,0.2); border: 1px solid rgba(59,159,224,0.35); color: var(--color-blue-400);
  font-size: 13px; font-weight: 600; margin-bottom: 28px;
}
.hero-badge .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--color-amber-500); }
.hero-title { font-size: clamp(38px, 6vw, 64px); font-weight: 800; line-height: 1.1; letter-spacing: -0.02em; display: flex; flex-wrap: wrap; justify-content: center; gap: 0.28em; margin-bottom: 24px; }
.hero-title .word { display: inline-block; overflow: hidden; }
.hero-subtitle { font-size: 18px; color: rgba(220,230,242,0.78); line-height: 1.7; margin-bottom: 36px; }
.hero-actions { display: flex; align-items: center; justify-content: center; gap: 14px; flex-wrap: wrap; margin-bottom: 48px; }
.hero-trust { display: flex; align-items: center; justify-content: center; gap: 28px; flex-wrap: wrap; }
.hero-trust li { display: flex; align-items: center; gap: 8px; font-size: 14px; color: rgba(220,230,242,0.75); }
.hero-trust .icon { color: var(--color-blue-400); width: 18px; height: 18px; }

/* Service cards */
.service-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
.service-card { background: var(--color-white); border: 1px solid var(--color-gray-200); border-radius: var(--radius-lg); overflow: hidden; transition: transform 0.35s var(--ease-apple), box-shadow 0.35s var(--ease-apple); }
.service-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
.service-card-image { height: 160px; overflow: hidden; }
.service-card-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s var(--ease-apple); }
.service-card:hover .service-card-image img { transform: scale(1.08); }
.service-card-body { padding: 28px; }
.service-card-icon { width: 48px; height: 48px; border-radius: 12px; background: var(--color-blue-100); color: var(--color-blue-600); display: flex; align-items: center; justify-content: center; margin-bottom: 18px; }
.service-card h3 { font-size: 19px; font-weight: 700; margin-bottom: 10px; }
.service-card p { color: var(--color-gray-500); font-size: 15px; line-height: 1.6; margin-bottom: 16px; }
.service-card .service-link { color: var(--color-blue-600); font-weight: 600; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; }
@media (max-width: 1000px) { .service-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) { .service-grid { grid-template-columns: 1fr; } }

/* Service detail sections (hizmetler.php) */
.service-detail { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; padding: 64px 0; border-bottom: 1px solid var(--color-gray-200); }
.service-detail:last-child { border-bottom: none; }
.service-detail.reverse .service-detail-image { order: 2; }
.service-detail-image { border-radius: var(--radius-lg); overflow: hidden; height: 340px; box-shadow: var(--shadow-md); }
.service-detail-image img { width: 100%; height: 100%; object-fit: cover; }
.service-detail-icon { width: 56px; height: 56px; border-radius: 14px; background: var(--color-blue-100); color: var(--color-blue-600); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; }
.service-detail h2 { font-size: 30px; font-weight: 800; margin-bottom: 14px; letter-spacing: -0.01em; }
.service-detail > div > p { color: var(--color-gray-500); font-size: 16px; line-height: 1.7; margin-bottom: 20px; }
.service-detail ul { display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px; }
.service-detail ul li { display: flex; align-items: flex-start; gap: 10px; font-size: 15px; color: var(--color-gray-700); }
.service-detail ul li .icon { color: var(--color-blue-600); margin-top: 2px; }
@media (max-width: 860px) {
  .service-detail, .service-detail.reverse { grid-template-columns: 1fr; }
  .service-detail.reverse .service-detail-image { order: 0; }
}

/* Value cards */
.value-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
.value-card { text-align: center; padding: 32px 24px; }
.value-card-icon { width: 56px; height: 56px; border-radius: 50%; background: var(--color-blue-100); color: var(--color-blue-600); display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; }
.value-card h3 { font-size: 17px; font-weight: 700; margin-bottom: 8px; }
.value-card p { color: var(--color-gray-500); font-size: 14px; line-height: 1.6; }
@media (max-width: 1000px) { .value-grid { grid-template-columns: repeat(2, 1fr); } }

/* CTA banner */
.cta-banner { background: linear-gradient(135deg, var(--color-navy-900), var(--color-navy-950)); color: var(--color-white); text-align: center; padding: 80px 0; }
.cta-banner .section-title { color: var(--color-white); }
.cta-banner .section-lede { color: rgba(220,230,242,0.75); }
.cta-actions { display: flex; align-items: center; justify-content: center; gap: 14px; flex-wrap: wrap; margin-top: 32px; }

/* Checklist */
.checklist { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.checklist-item { display: flex; align-items: flex-start; gap: 12px; background: var(--color-white); border: 1px solid var(--color-gray-200); border-radius: var(--radius-md); padding: 18px 20px; font-size: 15px; }
.checklist-item .icon { color: var(--color-whatsapp-dark); flex-shrink: 0; margin-top: 1px; }
@media (max-width: 700px) { .checklist { grid-template-columns: 1fr; } }

/* Safety box */
.safety-box { display: flex; gap: 20px; background: var(--color-amber-100); border: 1px solid rgba(230,126,10,0.25); border-radius: var(--radius-lg); padding: 32px; }
.safety-box .icon-wrap { width: 48px; height: 48px; border-radius: 12px; background: var(--color-amber-500); color: var(--color-white); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.safety-box h3 { font-size: 19px; font-weight: 700; margin-bottom: 10px; color: var(--color-navy-950); }
.safety-box ol { padding-left: 20px; display: flex; flex-direction: column; gap: 8px; color: var(--color-gray-700); font-size: 15px; line-height: 1.6; }
@media (max-width: 700px) { .safety-box { flex-direction: column; } }

/* FAQ (native details/summary) */
.faq-list { display: flex; flex-direction: column; gap: 12px; max-width: 760px; margin: 0 auto; }
.faq-item { background: var(--color-white); border: 1px solid var(--color-gray-200); border-radius: var(--radius-md); padding: 4px 24px; }
.faq-item summary { list-style: none; cursor: pointer; padding: 20px 0; font-weight: 600; font-size: 16px; display: flex; justify-content: space-between; align-items: center; gap: 16px; }
.faq-item summary::-webkit-details-marker { display: none; }
.faq-item summary .faq-plus { flex-shrink: 0; width: 22px; height: 22px; position: relative; }
.faq-item summary .faq-plus::before, .faq-item summary .faq-plus::after { content: ''; position: absolute; background: var(--color-blue-600); border-radius: 2px; transition: transform 0.25s var(--ease-apple); }
.faq-item summary .faq-plus::before { top: 50%; left: 0; width: 100%; height: 2px; transform: translateY(-50%); }
.faq-item summary .faq-plus::after { left: 50%; top: 0; width: 2px; height: 100%; transform: translateX(-50%); }
.faq-item[open] summary .faq-plus::after { transform: translateX(-50%) rotate(90deg); opacity: 0; }
.faq-item p { color: var(--color-gray-500); font-size: 15px; line-height: 1.7; padding-bottom: 22px; }

/* Gallery */
.gallery-filters { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; margin-bottom: 40px; }
.filter-btn { padding: 10px 22px; border-radius: var(--radius-full); background: var(--color-gray-100); color: var(--color-gray-700); font-size: 14px; font-weight: 600; border: none; transition: background 0.2s, color 0.2s; }
.filter-btn:hover { background: var(--color-blue-100); }
.filter-btn.active { background: var(--color-blue-600); color: var(--color-white); }
.gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.gallery-item { position: relative; border-radius: var(--radius-md); overflow: hidden; cursor: pointer; height: 260px; }
.gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s var(--ease-apple); }
.gallery-item:hover img { transform: scale(1.08); }
.gallery-item-caption { position: absolute; left: 0; right: 0; bottom: 0; padding: 16px; background: linear-gradient(0deg, rgba(7,27,46,0.85), transparent); color: var(--color-white); font-size: 14px; font-weight: 600; }
@media (max-width: 900px) { .gallery-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 560px) { .gallery-grid { grid-template-columns: 1fr; } }

.lightbox { position: fixed; inset: 0; z-index: 200; background: rgba(7,11,15,0.92); display: none; align-items: center; justify-content: center; padding: 32px; }
.lightbox.is-open { display: flex; }
.lightbox-content { position: relative; max-width: 900px; width: 100%; }
.lightbox-content img { width: 100%; max-height: 78vh; object-fit: contain; border-radius: var(--radius-md); }
.lightbox-caption { color: var(--color-white); text-align: center; margin-top: 16px; font-size: 15px; }
.lightbox-close { position: absolute; top: -44px; right: 0; width: 36px; height: 36px; border-radius: 50%; background: rgba(255,255,255,0.12); color: var(--color-white); border: none; font-size: 20px; }

/* Contact page */
.contact-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 48px; align-items: start; }
.contact-card { background: var(--color-white); border: 1px solid var(--color-gray-200); border-radius: var(--radius-lg); padding: 28px; display: flex; gap: 16px; margin-bottom: 16px; }
.contact-card .service-detail-icon { margin-bottom: 0; flex-shrink: 0; }
.contact-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
.contact-card p, .contact-card a { color: var(--color-gray-500); font-size: 15px; }
.contact-map { border-radius: var(--radius-lg); overflow: hidden; height: 100%; min-height: 420px; box-shadow: var(--shadow-md); }
.contact-map iframe { width: 100%; height: 100%; border: 0; min-height: 420px; }
@media (max-width: 900px) { .contact-grid { grid-template-columns: 1fr; } .contact-map { min-height: 320px; } .contact-map iframe { min-height: 320px; } }

/* About page */
.about-intro { display: grid; grid-template-columns: 1fr 1fr; gap: 56px; align-items: center; }
.about-intro-image { border-radius: var(--radius-lg); overflow: hidden; height: 400px; box-shadow: var(--shadow-md); }
.about-intro-image img { width: 100%; height: 100%; object-fit: cover; }
.about-intro p { color: var(--color-gray-500); font-size: 16px; line-height: 1.75; margin-bottom: 18px; }
@media (max-width: 860px) { .about-intro { grid-template-columns: 1fr; } }
```

- [ ] **Step 2: Verify styling renders correctly**

Run: `php -S localhost:8000 &`

Use the `browse` skill:
```bash
$B goto http://localhost:8000/index.php
$B css ".site-header" "background-color"
```
Expected: a color value close to `rgba(255, 255, 255, 0.92)` (confirms the stylesheet loaded and applied).

```bash
$B css ".whatsapp-float" "background-color"
```
Expected: `rgb(37, 211, 102)` (confirms the WhatsApp brand color token applied).

Stop the server: `kill %1`.

- [ ] **Step 3: Commit**

```bash
git add assets/css/style.css
git commit -m "feat: add hand-written design system stylesheet"
```

---

### Task 4: Homepage content (`index.php`)

**Files:**
- Create: `includes/data.php`
- Modify: `index.php` (replace stub from Task 2)
- Modify: `assets/js/main.js` (append hero animation block)

**Interfaces:**
- Produces: `includes/data.php` defines `$services` — an array of 4 associative arrays, each with keys `slug`, `title`, `short`, `image`, `icon`, `items` (array of strings). Task 5 (`hizmetler.php`) consumes this same array for full detail sections.
- Consumes: `icon()` from `includes/icons.php`, contact variables from `includes/config.php` (both already required transitively via `header.php`).

- [ ] **Step 1: Create `includes/data.php`**

```php
<?php
$services = [
    [
        'slug' => 'ic-tesisat',
        'title' => 'Doğalgaz İç Tesisat',
        'short' => 'Konut ve işyerleri için iç tesisat montajı, kolon hattı çekimi ve proje çizimi.',
        'image' => 'https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'icon' => 'pipe',
        'items' => [
            'Konut ve işyerleri için iç tesisat montajı',
            'Kolon hattı çekimi ve tadilatı',
            'Proje çizimi ve dağıtım şirketi onay süreçleri',
            'Tesisat sızdırmazlık testi',
        ],
    ],
    [
        'slug' => 'kombi-isitma',
        'title' => 'Kombi & Isıtma',
        'short' => 'Kombi montajı, periyodik bakım, kat kaloriferi ve radyatör tesisatı.',
        'image' => 'https://images.pexels.com/photos/29226620/pexels-photo-29226620/free-photo-of-professional-plumber-installing-a-radiator-pipe.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'icon' => 'radiator',
        'items' => [
            'Kombi montajı ve devreye alma',
            'Kombi periyodik bakımı ve onarımı',
            'Kat kaloriferi tesisatı',
            'Radyatör montajı ve petek temizliği',
        ],
    ],
    [
        'slug' => 'bakim-servis',
        'title' => 'Bakım & Acil Servis',
        'short' => 'Yıllık periyodik bakım, gaz kaçağı tespiti ve acil arıza müdahalesi.',
        'image' => 'https://images.pexels.com/photos/32588548/pexels-photo-32588548/free-photo-of-plumber-repairing-pipe-with-wrench-indoors.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'icon' => 'shield',
        'items' => [
            'Yıllık periyodik doğalgaz tesisatı bakımı',
            'Gaz kaçağı tespiti ve giderilmesi',
            'Arıza tespiti ve acil müdahale',
            'Basınç ve sızdırmazlık kontrolü',
        ],
    ],
    [
        'slug' => 'donusum-resmi-islemler',
        'title' => 'Dönüşüm & Resmi İşlemler',
        'short' => 'Doğalgaza dönüşüm uygulamaları, sayaç ve dağıtım şirketi evrak süreçleri.',
        'image' => 'https://images.pexels.com/photos/16832204/pexels-photo-16832204/free-photo-of-gas-meters-on-the-building-facade.jpeg?auto=compress&cs=tinysrgb&w=1200',
        'icon' => 'gauge',
        'items' => [
            'Doğalgaza dönüşüm uygulamaları',
            'Sayaç ve kesme vanası işlemleri',
            'Dağıtım şirketi evrak ve başvuru süreçleri',
            'Isı yalıtımlı baca uygulamaları',
        ],
    ],
];
```

- [ ] **Step 2: Replace `index.php` with full homepage content**

```php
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
```

- [ ] **Step 3: Append hero animation block to `assets/js/main.js`**

Add this block **before** the final closing `});` of the `DOMContentLoaded` listener (i.e., inside the same listener, after the `ScrollTrigger` reveal block added in Task 2):

```js
  var hero = document.querySelector('.hero');
  if (hero && window.gsap) {
    var heroTl = gsap.timeline({ delay: 0.2 });
    heroTl
      .from('.hero-badge', { y: 20, opacity: 0, duration: 0.6, ease: 'power3.out' })
      .from('.hero-title .word', { y: 60, opacity: 0, duration: 0.9, stagger: 0.08, ease: 'power3.out' }, '-=0.3')
      .from('.hero-subtitle', { y: 20, opacity: 0, duration: 0.7, ease: 'power3.out' }, '-=0.4')
      .from('.hero-actions', { y: 20, opacity: 0, duration: 0.6, ease: 'power3.out' }, '-=0.4')
      .from('.hero-trust li', { y: 16, opacity: 0, duration: 0.5, stagger: 0.08, ease: 'power3.out' }, '-=0.3');

    if (window.ScrollTrigger) {
      gsap.to('.hero-image img', {
        y: 100,
        ease: 'none',
        scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true },
      });
    }
  }
```

- [ ] **Step 4: Verify the homepage renders and animates**

Run: `php -l includes/data.php && php -l index.php`
Expected: `No syntax errors detected` for both.

Run: `php -S localhost:8000 &`

Use the `browse` skill:
```bash
$B goto http://localhost:8000/index.php
$B wait --networkidle
$B console --errors
```
Expected: no errors printed.

```bash
$B text
```
Expected: output contains "Doğal Gazda Güvenilir Çözüm Ortağınız" (as separate words), "Hizmetlerimiz", "Neden Gündoğdu Tesisat", "Bakım Bilgileri", "Galeri", "0530 603 49 91".

```bash
$B is visible ".whatsapp-float"
```
Expected: `true`

Stop the server: `kill %1`.

- [ ] **Step 5: Commit**

```bash
git add includes/data.php index.php assets/js/main.js
git commit -m "feat: build homepage with hero, services teaser, and CTA sections"
```

---

### Task 5: Hizmetlerimiz page (`hizmetler.php`)

**Files:**
- Create: `hizmetler.php`

**Interfaces:**
- Consumes: `$services` array from `includes/data.php` (Task 4) — reads `slug`, `title`, `short` is not used here (full detail shown instead), `image`, `icon`, `items`.

- [ ] **Step 1: Create `hizmetler.php`**

```php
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
        <img src="<?php echo $service['image']; ?>" alt="<?php echo htmlspecialchars($service['title']); ?>">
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
```

- [ ] **Step 2: Verify**

Run: `php -l hizmetler.php`
Expected: `No syntax errors detected`

Run: `php -S localhost:8000 &`

```bash
$B goto http://localhost:8000/hizmetler.php
$B wait --networkidle
$B console --errors
$B text
```
Expected: no console errors; text contains all 4 service titles ("Doğalgaz İç Tesisat", "Kombi & Isıtma", "Bakım & Acil Servis", "Dönüşüm & Resmi İşlemler") and their bullet items.

```bash
$B is visible "#kombi-isitma"
```
Expected: `true` (confirms anchor IDs from the homepage teaser links resolve).

Stop the server: `kill %1`.

- [ ] **Step 3: Commit**

```bash
git add hizmetler.php
git commit -m "feat: build hizmetlerimiz page with 4 detailed service sections"
```

---

### Task 6: Bakım Bilgileri page (`bakim-bilgileri.php`)

**Files:**
- Create: `bakim-bilgileri.php`

**Interfaces:**
- Consumes: `icon()` helper only. No shared data file needed — checklist and FAQ arrays are local to this page (not reused elsewhere).

- [ ] **Step 1: Create `bakim-bilgileri.php`**

```php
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
```

- [ ] **Step 2: Verify**

Run: `php -l bakim-bilgileri.php`
Expected: `No syntax errors detected`

Run: `php -S localhost:8000 &`

```bash
$B goto http://localhost:8000/bakim-bilgileri.php
$B wait --networkidle
$B console --errors
$B snapshot -i
```
Expected: no console errors; snapshot shows 5 `disclosure`/`group` elements for the FAQ (native `<details>`).

```bash
$B click "summary"
$B is visible ".faq-item[open] p"
```
Expected: `true` (confirms native accordion toggles without any JS — a11y and resilience win).

Stop the server: `kill %1`.

- [ ] **Step 3: Commit**

```bash
git add bakim-bilgileri.php
git commit -m "feat: build bakim bilgileri page with safety box and FAQ accordion"
```

---

### Task 7: Galeri page (`galeri.php`) with filter and lightbox

**Files:**
- Create: `galeri.php`
- Modify: `assets/js/main.js` (append gallery filter + lightbox block)

**Interfaces:**
- Produces (in `galeri.php`): each `.gallery-item` has a `data-category` attribute (`ic-tesisat` | `kombi` | `donusum` | `bakim`) and contains one `<img>`. Filter buttons have `data-filter` matching those values or `all`. The lightbox markup has fixed IDs: `#lightbox`, `#lightbox-img`, `#lightbox-caption`, `#lightbox-close` — the JS in this task binds to those exact IDs.

- [ ] **Step 1: Create `galeri.php`**

```php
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
```

- [ ] **Step 2: Append gallery filter + lightbox block to `assets/js/main.js`**

Add this block inside the same `DOMContentLoaded` listener, after the hero block added in Task 4:

```js
  var galleryGrid = document.querySelector('.gallery-grid');
  if (galleryGrid) {
    var filterButtons = document.querySelectorAll('.filter-btn');
    var galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterButtons.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var filter = btn.getAttribute('data-filter');

        galleryItems.forEach(function (item) {
          var match = filter === 'all' || item.getAttribute('data-category') === filter;
          item.style.display = match ? '' : 'none';
        });
      });
    });

    var lightbox = document.getElementById('lightbox');
    var lightboxImg = document.getElementById('lightbox-img');
    var lightboxCaption = document.getElementById('lightbox-caption');
    var lightboxClose = document.getElementById('lightbox-close');

    galleryItems.forEach(function (item) {
      item.addEventListener('click', function () {
        var img = item.querySelector('img');
        lightboxImg.src = img.src;
        lightboxImg.alt = img.alt;
        lightboxCaption.textContent = img.alt;
        lightbox.classList.add('is-open');
      });
    });

    if (lightboxClose) {
      lightboxClose.addEventListener('click', function () {
        lightbox.classList.remove('is-open');
      });
    }

    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) {
        lightbox.classList.remove('is-open');
      }
    });
  }
```

- [ ] **Step 3: Verify filter and lightbox behavior**

Run: `php -l galeri.php`
Expected: `No syntax errors detected`

Run: `php -S localhost:8000 &`

```bash
$B goto http://localhost:8000/galeri.php
$B wait --networkidle
$B console --errors
```
Expected: no console errors.

```bash
$B js "document.querySelectorAll('.gallery-item').length"
```
Expected: `12`

```bash
$B click "[data-filter=\"kombi\"]"
$B js "Array.from(document.querySelectorAll('.gallery-item')).filter(function(el){return el.style.display !== 'none'}).length"
```
Expected: `3` (only the 3 kombi-category items remain visible)

```bash
$B click ".gallery-item"
$B is visible "#lightbox.is-open"
```
Expected: `true`

Stop the server: `kill %1`.

- [ ] **Step 4: Commit**

```bash
git add galeri.php assets/js/main.js
git commit -m "feat: build galeri page with category filter and lightbox"
```

---

### Task 8: Hakkımızda page (`hakkimizda.php`)

**Files:**
- Create: `hakkimizda.php`

**Interfaces:**
- Consumes: `icon()` helper and contact variables only.

- [ ] **Step 1: Create `hakkimizda.php`**

```php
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
```

- [ ] **Step 2: Verify**

Run: `php -l hakkimizda.php`
Expected: `No syntax errors detected`

Run: `php -S localhost:8000 &`

```bash
$B goto http://localhost:8000/hakkimizda.php
$B wait --networkidle
$B console --errors
$B text
```
Expected: no console errors; text contains "Gündoğdu Tesisat Doğal Gaz Sistemleri", "Değerlerimiz", "Güvenilirlik", "Şeffaf Fiyatlandırma".

Stop the server: `kill %1`.

- [ ] **Step 3: Commit**

```bash
git add hakkimizda.php
git commit -m "feat: build hakkimizda page"
```

---

### Task 9: İletişim page (`iletisim.php`)

**Files:**
- Create: `iletisim.php`

**Interfaces:**
- Consumes: `icon()`, `whatsapp_icon()`, and all contact variables from `includes/config.php` (`$maps_embed_src`, `$working_hours_line1`, `$working_hours_line2`, etc.).

- [ ] **Step 1: Create `iletisim.php`**

```php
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
```

- [ ] **Step 2: Verify**

Run: `php -l iletisim.php`
Expected: `No syntax errors detected`

Run: `php -S localhost:8000 &`

```bash
$B goto http://localhost:8000/iletisim.php
$B wait --networkidle
$B console --errors
```
Expected: no console errors.

```bash
$B js "document.querySelector('a[href^=\"tel:\"]').getAttribute('href')"
```
Expected: `+905306034991`

```bash
$B js "document.querySelector('.contact-map iframe').src.includes('Mehmet')"
```
Expected: `true` (confirms the map embed URL contains the encoded address)

Stop the server: `kill %1`.

- [ ] **Step 3: Commit**

```bash
git add iletisim.php
git commit -m "feat: build iletisim page with map embed and contact cards"
```

---

### Task 10: Cross-page QA pass

**Files:** none created — verification only. Fix any issues found directly in the files touched by Tasks 1–9.

- [ ] **Step 1: Start the server and check every page loads with no console errors**

Run: `php -S localhost:8000 &`

For each of `index.php`, `hizmetler.php`, `bakim-bilgileri.php`, `galeri.php`, `hakkimizda.php`, `iletisim.php`:
```bash
$B goto http://localhost:8000/<page>
$B wait --networkidle
$B console --errors
$B network --failed
```
Expected for every page: empty error list from `console --errors`, empty list from `network --failed` (no broken image/script/CSS requests — this also re-confirms every Pexels URL is still reachable).

- [ ] **Step 2: Responsive check on the homepage and one inner page**

```bash
$B goto http://localhost:8000/index.php
$B responsive /tmp/home
$B goto http://localhost:8000/galeri.php
$B responsive /tmp/galeri
```
Expected: 6 screenshots generated (`*-mobile.png`, `*-tablet.png`, `*-desktop.png` for each). Use the Read tool on each to visually confirm: navbar collapses to hamburger + mobile contact bar appears at ≤860px width, no horizontal scroll/overflow, WhatsApp floating button and mobile bar don't overlap each other.

- [ ] **Step 3: Verify active nav state and internal links across pages**

```bash
$B goto http://localhost:8000/hizmetler.php
$B css ".nav-link.active" "color"
```
Expected: a blue color value (confirms `$current_page` matching works — repeat for at least one other page, e.g. `iletisim.php`).

```bash
$B links
```
Expected: list includes `/index.php`, `/hizmetler.php`, `/bakim-bilgileri.php`, `/galeri.php`, `/hakkimizda.php`, `/iletisim.php` and no `href="#"` dead links.

- [ ] **Step 4: Verify WhatsApp/phone/map wiring one more time end-to-end**

```bash
$B js "document.querySelectorAll('a[href^=\"https://wa.me/905306034991\"]').length"
```
Expected: a number greater than 0 on every page (floating button + mobile bar + at least one in-content CTA).

```bash
$B js "document.querySelectorAll('a[href=\"tel:+905306034991\"]').length"
```
Expected: a number greater than 0 on every page.

- [ ] **Step 5: Stop the server**

```bash
kill %1
```

- [ ] **Step 6: Final commit**

If Step 1–4 surfaced any fixes, stage and commit them:

```bash
git add -A
git commit -m "fix: address cross-page QA findings"
```

If no fixes were needed, skip this commit (nothing to commit).

---

## Self-Review Notes

- **Spec coverage:** every section of the design spec (`docs/superpowers/specs/2026-07-04-gundogdu-tesisat-website-design.md`) maps to a task — architecture/removal (Task 1), shared chrome (Task 2), design system (Task 3), homepage (Task 4), hizmetler (Task 5), bakım bilgileri incl. safety box + FAQ (Task 6), galeri incl. filter/lightbox (Task 7), hakkımızda (Task 8), iletişim incl. map (Task 9), cross-page verification (Task 10).
- **Placeholder scan:** no TBD/TODO markers; all copy, all 13 image URLs, and all contact data are concrete and verified.
- **Type/name consistency:** `$services` keys (`slug`, `title`, `short`, `image`, `icon`, `items`) are identical between their definition (Task 4, `includes/data.php`) and their only two consumers (Task 4 `index.php`, Task 5 `hizmetler.php`). `icon()`/`whatsapp_icon()` signatures (Task 1) are used identically in every later task. Lightbox element IDs (`#lightbox`, `#lightbox-img`, `#lightbox-caption`, `#lightbox-close`) match between the markup and JS in Task 7.
