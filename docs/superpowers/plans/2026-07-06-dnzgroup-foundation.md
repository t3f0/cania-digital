# DNZGROUP Foundation (Repo Reset + DB + Core Includes) Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Archive the existing Gündoğdu Tesisat site out of this worktree, then stand up the DNZGROUP real estate platform's foundation: MySQL schema, PDO connection layer, security/auth/formatting helpers, a zero-dependency test runner, and a minimal DB-driven homepage skeleton that proves the whole stack wires together end to end.

**Architecture:** Plain PHP 8.1+ (no framework, no build step, no Node.js) with PDO/MySQL, native PHP sessions for auth, hand-written CSS/JS — deployable to shared/cPanel hosting via plain FTP. See `docs/superpowers/specs/2026-07-06-dnzgroup-real-estate-design.md` for the full product design.

**Tech Stack:** PHP 8.1+, MySQL 8 (utf8mb4 / utf8mb4_turkish_ci), PDO, native sessions, hand-written CSS/JS. No Composer/Node required at deploy time.

## Global Constraints

- All UI text, error messages, and comments-facing-users are Turkish; all files UTF-8. (Spec §2)
- Turkish characters (ç, ğ, ı, İ, ö, ş, ü) must render correctly everywhere. (Spec §2)
- Currency shown in `tr-TR` format with ₺; dates in Turkish format; timezone `Europe/Istanbul`. (Spec §2)
- No framework, no build step, no Node.js — deploy target is FTP-only shared hosting (user confirmed no SSH access). (Design §2)
- All SQL access via PDO prepared statements — never concatenate request input into a query string. (Design §4)
- Passwords only ever stored via `password_hash()` / verified via `password_verify()` — never plaintext, never reversible encryption. (Spec §9, Design §4)
- Every form submission is CSRF-protected. (Spec §9)
- The admin panel (built in a later plan) must live outside the main site navigation and be protected by real session+role checks, not just an obscure URL. (Spec §11)
- Real secrets (DB, SMTP, admin password) live only in `.env`, which is gitignored; `.env.example` documents required keys with no real values. (Spec §20)
- Target PHP 8.1+ syntax for broad shared-hosting compatibility (local dev uses the WAMP-installed `php8.2.29`).

---

## Task 1: Archive Gündoğdu, reset the worktree, lay the new project skeleton

**Files:**
- Delete: `bakim-bilgileri.php`, `galeri.php`, `hakkimizda.php`, `hizmetler.php`, `iletisim.php`, `index.php`, `robots.txt`, `sitemap.xml`, `.htaccess`, `README.md`, `AGENTS.md`, `assets/` (entire tree), `includes/` (entire tree), `docs/superpowers/plans/2026-07-04-gundogdu-tesisat-website.md`, `docs/superpowers/specs/2026-07-04-gundogdu-tesisat-website-design.md`
- Create: `AGENTS.md`, `README.md`, `.gitignore` (rewrite), `.env.example`, `uploads/properties/.gitkeep`

**Interfaces:**
- Consumes: nothing (first task)
- Produces: clean repo root ready for Task 2's files; `.env.example` keys (`APP_ENV`, `APP_URL`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `SMTP_HOST`, `SMTP_PORT`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `SMTP_FROM_EMAIL`, `SMTP_FROM_NAME`, `INQUIRY_NOTIFICATION_EMAIL`, `ADMIN_EMAIL`, `ADMIN_INITIAL_PASSWORD`) that every later task's `config.php` reads from.

- [ ] **Step 1: Push the current branch to a permanent archive branch**

Run: `git push origin claude/fervent-dewdney-fac071:archive/gundogdu-tesisat`
Expected: `* [new branch] claude/fervent-dewdney-fac071 -> archive/gundogdu-tesisat`

- [ ] **Step 2: Verify the archive branch exists on the remote**

Run: `git ls-remote --heads origin archive/gundogdu-tesisat`
Expected: one line showing a commit SHA followed by `refs/heads/archive/gundogdu-tesisat` (should match `git rev-parse HEAD`)

- [ ] **Step 3: Remove the Gündoğdu site files and old spec/plan docs**

```bash
git rm -r bakim-bilgileri.php galeri.php hakkimizda.php hizmetler.php iletisim.php index.php \
  robots.txt sitemap.xml .htaccess README.md AGENTS.md assets includes \
  docs/superpowers/plans/2026-07-04-gundogdu-tesisat-website.md \
  docs/superpowers/specs/2026-07-04-gundogdu-tesisat-website-design.md
```

Expected: output lists each path as removed (`rm 'assets/css/style.css'`, etc.)

- [ ] **Step 4: Create the new `.gitignore`**

```
.DS_Store
Thumbs.db
*.log
.gstack/
.env
/uploads/properties/*
!/uploads/properties/.gitkeep
```

- [ ] **Step 5: Create `uploads/properties/.gitkeep`**

Empty file at `uploads/properties/.gitkeep` (so the directory is tracked even though its contents are gitignored).

- [ ] **Step 6: Create `.env.example`**

```
APP_ENV=local
APP_URL=http://localhost:8000

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dnzgroup
DB_USERNAME=root
DB_PASSWORD=

SMTP_HOST=
SMTP_PORT=587
SMTP_USERNAME=
SMTP_PASSWORD=
SMTP_FROM_EMAIL=noreply@dnzgroup.com
SMTP_FROM_NAME=DNZGROUP

INQUIRY_NOTIFICATION_EMAIL=t.can.kso@gmail.com

ADMIN_EMAIL=admin@dnzgroup.com
ADMIN_INITIAL_PASSWORD=
```

- [ ] **Step 7: Create the new `AGENTS.md`**

```markdown
# DNZGROUP Gayrimenkul Platformu — Website

Plain PHP + MySQL (PDO) + hand-written HTML/CSS/JS. No build step, no Node.js, no framework —
deploys via plain FTP to shared/cPanel hosting.

- Shared layout lives in `includes/header.php` and `includes/footer.php`, wired together via
  `includes/bootstrap.php`.
- Database access goes only through `db()` in `includes/db.php` (PDO, prepared statements only —
  never concatenate user input into SQL).
- Auth/session helpers live in `includes/auth.php` (`currentUser()`, `requireAuth()`,
  `currentAdmin()`, `requireAdmin()`, `hashPassword()`, `verifyPassword()`). Security helpers
  (CSRF, escaping, login rate limiting) live in `includes/security.php`.
- Formatting/DB-driven settings helpers live in `includes/functions.php` (`slugify()`,
  `formatPriceTRY()`, `formatDateTR()`, `siteSetting()`).
- Icons are inline SVGs via `includes/icons.php`'s `icon()` helper.
- Styling is hand-written in `assets/css/style.css` (no preprocessor). JavaScript is hand-written
  in `assets/js/main.js` (no bundler).
- The admin panel lives under `/yonetim-paneli/` and is never linked from public navigation. Every
  file in that directory must start with `requireAdmin()`.
- The one SMTP dependency (PHPMailer) is vendored directly under `vendor/phpmailer/` — no Composer
  needed at deploy time.
- Secrets (DB credentials, SMTP credentials) live only in `.env` (gitignored) — never hardcode
  them. `.env.example` documents required keys.
- To run locally: start WAMP (MySQL service must be running), then run
  `"C:\wamp64\bin\php\php8.2.29\php.exe" -S localhost:8000` from the project root.
- To run tests: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php` (requires the `dnzgroup_test`
  database — see README.md).
```

- [ ] **Step 8: Create the new `README.md`**

```markdown
# DNZGROUP Gayrimenkul Platformu

Satılık ve kiralık gayrimenkul ilanlarının yayınlandığı, üyelik ve yönetim paneli olan, gerçek
backend'e sahip bir emlak platformu. Düz PHP + MySQL ile yazılmıştır, build adımı gerektirmez.

## Gereksinimler

- PHP 8.1 veya üzeri (`pdo_mysql`, `gd`, `intl`, `openssl` eklentileri açık olmalı)
- MySQL 8 veya MariaDB 10.6+

## Kurulum (yerel geliştirme — WAMP)

1. WAMP'i başlatın (MySQL servisi çalışır durumda olmalı).
2. Veritabanlarını oluşturun:
   ```
   "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS dnzgroup CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;"
   "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS dnzgroup_test CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;"
   "C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root dnzgroup < database/schema.sql
   ```
3. `.env.example` dosyasını `.env` olarak kopyalayın; yerel varsayılanlar WAMP ile doğrudan çalışır.
4. Sunucuyu başlatın:
   ```
   "C:\wamp64\bin\php\php8.2.29\php.exe" -S localhost:8000
   ```
5. Tarayıcıda `http://localhost:8000` adresini açın.

## Testleri çalıştırma

```
"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php
```

## Canlıya alma (FTP / paylaşımlı hosting)

1. Tüm proje dosyalarını (`vendor/` dahil) FTP ile hosting'e yükleyin.
2. Hosting kontrol panelinden bir MySQL veritabanı oluşturun, `database/schema.sql` dosyasını içe
   aktarın.
3. `.env.example` dosyasını `.env` olarak kopyalayıp gerçek veritabanı ve SMTP bilgilerinizi girin.
4. `uploads/` klasörünün yazma izinlerinin (755/775) doğru ayarlandığından emin olun.
```

- [ ] **Step 9: Verify the working tree matches expectations**

Run: `git status --short`
Expected: only the new files show as staged/untracked (`AGENTS.md`, `README.md`, `.gitignore`,
`.env.example`, `uploads/properties/.gitkeep`) and the deleted Gündoğdu files show as staged
deletions. No `index.php`, `assets/`, or `includes/` should remain.

- [ ] **Step 10: Commit**

```bash
git add -A
git commit -m "$(cat <<'EOF'
chore: archive Gündoğdu site, reset repo for DNZGROUP real estate platform

Gündoğdu Tesisat work is preserved on archive/gundogdu-tesisat.
EOF
)"
```

---

## Task 2: Database schema, PDO connection layer, and the test harness

**Files:**
- Create: `database/schema.sql`
- Create: `includes/config.php`
- Create: `includes/db.php`
- Create: `tests/bootstrap.php`
- Create: `tests/run.php`
- Create: `tests/cases/DatabaseTest.php`

**Interfaces:**
- Consumes: `.env.example` keys from Task 1 (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `APP_ENV`, `APP_URL`, `INQUIRY_NOTIFICATION_EMAIL`)
- Produces: `env(string $key, ?string $default = null): ?string`, constants `APP_ENV`, `APP_URL`, `ADMIN_NOTIFICATION_EMAIL`; `db(): PDO` (cached singleton); test globals `assertTrue(bool $condition, string $message = ...): void`, `assertSame($expected, $actual, string $message = ''): void`, `resetTestDatabase(): void`. All later tasks' `includes/*.php` files use `db()` and the `assert*` test helpers.

- [ ] **Step 1: Write the test harness and first test (will fail — nothing exists yet)**

Create `tests/bootstrap.php`:

```php
<?php
declare(strict_types=1);

putenv('APP_ENV=testing');
putenv('DB_DATABASE=' . (getenv('TEST_DB_DATABASE') ?: 'dnzgroup_test'));

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

function assertTrue(bool $condition, string $message = 'Beklenen true, false geldi'): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function assertSame($expected, $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message !== '' ? $message : sprintf(
            'Beklenen %s, gelen %s',
            var_export($expected, true),
            var_export($actual, true)
        ));
    }
}

function resetTestDatabase(): void
{
    $pdo = db();
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `{$table}`");
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');

    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    foreach (array_filter(array_map('trim', explode(';', $schema))) as $statement) {
        $pdo->exec($statement);
    }
}
```

Create `tests/run.php`:

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$testFiles = glob(__DIR__ . '/cases/*.php');
sort($testFiles);

$passed = 0;
$failed = 0;

foreach ($testFiles as $file) {
    $cases = require $file;
    foreach ($cases as $name => $callback) {
        resetTestDatabase();
        try {
            $callback();
            $passed++;
            echo "OK   {$name}\n";
        } catch (Throwable $e) {
            $failed++;
            echo "FAIL {$name}: {$e->getMessage()}\n";
        }
    }
}

echo "\n{$passed} basarili, {$failed} basarisiz.\n";

if ($failed > 0) {
    exit(1);
}
```

Create `tests/cases/DatabaseTest.php`:

```php
<?php
declare(strict_types=1);

return [
    'db() calisan bir PDO baglantisi donduruyor' => function (): void {
        assertTrue(db() instanceof PDO, 'db() bir PDO nesnesi dondurmeli');
    },
    'sema rolleri dogru seed ediyor' => function (): void {
        $roles = db()->query('SELECT `key` FROM roles ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
        assertSame(['member', 'editor', 'admin'], $roles);
    },
    'site_settings varsayilan degerleri seed ediyor' => function (): void {
        $stmt = db()->prepare('SELECT `value` FROM site_settings WHERE `key` = :key');
        $stmt->execute(['key' => 'contact_email']);
        assertSame('info@dnzgroup.com', $stmt->fetchColumn());
    },
    'db oturumu Istanbul saat dilimine ayarlaniyor' => function (): void {
        assertSame('+03:00', db()->query('SELECT @@session.time_zone')->fetchColumn());
    },
];
```

- [ ] **Step 2: Run it to confirm it fails**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: a fatal error, e.g. `Failed opening required '.../includes/config.php'` — because `config.php`/`db.php`/`database/schema.sql` don't exist yet.

- [ ] **Step 3: Create `database/schema.sql`**

```sql
-- DNZGROUP Gayrimenkul Platformu - Veritabani Semasi
SET NAMES utf8mb4;

CREATE TABLE roles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(30) NOT NULL UNIQUE,
    label VARCHAR(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id INT UNSIGNED NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(20) NULL,
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('active','pending','blocked') NOT NULL DEFAULT 'pending',
    email_verified_at DATETIME NULL,
    deletion_requested_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE user_sessions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL,
    ip VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    CONSTRAINT fk_user_sessions_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_user_sessions_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE password_reset_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_password_reset_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_password_reset_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE email_verification_tokens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_email_verification_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_email_verification_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE login_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    email VARCHAR(190) NOT NULL,
    attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_attempts_lookup (ip, email, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE cities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE districts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    city_id INT UNSIGNED NOT NULL,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    CONSTRAINT fk_districts_city FOREIGN KEY (city_id) REFERENCES cities (id) ON DELETE RESTRICT,
    UNIQUE KEY uq_district_city_slug (city_id, slug),
    INDEX idx_districts_city (city_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE neighborhoods (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    district_id INT UNSIGNED NOT NULL,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    CONSTRAINT fk_neighborhoods_district FOREIGN KEY (district_id) REFERENCES districts (id) ON DELETE RESTRICT,
    UNIQUE KEY uq_neighborhood_district_slug (district_id, slug),
    INDEX idx_neighborhoods_district (district_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE agents (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    title VARCHAR(120) NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(190) NULL,
    photo_path VARCHAR(255) NULL,
    bio TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE properties (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT NULL,
    listing_type ENUM('satilik','kiralik') NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    price DECIMAL(14,2) NOT NULL,
    room_count VARCHAR(10) NULL,
    gross_sqm SMALLINT UNSIGNED NULL,
    net_sqm SMALLINT UNSIGNED NULL,
    building_age SMALLINT UNSIGNED NULL,
    floor_no VARCHAR(10) NULL,
    total_floors SMALLINT UNSIGNED NULL,
    heating_type VARCHAR(60) NULL,
    furnished TINYINT(1) NOT NULL DEFAULT 0,
    deed_status VARCHAR(60) NULL,
    credit_eligible TINYINT(1) NOT NULL DEFAULT 0,
    exchange_available TINYINT(1) NOT NULL DEFAULT 0,
    usage_status VARCHAR(60) NULL,
    dues_amount DECIMAL(10,2) NULL,
    facade VARCHAR(60) NULL,
    has_parking TINYINT(1) NOT NULL DEFAULT 0,
    has_elevator TINYINT(1) NOT NULL DEFAULT 0,
    has_balcony TINYINT(1) NOT NULL DEFAULT 0,
    in_complex TINYINT(1) NOT NULL DEFAULT 0,
    city_id INT UNSIGNED NOT NULL,
    district_id INT UNSIGNED NOT NULL,
    neighborhood_id INT UNSIGNED NULL,
    address_detail VARCHAR(255) NULL,
    lat DECIMAL(10,7) NULL,
    lng DECIMAL(10,7) NULL,
    agent_id INT UNSIGNED NULL,
    status ENUM('draft','published','unpublished') NOT NULL DEFAULT 'draft',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    view_count INT UNSIGNED NOT NULL DEFAULT 0,
    seo_title VARCHAR(200) NULL,
    seo_description VARCHAR(300) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_properties_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE RESTRICT,
    CONSTRAINT fk_properties_city FOREIGN KEY (city_id) REFERENCES cities (id) ON DELETE RESTRICT,
    CONSTRAINT fk_properties_district FOREIGN KEY (district_id) REFERENCES districts (id) ON DELETE RESTRICT,
    CONSTRAINT fk_properties_neighborhood FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods (id) ON DELETE SET NULL,
    CONSTRAINT fk_properties_agent FOREIGN KEY (agent_id) REFERENCES agents (id) ON DELETE SET NULL,
    INDEX idx_properties_search (listing_type, status, city_id, district_id, category_id, price),
    INDEX idx_properties_featured (is_featured, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE property_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id INT UNSIGNED NOT NULL,
    path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(200) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_cover TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_property_images_property FOREIGN KEY (property_id) REFERENCES properties (id) ON DELETE CASCADE,
    INDEX idx_property_images_property (property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE features (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE property_feature (
    property_id INT UNSIGNED NOT NULL,
    feature_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (property_id, feature_id),
    CONSTRAINT fk_property_feature_property FOREIGN KEY (property_id) REFERENCES properties (id) ON DELETE CASCADE,
    CONSTRAINT fk_property_feature_feature FOREIGN KEY (feature_id) REFERENCES features (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE favorites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    property_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_favorites_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_favorites_property FOREIGN KEY (property_id) REFERENCES properties (id) ON DELETE CASCADE,
    UNIQUE KEY uq_favorites_user_property (user_id, property_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE inquiries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    property_id INT UNSIGNED NULL,
    user_id INT UNSIGNED NULL,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(190) NOT NULL,
    message TEXT NOT NULL,
    kvkk_consent TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_inquiries_property FOREIGN KEY (property_id) REFERENCES properties (id) ON DELETE SET NULL,
    CONSTRAINT fk_inquiries_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL,
    INDEX idx_inquiries_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(190) NOT NULL,
    subject VARCHAR(200) NULL,
    message TEXT NOT NULL,
    status ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_messages_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE newsletter_subscribers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    kvkk_consent TINYINT(1) NOT NULL DEFAULT 0,
    subscribed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE hero_slides (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image_path VARCHAR(255) NOT NULL,
    title VARCHAR(200) NOT NULL,
    subtitle VARCHAR(300) NULL,
    button_text VARCHAR(60) NULL,
    button_link VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE site_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    `value` TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE audit_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_user_id INT UNSIGNED NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(60) NOT NULL,
    entity_id INT UNSIGNED NULL,
    meta_json JSON NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_logs_admin FOREIGN KEY (admin_user_id) REFERENCES users (id) ON DELETE SET NULL,
    INDEX idx_audit_logs_entity (entity_type, entity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO roles (`key`, label) VALUES
('member', 'Üye'),
('editor', 'Editör'),
('admin', 'Yönetici');

INSERT INTO site_settings (`key`, `value`) VALUES
('contact_phone', '+90 212 000 00 00'),
('contact_email', 'info@dnzgroup.com'),
('contact_address', 'Levent, İstanbul'),
('social_instagram', ''),
('social_facebook', ''),
('social_linkedin', ''),
('social_youtube', ''),
('social_whatsapp', '');
```

- [ ] **Step 4: Create `includes/config.php`**

```php
<?php
declare(strict_types=1);

function loadEnv(string $path): void
{
    if (!is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        [$name, $value] = array_pad(explode('=', $line, 2), 2, '');
        $name = trim($name);
        $value = trim(trim($value), "\"'");
        if ($name !== '' && getenv($name) === false) {
            putenv("{$name}={$value}");
            $_ENV[$name] = $value;
        }
    }
}

loadEnv(__DIR__ . '/../.env');

function env(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}

date_default_timezone_set('Europe/Istanbul');

define('APP_ENV', env('APP_ENV', 'production'));
define('APP_URL', rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'));
define('ADMIN_NOTIFICATION_EMAIL', env('INQUIRY_NOTIFICATION_EMAIL', 't.can.kso@gmail.com'));

if (APP_ENV === 'local') {
    ini_set('display_errors', '1');
} else {
    ini_set('display_errors', '0');
}
error_reporting(E_ALL);

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => APP_ENV !== 'local',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
```

- [ ] **Step 5: Create `includes/db.php`**

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host = env('DB_HOST', '127.0.0.1');
        $port = env('DB_PORT', '3306');
        $name = env('DB_DATABASE', 'dnzgroup');
        $user = env('DB_USERNAME', 'root');
        $pass = env('DB_PASSWORD', '');

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

        $pdo = new PDO((string) $dsn, (string) $user, (string) $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET time_zone = '+03:00'");
    }

    return $pdo;
}
```

This pins every DB session to Istanbul time regardless of the database server's own OS timezone
(which may be UTC on shared hosting), so `NOW()`/`CURRENT_TIMESTAMP` always agree with PHP's
`date_default_timezone_set('Europe/Istanbul')` in `config.php`.

- [ ] **Step 6: Create the local dev and test MySQL databases, import the schema**

Run (requires WAMP's MySQL service running — start it from the WAMP tray icon first):

```
"C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS dnzgroup CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;"
"C:\wamp64\bin\mysql\mysql8.4.7\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS dnzgroup_test CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;"
```

Expected: no output (success). Copy `.env.example` to `.env` in the project root (defaults already match this local setup).

- [ ] **Step 7: Run the tests again to verify they pass**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected:
```
OK   db() calisan bir PDO baglantisi donduruyor
OK   sema rolleri dogru seed ediyor
OK   site_settings varsayilan degerleri seed ediyor
OK   db oturumu Istanbul saat dilimine ayarlaniyor

4 basarili, 0 basarisiz.
```

- [ ] **Step 8: Commit**

```bash
git add database/schema.sql includes/config.php includes/db.php tests/bootstrap.php tests/run.php tests/cases/DatabaseTest.php .env.example
git commit -m "feat: add MySQL schema, PDO connection layer, and test harness"
```

---

## Task 3: Security helpers (CSRF, escaping, login rate limiting)

**Files:**
- Create: `includes/security.php`
- Create: `tests/cases/SecurityTest.php`

**Interfaces:**
- Consumes: `db()` from Task 2
- Produces: `e(?string $value): string`, `csrfToken(): string`, `csrfField(): string`, `verifyCsrf(?string $token): bool`, `tooManyLoginAttempts(string $ip, string $email, int $maxAttempts = 5, int $windowMinutes = 15): bool`, `recordLoginAttempt(string $ip, string $email): void`, `clearLoginAttempts(string $ip, string $email): void`. Used by `includes/auth.php` (Task 4) and every form page in later plans.

- [ ] **Step 1: Write the failing test**

Create `tests/cases/SecurityTest.php`:

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/security.php';

return [
    'csrf token uretilip dogrulanabiliyor' => function (): void {
        $_SESSION = [];
        $token = csrfToken();
        assertTrue(strlen($token) === 64, 'Token 64 karakter olmali');
        assertTrue(verifyCsrf($token), 'Uretilen token dogrulanmali');
        assertTrue(!verifyCsrf('yanlis-token'), 'Yanlis token reddedilmeli');
        assertTrue(!verifyCsrf(null), 'Bos token reddedilmeli');
    },
    'e() ozel karakterleri kaciyor' => function (): void {
        assertSame('&lt;script&gt;', e('<script>'));
    },
    'brute force rate limiting calisiyor' => function (): void {
        for ($i = 0; $i < 5; $i++) {
            recordLoginAttempt('127.0.0.1', 'test@dnzgroup.com');
        }
        assertTrue(tooManyLoginAttempts('127.0.0.1', 'test@dnzgroup.com'), '5 basarisiz denemeden sonra kilitlenmeli');
        clearLoginAttempts('127.0.0.1', 'test@dnzgroup.com');
        assertTrue(!tooManyLoginAttempts('127.0.0.1', 'test@dnzgroup.com'), 'Temizlendikten sonra kilit kalkmali');
    },
];
```

- [ ] **Step 2: Run it to confirm it fails**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: `Failed opening required '.../includes/security.php'` fatal error.

- [ ] **Step 3: Create `includes/security.php`**

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

function tooManyLoginAttempts(string $ip, string $email, int $maxAttempts = 5, int $windowMinutes = 15): bool
{
    $stmt = db()->prepare(
        "SELECT COUNT(*) FROM login_attempts
         WHERE (ip = :ip OR email = :email) AND attempted_at > (NOW() - INTERVAL {$windowMinutes} MINUTE)"
    );
    $stmt->execute(['ip' => $ip, 'email' => $email]);

    return (int) $stmt->fetchColumn() >= $maxAttempts;
}

function recordLoginAttempt(string $ip, string $email): void
{
    $stmt = db()->prepare('INSERT INTO login_attempts (ip, email, attempted_at) VALUES (:ip, :email, NOW())');
    $stmt->execute(['ip' => $ip, 'email' => $email]);
}

function clearLoginAttempts(string $ip, string $email): void
{
    $stmt = db()->prepare('DELETE FROM login_attempts WHERE ip = :ip OR email = :email');
    $stmt->execute(['ip' => $ip, 'email' => $email]);
}
```

- [ ] **Step 4: Run the tests again to verify they pass**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: all previous tests plus the 3 new `SecurityTest` cases show `OK`, ending with
`7 basarili, 0 basarisiz.`

- [ ] **Step 5: Commit**

```bash
git add includes/security.php tests/cases/SecurityTest.php
git commit -m "feat: add CSRF, escaping, and login rate-limiting helpers"
```

---

## Task 4: Auth helpers (password hashing, session/user lookup)

**Files:**
- Create: `includes/auth.php`
- Create: `tests/cases/AuthTest.php`

**Interfaces:**
- Consumes: `db()` (Task 2), `includes/security.php` (Task 3, transitively required)
- Produces: `hashPassword(string $plain): string`, `verifyPassword(string $plain, string $hash): bool`, `currentUser(): ?array`, `requireAuth(): array`, `currentAdmin(): ?array`, `requireAdmin(): array`. Every membership and admin page in later plans calls these.

- [ ] **Step 1: Write the failing test**

Create `tests/cases/AuthTest.php`:

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';

return [
    'sifre hashleme ve dogrulama calisiyor' => function (): void {
        $hash = hashPassword('GucluSifre123!');
        assertTrue($hash !== 'GucluSifre123!', 'Hash duz metin olmamali');
        assertTrue(verifyPassword('GucluSifre123!', $hash), 'Dogru sifre kabul edilmeli');
        assertTrue(!verifyPassword('YanlisSifre', $hash), 'Yanlis sifre reddedilmeli');
    },
    'currentUser oturum yoksa null donuyor' => function (): void {
        $_SESSION = [];
        assertTrue(currentUser() === null, 'Oturum yokken null donmeli');
    },
    'currentUser gecerli oturumda kullaniciyi getiriyor' => function (): void {
        $stmt = db()->prepare(
            'INSERT INTO users (role_id, name, email, password_hash, status) VALUES (1, :name, :email, :hash, "active")'
        );
        $stmt->execute([
            'name' => 'Test Kullanici',
            'email' => 'kullanici@dnzgroup.com',
            'hash' => hashPassword('Sifre123!'),
        ]);

        $_SESSION = ['user_id' => (int) db()->lastInsertId()];
        $user = currentUser();

        assertTrue($user !== null, 'Kullanici bulunmali');
        assertSame('kullanici@dnzgroup.com', $user['email']);
    },
    'currentAdmin sadece admin/editor rolunu kabul ediyor' => function (): void {
        $stmt = db()->prepare(
            'INSERT INTO users (role_id, name, email, password_hash, status) VALUES (1, :name, :email, :hash, "active")'
        );
        $stmt->execute([
            'name' => 'Sade Uye',
            'email' => 'uye@dnzgroup.com',
            'hash' => hashPassword('Sifre123!'),
        ]);
        $_SESSION = ['admin_id' => (int) db()->lastInsertId()];
        assertTrue(currentAdmin() === null, 'Sadece member rolundeki kullanici admin olarak kabul edilmemeli');

        $stmt = db()->prepare(
            'INSERT INTO users (role_id, name, email, password_hash, status) VALUES (3, :name, :email, :hash, "active")'
        );
        $stmt->execute([
            'name' => 'Admin Kullanici',
            'email' => 'admin2@dnzgroup.com',
            'hash' => hashPassword('Sifre123!'),
        ]);
        $_SESSION = ['admin_id' => (int) db()->lastInsertId()];
        assertTrue(currentAdmin() !== null, 'Admin rolundeki kullanici kabul edilmeli');
    },
];
```

- [ ] **Step 2: Run it to confirm it fails**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: `Failed opening required '.../includes/auth.php'` fatal error.

- [ ] **Step 3: Create `includes/auth.php`**

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

function hashPassword(string $plain): string
{
    return password_hash($plain, PASSWORD_DEFAULT);
}

function verifyPassword(string $plain, string $hash): bool
{
    return password_verify($plain, $hash);
}

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function requireAuth(): array
{
    $user = currentUser();
    if (!$user) {
        header('Location: /giris.php');
        exit;
    }

    return $user;
}

function currentAdmin(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }

    $stmt = db()->prepare(
        "SELECT u.*, r.key AS role_key FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.id = :id AND r.key IN ('admin', 'editor') LIMIT 1"
    );
    $stmt->execute(['id' => $_SESSION['admin_id']]);
    $admin = $stmt->fetch();

    return $admin ?: null;
}

function requireAdmin(): array
{
    $admin = currentAdmin();
    if (!$admin) {
        header('Location: /yonetim-paneli/giris.php');
        exit;
    }

    return $admin;
}
```

- [ ] **Step 4: Run the tests again to verify they pass**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: all previous tests plus the 4 new `AuthTest` cases show `OK`, ending with
`11 basarili, 0 basarisiz.`

- [ ] **Step 5: Commit**

```bash
git add includes/auth.php tests/cases/AuthTest.php
git commit -m "feat: add password hashing and user/admin session helpers"
```

---

## Task 5: Formatting and settings helpers

**Files:**
- Create: `includes/functions.php`
- Create: `tests/cases/FunctionsTest.php`

**Interfaces:**
- Consumes: `db()` (Task 2)
- Produces: `slugify(string $text): string`, `formatPriceTRY(float $amount): string`, `formatDateTR(string $datetime): string`, `siteSetting(string $key, string $default = ''): string`. Used by the property/admin CRUD and homepage/footer in later plans.

- [ ] **Step 1: Write the failing test**

Create `tests/cases/FunctionsTest.php`:

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';

return [
    'slugify turkce karakterleri donusturuyor' => function (): void {
        assertSame('bogazici-manzarali-3-1-daire', slugify('Boğaziçi Manzaralı 3+1 Daire'));
    },
    'formatPriceTRY bin ayiricili turkce format donduruyor' => function (): void {
        $formatted = formatPriceTRY(1250000.0);
        assertTrue(str_contains($formatted, '1.250.000'), "Beklenen bin ayirici bulunamadi: {$formatted}");
    },
    'formatDateTR turkce ay adiyla donduruyor' => function (): void {
        assertSame('6 Temmuz 2026', formatDateTR('2026-07-06 10:00:00'));
    },
    'siteSetting veritabanindaki degeri donduruyor' => function (): void {
        assertSame('info@dnzgroup.com', siteSetting('contact_email', 'yok@ornek.com'));
    },
    'siteSetting olmayan anahtar icin varsayilani donduruyor' => function (): void {
        assertSame('varsayilan', siteSetting('olmayan_anahtar', 'varsayilan'));
    },
];
```

- [ ] **Step 2: Run it to confirm it fails**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: `Failed opening required '.../includes/functions.php'` fatal error.

- [ ] **Step 3: Create `includes/functions.php`**

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function slugify(string $text): string
{
    $map = [
        'ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g', 'ı' => 'i', 'I' => 'i',
        'İ' => 'i', 'ö' => 'o', 'Ö' => 'o', 'ş' => 's', 'Ş' => 's', 'ü' => 'u', 'Ü' => 'u',
    ];
    $text = strtr($text, $map);
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

    return trim($text, '-');
}

function formatPriceTRY(float $amount): string
{
    if (class_exists('NumberFormatter')) {
        $formatter = new NumberFormatter('tr-TR', NumberFormatter::CURRENCY);
        $result = $formatter->formatCurrency($amount, 'TRY');
        if ($result !== false) {
            return $result;
        }
    }

    return number_format($amount, 0, ',', '.') . ' TL';
}

function formatDateTR(string $datetime): string
{
    static $months = [
        1 => 'Ocak', 2 => 'Şubat', 3 => 'Mart', 4 => 'Nisan', 5 => 'Mayıs', 6 => 'Haziran',
        7 => 'Temmuz', 8 => 'Ağustos', 9 => 'Eylül', 10 => 'Ekim', 11 => 'Kasım', 12 => 'Aralık',
    ];

    $date = new DateTime($datetime, new DateTimeZone('Europe/Istanbul'));

    return sprintf('%d %s %d', (int) $date->format('j'), $months[(int) $date->format('n')], (int) $date->format('Y'));
}

function siteSetting(string $key, string $default = ''): string
{
    static $cache = null;

    if ($cache === null) {
        $cache = [];
        foreach (db()->query('SELECT `key`, `value` FROM site_settings')->fetchAll() as $row) {
            $cache[$row['key']] = $row['value'];
        }
    }

    return $cache[$key] ?? $default;
}
```

- [ ] **Step 4: Run the tests again to verify they pass**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: all previous tests plus the 5 new `FunctionsTest` cases show `OK`, ending with
`16 basarili, 0 basarisiz.`

- [ ] **Step 5: Commit**

```bash
git add includes/functions.php tests/cases/FunctionsTest.php
git commit -m "feat: add slug, tr-TR formatting, and site-setting helpers"
```

---

## Task 6: Icons, base layout, and a DB-driven homepage skeleton

**Files:**
- Create: `includes/icons.php`
- Create: `includes/bootstrap.php`
- Create: `includes/header.php`
- Create: `includes/footer.php`
- Create: `assets/css/style.css`
- Create: `assets/js/main.js`
- Create: `index.php`

**Interfaces:**
- Consumes: `e()` (Task 3), `siteSetting()` (Task 5), `includes/config.php` + `includes/db.php` + `includes/security.php` + `includes/auth.php` + `includes/functions.php` (Tasks 2-5)
- Produces: `icon(string $name): string`; `includes/bootstrap.php` (the single include every future page uses: `require_once __DIR__ . '/includes/bootstrap.php';`); the `$pageTitle`/`$pageDescription` convention consumed by `includes/header.php`. This task has no new testable business logic — verified manually via the dev server (see Step 6).

- [ ] **Step 1: Create `includes/icons.php`**

```php
<?php
declare(strict_types=1);

function icon(string $name): string
{
    $icons = [
        'menu' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
        'x' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
        'phone' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 16.982 15H19a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 3a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v2.018a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/></svg>',
        'mail' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'map-pin' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>',
    ];

    return $icons[$name] ?? '';
}

function whatsapp_icon(): string
{
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="20" height="20" aria-hidden="true"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.39 1.26 4.81L2 22l5.41-1.42a9.9 9.9 0 0 0 4.63 1.18h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.87 9.87 0 0 0 12.04 2zm5.79 14.13c-.24.68-1.4 1.32-1.93 1.4-.5.08-1.12.11-1.81-.11-.42-.13-.95-.31-1.64-.61-2.88-1.24-4.76-4.13-4.9-4.32-.14-.19-1.17-1.56-1.17-2.98 0-1.41.74-2.11 1-2.4.26-.29.57-.36.76-.36.19 0 .38 0 .55.01.18.01.41-.07.64.49.24.58.81 2 .88 2.15.07.15.12.32.02.51-.09.19-.14.31-.28.48-.14.17-.3.37-.42.5-.14.15-.29.31-.13.6.17.29.75 1.24 1.61 2.01 1.11.99 2.04 1.3 2.33 1.44.29.14.46.12.63-.07.17-.19.72-.84.91-1.13.19-.29.38-.24.64-.14.26.1 1.64.78 1.92.92.28.14.47.21.54.33.07.12.07.68-.17 1.36z"/></svg>';
}
```

- [ ] **Step 2: Create `includes/bootstrap.php`**

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/icons.php';
```

- [ ] **Step 3: Create `assets/css/style.css`**

```css
:root {
  --color-navy: #10233F;
  --color-blue: #1F6FA9;
  --color-green: #2D8B7F;
  --color-gold: #B98B45;
  --color-bg: #F6F8FB;
  --color-text: #132238;
  --color-border: #DFE6EE;
  --color-white: #FFFFFF;
  --radius-card: 8px;
  --font-sans: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
}

* { box-sizing: border-box; }

html { scroll-behavior: smooth; }

body {
  margin: 0;
  font-family: var(--font-sans);
  color: var(--color-text);
  background: var(--color-bg);
  line-height: 1.5;
}

a { color: inherit; text-decoration: none; }

img { max-width: 100%; display: block; }

.container {
  width: 100%;
  max-width: 1200px;
  margin-inline: auto;
  padding-inline: 20px;
}

.site-header {
  background: var(--color-white);
  border-bottom: 1px solid var(--color-border);
  position: sticky;
  top: 0;
  z-index: 50;
}

.site-header__inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-block: 16px;
  position: relative;
}

.site-logo {
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--color-navy);
}

.site-logo span { color: var(--color-gold); }

.main-nav {
  display: flex;
  gap: 24px;
  list-style: none;
  margin: 0;
  padding: 0;
}

.main-nav a {
  font-size: 0.95rem;
  font-weight: 500;
  color: var(--color-text);
}

.main-nav a:hover,
.main-nav a:focus-visible { color: var(--color-blue); }

.nav-toggle {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
  color: var(--color-navy);
}

@media (max-width: 860px) {
  .main-nav {
    display: none;
  }
  .main-nav.is-open {
    display: flex;
    flex-direction: column;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--color-white);
    padding: 16px 20px;
    border-bottom: 1px solid var(--color-border);
    gap: 12px;
  }
  .nav-toggle { display: inline-flex; }
}

.hero-placeholder {
  padding-block: 64px;
  text-align: center;
}

.hero-placeholder h1 {
  color: var(--color-navy);
  font-size: 2rem;
}

.card-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 16px;
  padding-block: 32px;
}

.category-card {
  background: var(--color-white);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-card);
  padding: 20px;
  text-align: center;
  font-weight: 600;
  color: var(--color-navy);
}

.site-footer {
  background: var(--color-navy);
  color: var(--color-white);
  padding-block: 48px 24px;
  margin-top: 64px;
}

.site-footer a { color: var(--color-white); }
.site-footer a:hover { color: var(--color-gold); }

.site-footer p {
  display: flex;
  align-items: center;
  gap: 8px;
}

:focus-visible {
  outline: 2px solid var(--color-blue);
  outline-offset: 2px;
}
```

- [ ] **Step 4: Create `assets/js/main.js`**

```js
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-main-nav]');

  if (!toggle || !nav) {
    return;
  }

  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });
});
```

- [ ] **Step 5: Create `includes/header.php`, `includes/footer.php`, and `index.php`**

Create `includes/header.php`:

```php
<?php
/** @var string|null $pageTitle */
/** @var string|null $pageDescription */

$pageTitle = $pageTitle ?? 'DNZGROUP Gayrimenkul Danışmanlığı';
$pageDescription = $pageDescription ?? 'DNZGROUP ile satılık ve kiralık gayrimenkul ilanlarını keşfedin.';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container site-header__inner">
    <a href="/index.php" class="site-logo">DNZ<span>GROUP</span></a>
    <nav class="main-nav" data-main-nav>
      <a href="/index.php">Ana Sayfa</a>
      <a href="/ilan-ara.php">İlan Ara</a>
      <a href="/kurumsal.php">Kurumsal</a>
      <a href="/iletisim.php">İletişim</a>
      <a href="/giris.php">Üye Girişi</a>
    </nav>
    <button type="button" class="nav-toggle" data-nav-toggle aria-label="Menüyü aç" aria-expanded="false">
      <?= icon('menu') ?>
    </button>
  </div>
</header>
<main>
```

Create `includes/footer.php`:

```php
</main>
<footer class="site-footer">
  <div class="container">
    <p class="site-logo">DNZ<span>GROUP</span></p>
    <p>DNZGROUP, güvenilir gayrimenkul çözümleri sunan profesyonel emlak platformudur.</p>
    <p><?= icon('phone') ?> <a href="tel:<?= e(siteSetting('contact_phone')) ?>"><?= e(siteSetting('contact_phone')) ?></a></p>
    <p><?= icon('mail') ?> <a href="mailto:<?= e(siteSetting('contact_email')) ?>"><?= e(siteSetting('contact_email')) ?></a></p>
    <p><?= icon('map-pin') ?> <?= e(siteSetting('contact_address')) ?></p>
    <p>&copy; <?= date('Y') ?> DNZGROUP. Tüm hakları saklıdır.</p>
  </div>
</footer>
<script src="/assets/js/main.js"></script>
</body>
</html>
```

Create `index.php`:

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'DNZGROUP Gayrimenkul Danışmanlığı | Ana Sayfa';
$pageDescription = 'DNZGROUP ile satılık ve kiralık konut, villa, rezidans ve ticari gayrimenkul ilanlarını keşfedin.';

$categories = db()->query('SELECT name, slug FROM categories ORDER BY name')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="hero-placeholder">
  <h1>Hayalinizdeki Evi Bulun</h1>
  <p>Satılık ve kiralık gayrimenkul ilanları çok yakında burada.</p>
</section>

<section class="container">
  <h2>Gayrimenkul Kategorileri</h2>
  <?php if (empty($categories)): ?>
    <p>Henüz kategori eklenmedi.</p>
  <?php else: ?>
    <div class="card-grid">
      <?php foreach ($categories as $category): ?>
        <div class="category-card"><?= e($category['name']) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php
require __DIR__ . '/includes/footer.php';
```

- [ ] **Step 6: Manually verify in the browser (no automated test — this task is presentation-only)**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" -S localhost:8000`
Open `http://localhost:8000/index.php` in a browser.

Expected: page loads with no PHP warnings/errors, shows "DNZGROUP" logo, nav links, hero heading
"Hayalinizdeki Evi Bulun", a "Henüz kategori eklenmedi." message (categories table is empty until
seed data lands in a later plan), and a footer with the seeded contact phone/email/address and
"© 2026 DNZGROUP. Tüm hakları saklıdır." At a viewport under 860px wide, the nav collapses behind
a hamburger button that toggles the menu open/closed.

- [ ] **Step 7: Run the full test suite one more time to confirm nothing regressed**

Run: `"C:\wamp64\bin\php\php8.2.29\php.exe" tests/run.php`
Expected: `16 basarili, 0 basarisiz.`

- [ ] **Step 8: Commit**

```bash
git add includes/icons.php includes/bootstrap.php includes/header.php includes/footer.php assets/css/style.css assets/js/main.js index.php
git commit -m "feat: add base layout, icons, and DB-driven homepage skeleton"
```

---

## What's next (not in this plan)

This plan produces a working, tested foundation: reset repo, full DB schema, core includes, and a
homepage that proves the DB-to-PHP pipeline. Per the design doc's build order (§13), the next
plans — written just before each begins, once this plan's concrete file/function interfaces exist
to build on — are:

1. Public catalog: `ilan-ara.php` search/listing with cascading city→district→neighborhood filters, `/ilan/{slug}` detail page with gallery/map/JSON-LD, PHPMailer vendoring + real inquiry-form email.
2. Membership & user panel: register/login/verify/reset flows, `/hesabim/` pages.
3. Admin panel core: `/yonetim-paneli/` auth + dashboard + property CRUD with image upload.
4. Admin panel extended: member management, messages/inquiries, locations/categories/carousel/agents/settings/audit log.
5. SEO & performance polish: sitemap.xml, robots.txt, structured data, WebP conversion, accessibility pass, mouse tracker.
6. Seed data (8+ properties per spec §18) and README/deployment finalization.
