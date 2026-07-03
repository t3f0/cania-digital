# Gündoğdu Tesisat Doğal Gaz Sistemleri — Website Design

## Amaç
Mevcut "Cania Digital" (Next.js/React/TS) ajans şablonunu tamamen kaldırıp, aynı proje klasöründe **düz PHP + HTML + CSS + JS** ile Gündoğdu Tesisat Doğal Gaz Sistemleri için çok sayfalı bir kurumsal/tanıtım sitesi inşa etmek. Site herhangi bir klasik Apache/PHP hosting'e (Node.js gerekmeden) doğrudan yüklenebilir olmalı.

## İşletme Bilgileri (gerçek veri)
- Unvan: **Gündoğdu Tesisat Doğal Gaz Sistemleri**
- Telefon / WhatsApp: **0530 603 49 91** (tek numara, her ikisi için de kullanılıyor)
  - `tel:` linki: `+905306034991`
  - WhatsApp linki: `https://wa.me/905306034991`
- Adres: **Mehmet Akif Mahallesi, Çekmeköy/İstanbul 34757**
- Çalışma saatleri (varsayılan, kullanıcı değiştirebilir): Pazartesi–Cumartesi 08:00–19:00, Acil Servis 7/24

## Teknik Mimari
- **Dil/Stack**: PHP (sadece `include` için, form/backend mantığı yok), HTML5, düz CSS (build adımı gerektirmez), vanilla JavaScript.
- **Sayfa yapısı** (her biri gerçek `.php` dosyası, ortak header/footer include ile):
  - `index.php` — Anasayfa
  - `hizmetler.php` — Hizmetlerimiz
  - `bakim-bilgileri.php` — Bakım Bilgileri
  - `galeri.php` — Galeri
  - `hakkimizda.php` — Hakkımızda
  - `iletisim.php` — İletişim
- **Ortak include'lar**: `includes/header.php` (doctype, head, navbar), `includes/footer.php` (footer, floating WhatsApp butonu, sticky mobil çubuk, script tag'leri), `includes/config.php` (telefon/whatsapp/adres/harita gibi tek kaynaktan yönetilen sabitler — PHP değişkenleri olarak).
- **Varlıklar**: `assets/css/style.css`, `assets/js/main.js`. Animasyonlar için GSAP + ScrollTrigger CDN üzerinden yüklenir (npm/build gerektirmez). Lenis (smooth-scroll kütüphanesi) eklenmeyecek — çoklu sayfa yapısında gerekliliği düşük ve önceki commit geçmişinde sorun çıkarmıştı; anchor linkler için native `scroll-behavior: smooth` yeterli.
- **Görseller**: Ücretsiz lisanslı Unsplash fotoğrafları (doğrudan `images.unsplash.com` URL'leri ile), gerçek iş fotoğrafları geldiğinde `assets/images/` altına konup src'ler değiştirilecek.
- **Logo**: `includes/header.php` içinde ikon+yazı yer tutucu logo bloğu; gerçek logo dosyası gelince tek yerden (`<img>` etiketi) değiştirilecek.
- **İletişim formu**: Yok — WhatsApp/telefon/harita üzerinden iletişim (kullanıcı onayı).
- **Kaldırılacaklar**: `package.json`, `package-lock.json`, `node_modules/`, `app/`, `components/`, `hooks/`, `lib/`, `tsconfig.json`, `next.config.ts`, `eslint.config.mjs`, `postcss.config.mjs`, `vercel.json`. `AGENTS.md`'deki Next.js'e özgü uyarı kaldırılacak/güncellenecek (artık geçerli değil).

## Site İçeriği

### Navbar (tüm sayfalarda ortak)
Logo yer tutucu + menü (Anasayfa, Hizmetlerimiz, Bakım Bilgileri, Galeri, Hakkımızda, İletişim) + telefon/WhatsApp ikon butonları (masaüstü) + hamburger menü (mobil).

### Anasayfa (`index.php`)
1. Hero: başlık + alt metin + WhatsApp/telefon CTA + hizmet bölgesi vurgusu (Çekmeköy).
2. 4 hizmet kategorisi özet kartları (Hizmetler sayfasına link).
3. "Neden Gündoğdu Tesisat" — genel değer önermeleri (Deneyimli Ekip, Hızlı Randevu, 7/24 Acil Hat, Çekmeköy Merkezli).
4. Bakım bilgisi teaser (3 kısa ipucu + Bakım Bilgileri sayfasına link).
5. Galeri teaser (3-4 görsel + Galeri sayfasına link).
6. Koyu CTA bandı (telefon + WhatsApp büyük butonlar).

### Hizmetlerimiz (`hizmetler.php`)
4 kategori, her biri ikon + açıklama + alt madde listesi + temsili görsel + WhatsApp CTA:
- Doğalgaz İç Tesisat (montaj, kolon hattı, proje çizimi)
- Kombi & Isıtma (kombi montaj/bakım/onarım, kat kaloriferi, radyatör)
- Bakım & Acil Servis (periyodik bakım, gaz kaçağı tespiti, arıza/acil müdahale)
- Dönüşüm & Resmi İşlemler (doğalgaza dönüşüm, sayaç/vana işlemleri, evrak süreçleri)

### Bakım Bilgileri (`bakim-bilgileri.php`)
- Doğalgaz sistemi bakımının önemi
- Kombi bakım sıklığı önerisi
- Kış öncesi kontrol listesi (checklist görünümü)
- Gaz kaçağı güvenlik uyarısı (kutu): elektrikli cihaz/anahtar kullanma, havalandır, binayı terk et, bölgenin resmi "Alo Gaz" hattını ara (İstanbul için İGDAŞ 187 — genel bilinen kamu güvenlik bilgisi) + Gündoğdu Tesisat'ı ara.
- SSS akordeonu (5-6 soru)

### Galeri (`galeri.php`)
Kategori filtreli (Tümü / İç Tesisat / Kombi Montaj / Dönüşüm / Bakım) grid, stok görseller, genel açıklama başlıkları (uydurma müşteri/proje detayı yok), tıklayınca lightbox büyütme.

### Hakkımızda (`hakkimizda.php`)
Şirket anlatımı (genel, uydurma yıl/sertifika rakamı yok), değerler kartları, hizmet bölgesi olarak sadece "Çekmeköy merkezli, İstanbul Anadolu Yakası" gibi genel ifade (spesifik ilçe listesi uydurulmayacak).

### İletişim (`iletisim.php`)
Büyük telefon/WhatsApp CTA butonları, gömülü Google Harita (API key gerektirmeyen embed, adrese göre), açık adres metni, çalışma saatleri, form yok.

### Site geneli — kolay ulaşım
- Sağ altta her zaman görünen yüzen WhatsApp butonu (tüm sayfalar).
- Mobilde alt sabit çubuk: Ara | WhatsApp | Yol Tarifi.
- Footer'da her sayfada: mini harita/adres, telefon, WhatsApp linki.

## Tasarım Sistemi
- **Renkler**: Ana mavi (doğalgaz sektöründe en yaygın renk, güven/gaz-alevi mavisi tonları), amber/turuncu alev vurgusu (CTA butonları), WhatsApp yeşili (resmi WhatsApp buton rengi), koyu lacivert (footer/CTA bantları), nötr beyaz/gri arka planlar.
- **Tipografi**: Sistem fontu veya Google Fonts üzerinden Inter (CDN link, build gerektirmez) — temiz, modern, Apple tarzı.
- **Animasyon**: GSAP + ScrollTrigger (CDN) ile scroll-reveal, staggered başlık animasyonları, parallax hero, hover mikro-etkileşimleri, buton glow/pulse. Ağır "curtain" sayfa geçişi yerine her sayfanın kendi giriş animasyonlarına odaklanılacak.

## Uydurulmayacaklar (kullanıcı ile netleşen kapsam dışı kararlar)
- Sahte müşteri yorumları/testimonial yok.
- Sahte ekip üyesi isim/fotoğrafı yok.
- Uydurma sertifika/deneyim yılı/hizmet verilen ilçe listesi yok — genel ifadeler kullanılacak, kullanıcı gerçek verileri paylaşınca güncellenecek.
- Çalışma işlevine sahip iletişim formu yok (kullanıcı tercihi).

## Doğrulama
- PHP yerel sunucu (`php -S localhost:8000` veya mevcut WAMP/Apache) ile her sayfa açılıp görsel + responsive (mobil/tablet/masaüstü) kontrolü yapılacak.
- WhatsApp/telefon linklerinin doğru numarayı açtığı, harita embed'inin doğru adresi gösterdiği doğrulanacak.
- Konsol hatası olmadığı kontrol edilecek.
