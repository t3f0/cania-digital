# DNZGROUP Gayrimenkul Platformu — Tasarım

Tarih: 2026-07-06
Kaynak şartname: `DNZGROUP-PROJE-SARTNAMESI.md` (kullanıcı tarafından sağlandı)

## 1. Bağlam ve Kapsam Notu

Bu worktree (`claude/fervent-dewdney-fac071`), şu anda main'e merge edilmemiş, tamamlanmış bir "Gündoğdu Tesisat Doğal Gaz Sistemleri" PHP sitesi içeriyor (14 commit). Kullanıcı bu işi `archive/gundogdu-tesisat` branch'ine yedekledikten sonra bu worktree'nin sıfırlanıp DNZGROUP Gayrimenkul Platformu için yeniden kullanılmasını onayladı. Bu, tamamen yeni ve ilişkisiz bir proje olduğundan mevcut `AGENTS.md` (Gündoğdu'ya özel) yeni projeye uygun içerikle değiştirilecek.

Kullanıcı hosting ortamı olarak **klasik paylaşımlı hosting (cPanel, SSH yok, sadece FTP)** belirtti. Bu yüzden şartnamenin önerdiği Next.js/PostgreSQL/Prisma/Auth.js yığını yerine **PHP + MySQL** kullanılacak — şartname madde 3'ün izin verdiği gibi ("Farklı bir teknoloji kullanılacaksa üyelik, güvenlik, SEO, e-posta, dosya yükleme ve veritabanı özellikleri eksiksiz korunmalıdır").

## 2. Genel Mimari

- Framework yok, build adımı yok (Node.js gerekmiyor). Düz PHP dosyaları + `includes/` altında paylaşılan bileşenler — mevcut Gündoğdu projesiyle aynı felsefe.
- PDO ile MySQL erişimi (prepared statements, hiçbir yerde ham string concatenation yok).
- Native PHP session tabanlı authentication (kullanıcı ve admin için ayrı session namespace'leri).
- `.htaccess` ile temiz URL'ler: `/ilan/{slug}-{id}` gibi.
- Composer/SSH kısıtı nedeniyle tek harici bağımlılık (PHPMailer) `vendor/phpmailer/` altına doğrudan gömülü olarak teslim edilir; deploy sırasında `composer install` gerekmez, düz FTP yüklemesiyle çalışır.
- `.env` dosyasından basit bir parser ile ortam değişkenleri okunur (harici dotenv kütüphanesi yok); `.env.example` repoya eklenir, `.env` gitignore'da kalır.

### Klasör Yapısı (taslak)

```
/index.php, ilan-ara.php, satilik.php, kiralik.php, projeler.php,
  lokasyonlar.php, kurumsal.php, iletisim.php
/giris.php, kayit.php, cikis.php, sifremi-unuttum.php, sifre-sifirla.php, e-posta-dogrula.php
/ilan/{slug}.php  (rewrite hedefi, gerçek dosya adı ilan-detay.php?slug=)
/hesabim/  (genel-bakis, profil, sifre-degistir, favorilerim, taleplerim, bildirim-ayarlari, hesabi-sil)
/yonetim-paneli/  (giris, index/dashboard, ilanlar/, uyeler/, mesajlar/, lokasyonlar/, kategoriler.php,
  carousel.php, vitrin.php, danismanlar.php, ayarlar.php, roller-yetkiler.php, islem-kayitlari.php)
/includes/  (config.php, db.php, auth.php, security.php, mailer.php, functions.php, icons.php,
  header.php, footer.php, admin-header.php, admin-footer.php)
/vendor/phpmailer/  (gömülü kaynak dosyalar)
/assets/  (css/, js/, img/)
/uploads/properties/{property_id}/  (yüklenen ilan görselleri, .gitignore ile takip dışı)
/database/  (schema.sql, seed.sql)
/tests/  (run.php — bağımsız test runner)
/sitemap.xml.php, /robots.txt, /.htaccess, /.env.example, /README.md
```

## 3. Veri Modeli (MySQL)

Şartname madde 17'deki 20 modelin tamamı karşılanıyor:

- `users` (id, name, email, phone, password_hash, role_id FK, status enum(active/pending/blocked), email_verified_at, created_at, updated_at)
- `roles` (id, key, label) — member, editor, admin
- `user_sessions` (id, user_id FK, token_hash, ip, user_agent, created_at, expires_at) — remember-me / aktif oturum takibi
- `password_reset_tokens` (id, user_id FK, token_hash, expires_at, used_at)
- `email_verification_tokens` (id, user_id FK, token_hash, expires_at, used_at)
- `login_attempts` (id, ip, email, attempted_at) — brute-force/rate limiting
- `categories` (id, name, slug) — gayrimenkul tipi
- `cities` (id, name, slug)
- `districts` (id, city_id FK, name, slug)
- `neighborhoods` (id, district_id FK, name, slug)
- `agents` (id, name, title, phone, email, photo_path, bio, sort_order, is_active)
- `properties` (id, title, slug, description, listing_type enum(satilik/kiralik), category_id FK,
  price, room_count, gross_sqm, net_sqm, building_age, floor_no, total_floors, heating_type,
  furnished, deed_status, credit_eligible, exchange_available, usage_status, dues_amount, facade,
  has_parking, has_elevator, has_balcony, in_complex, city_id FK, district_id FK, neighborhood_id FK,
  address_detail, lat, lng, agent_id FK, status enum(draft/published/unpublished), is_featured,
  view_count, seo_title, seo_description, created_at, updated_at)
- `property_images` (id, property_id FK, path, alt_text, sort_order, is_cover)
- `features` (id, name) + `property_feature` pivot (property_id, feature_id)
- `favorites` (id, user_id FK, property_id FK, created_at, unique(user_id, property_id))
- `inquiries` (id, property_id FK nullable, user_id FK nullable, name, phone, email, message,
  kvkk_consent, status enum(new/contacted/closed), created_at)
- `contact_messages` (id, name, phone, email, subject, message, status, created_at) — genel iletişim,
  `inquiries`'den ayrı tutulur (madde 11.4 gereği)
- `newsletter_subscribers` (id, email, kvkk_consent, subscribed_at, unsubscribed_at nullable)
- `hero_slides` (id, image_path, title, subtitle, button_text, button_link, sort_order, is_active)
- `site_settings` (id, `key`, `value`) — footer iletişim, sosyal linkler, bildirim e-postası, SEO
  varsayılanları, KVKK/yasal metinler
- `audit_logs` (id, admin_user_id FK, action, entity_type, entity_id, meta_json, created_at)

Tüm foreign key'lerde uygun `ON DELETE` davranışı: örn. `properties.city_id` RESTRICT (lokasyon
silinemez eğer ilan varsa), `property_images.property_id` CASCADE, `favorites.property_id` CASCADE.

## 4. Kimlik Doğrulama & Admin Güvenliği

- Şifreler `password_hash($pw, PASSWORD_DEFAULT)` ile hashlenir (bcrypt/argon2 gereksinimini
  karşılar, PHP sürümüne göre otomatik güncel algoritma).
- Her formda CSRF token (session'da saklanır, `hash_equals()` ile doğrulanır).
- `login_attempts` tablosu ile IP+e-posta bazlı rate limiting (örn. 5 başarısız denemeden sonra
  15 dakika kilit).
- Tüm kullanıcı çıktıları `e()` (htmlspecialchars) helper'ıyla escape edilir.
- Tüm SQL erişimi PDO prepared statement üzerinden.
- `/yonetim-paneli/` altındaki her dosya, dosyanın en başında `requireAdmin()` çağrısıyla korunur
  (gerçek session+rol kontrolü — sadece URL gizliliğine güvenilmez). Ana navigasyonda hiçbir admin
  linki yok. `robots.txt` içinde disallow + sayfalarda `noindex` meta.
- Admin şifre değişikliği her zaman yeni hash üretir; admin düz metin şifre göremez.

## 5. Herkese Açık Site Akışı

Anasayfa (hero carousel + gelişmiş arama + vitrin ilanlar + kategoriler + lokasyon bazlı arama +
son eklenenler + kurumsal tanıtım + istatistikler + iletişim formu + footer) → `ilan-ara.php`
(grid/liste görünümü, sıralama, şehir→ilçe→mahalle AJAX cascading filtreler, aktif filtre
gösterimi/temizleme, sonuç sayısı, boş durum) → `/ilan/{slug}` detay sayfası (galeri/lightbox,
harita, tüm teknik alanlar, JSON-LD, danışman bilgisi, telefon/WhatsApp butonu, talep formu,
favoriye ekleme, benzer ilanlar, sosyal paylaşım).

Talep formu gönderildiğinde: (1) `inquiries` tablosuna yazılır, (2) admin panelde görünür,
(3) `t.can.kso@gmail.com` adresine gerçek SMTP üzerinden e-posta gönderilir, (4) kullanıcıya
Türkçe başarı/hata bildirimi gösterilir, (5) e-posta gönderimi başarısız olsa bile kayıt
veritabanında kalır (mailer hatası try/catch ile yutulur, log'lanır, kullanıcıya yine de
"talebiniz alındı" gösterilir çünkü DB kaydı asıl garantidir).

## 6. Üyelik & Kullanıcı Paneli

Kayıt/giriş/çıkış, e-posta doğrulama (token linki), şifremi unuttum/sıfırlama (token linki,
1 saat geçerlilik), profil güncelleme, şifre değiştirme — tüm token'lar DB'de hash'lenmiş olarak
saklanır, düz metin token e-posta linkinde yer alır. `/hesabim/` altında genel bakış, profil,
şifre değiştir, favorilerim, taleplerim, bildirim ayarları, hesabımı sil (soft-delete talebi,
admin onayı bekler). Kullanıcı yalnızca `user_id` eşleşen kendi verisine erişebilir — her sorguda
oturumdaki `user_id` ile filtre zorunlu.

## 7. Yönetim Paneli

Dashboard (toplam/yayın/taslak/vitrin ilan sayısı, üye sayıları, yeni mesaj sayısı, son talepler,
son ilanlar, görüntülenme istatistikleri). İlan CRUD (ekle/düzenle/sil/yayınla/yayından
kaldır/taslak/vitrine al/kopyala/çoklu seçim/sıralama/çoklu görsel yükleme+silme+kapak
seçimi+sıralama+alt metin+slug+SEO alanları). Üye yönetimi (listeleme/arama/düzenleme/rol
değiştirme/onaylama/bloke/şifre sıfırlama/silme/favorilerini-taleplerini görüntüleme). Mesaj/talep
yönetimi (ilan talebi vs genel iletişim ayrımı, durum güncelleme, arama, tarih filtresi,
Excel/CSV export, yanıt e-postası, silme onay modalı, çoklu silme). Lokasyon/kategori/carousel/
vitrin/danışman/site ayarları/KVKK metinleri/admin rolleri/audit log yönetimi.

## 8. E-posta

PHPMailer (vendored, `vendor/phpmailer/`) ile gerçek SMTP gönderimi. `.env` üzerinden
`SMTP_HOST/PORT/USER/PASSWORD/FROM` okunur — gerçek kimlik bilgileri repoya girmez, kullanıcı
kendi SMTP hesabını `.env` dosyasına sonradan ekleyecek. Gönderim hataları loglanır, kullanıcı
akışını bozmaz (bkz. madde 5).

## 9. SEO & Performans

Her sayfada benzersiz title/description, ilan sayfalarında Open Graph + JSON-LD (Organization,
RealEstateAgent, BreadcrumbList, ilan için Product benzeri şema), canonical URL, dinamik
`sitemap.xml.php` (yayındaki ilanlar + statik sayfalar), `robots.txt`, okunabilir slug'lar,
görsellerde açıklayıcı alt metin, breadcrumb, Türkçe 404/500 sayfaları. Yüklenen görseller GD ile
WebP'ye çevrilir (mevcut Gündoğdu projesindeki WebP dönüştürme pratiğiyle tutarlı), above-the-fold
görseller eager/`fetchpriority=high`, diğerleri `loading=lazy`.

## 10. Erişilebilirlik & Mouse Tracker

WCAG AA kontrast, klavye navigasyonu, görünür focus stilleri, label'lı form alanları, modal/drawer
focus trap, durdurulabilir carousel, ikon butonlarda `aria-label`. Masaüstünde DNZGROUP renklerine
uygun mouse tracker (gecikmeli halka + merkez nokta), dokunmatik cihazlarda ve
`prefers-reduced-motion` aktifken tamamen kapalı.

## 11. Test Yaklaşımı

SSH/Composer kısıtı nedeniyle PHPUnit yerine bağımsız, sıfır-bağımlılıklı bir test runner
(`tests/run.php`) yazılır. Assertion tabanlı, ayrı bir test veritabanı şemasına karşı çalışır.
Kapsam: şifre hash/verify, CSRF doğrulama, slug üretimi, fiyat/tarih tr-TR formatlama, favori
ekleme/çıkarma, ilan filtreleme sorgusu, talep gönderme + DB kaydı, admin yetki kontrolü (yetkisiz
erişim reddi), ilan CRUD, üye düzenleme/bloke, mesaj silme. `php tests/run.php` tek komutla
çalışır — CI/build adımı gerekmez.

## 12. Seed Verisi

`database/seed.sql`: roller, admin kullanıcı (e-posta env'den, şifre env'den — düz metin repoya
girmez), örnek danışmanlar, kategoriler, özellikler, İstanbul/İzmir/Ankara/Muğla/Antalya/Balıkesir
şehir-ilçe-mahalle verisi, madde 18'deki 8 örnek ilan (her biri en az 4 görsel + açıklama + tüm
teknik alanlarla), hero slide'lar, site ayarları varsayılanları.

## 13. Uygulama Sırası (writing-plans için temel)

1. Gündoğdu işini `archive/gundogdu-tesisat` branch'ine yedekle, worktree'yi temizle, yeni
   `AGENTS.md`/`README.md` ile iskeleti kur.
2. Veritabanı şeması + config/db/auth/security/mailer/functions çekirdek include'ları.
3. Herkese açık site: anasayfa, arama/listeleme, ilan detay.
4. Üyelik sistemi ve kullanıcı paneli.
5. Yönetim paneli ve tüm CRUD akışları.
6. Gerçek e-posta entegrasyonu.
7. SEO, erişilebilirlik, performans iyileştirmeleri.
8. Seed verisi.
9. Test runner ve kritik akış testleri; hataları gider.
10. README, kurulum talimatları, `.env.example`.
