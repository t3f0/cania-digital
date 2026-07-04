# Gündoğdu Tesisat Doğal Gaz Sistemleri — Website

Plain PHP + HTML + CSS + JS site. No build step, no Node.js, no framework.

- Shared markup lives in `includes/header.php` and `includes/footer.php`.
- Contact data (phone, WhatsApp, address, maps links) lives only in `includes/config.php` — never hardcode it elsewhere.
- Icons are inline SVGs rendered via `includes/icons.php`'s `icon()` and `whatsapp_icon()` helpers.
- Styling is hand-written in `assets/css/style.css` (no preprocessor). JavaScript is hand-written in `assets/js/main.js` (no bundler). GSAP + ScrollTrigger load from cdnjs.
- To run locally: `php -S localhost:8000` from the project root.
