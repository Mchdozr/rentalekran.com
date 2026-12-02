# rentalekran.com

Rental Ekran WordPress presentation and SEO plugin. Plugin version: 3.0.0.

## Installation
Requires WordPress 6.6+ and PHP 7.4+. Canlıya alma: `main` push (aşağıdaki Deployment). Zip yalnızca yedek/rollback içindir.

The host WordPress installation supplies the database, settings, legacy content and media uploads. This repository is the custom plugin, not a complete hosting backup. Production credentials, database exports, WordPress core and third-party themes/plugins are intentionally excluded.

## Features
- Design system 3.0: self-hosted Inter + Archivo (Turkish subsets, ~80 KB), no Google Fonts/Elementor assets inside the shell
- Real Rental Ekran field photos as responsive WebP (`assets/img`, `manifest.json`) with width/height and `srcset`
- Sticky header with product mega menu, mobile drawer, mobile action bar (Ara · WhatsApp · Teklif), floating WhatsApp
- Home: hero, sale/rent split, product collection, use cases, process, field gallery, pitch mini-calculator, knowledge, FAQ
- Product pages: gallery slider + lightbox, fact chips, sticky sub-nav, rental cabinet anatomy, de-duplicated spec tables with sticky first column
- New pages: `/led-ekran-hesaplama/` (pitch, resolution, cabinets, weight, power), `/led-ekran-sozlugu/` (30 terms), `/sik-sorulan-sorular/`
- Guides with "Kısa cevap" answer boxes, table of contents, last-updated line; blog with filters, reading time, TOC, progress bar, author box
- Two-step quote form (segment control, inline cabinet calculation, WhatsApp draft), lazy Google Map
- Custom 404 inside the shell; third-party footer widgets (Elementor popups, GetButton, floating links) removed from plugin pages

## SEO / GEO
- JSON-LD graph per page: Organization+LocalBusiness (legal name, tax ID, contact points, offer catalog), WebSite, WebPage/ContactPage/AboutPage/CollectionPage, BreadcrumbList, Product (with spec properties), Service + OfferCatalog, Article, WebApplication, DefinedTermSet, FAQPage, BlogPosting
- `hreflang`, Open Graph + Twitter cards, branded 1200×630 OG image, sitemap `lastmod`
- `/llms.txt` and `/llms-full.txt` for AI answer engines; robots policy explicitly allows GPTBot, ClaudeBot, PerplexityBot, Google-Extended…
- IndexNow key endpoint; every deploy pings Bing/Yandex with the sitemap URLs
- `/led-ekran-teklif/` canonicalises to `/iletisim/` (same form)
- No fabricated ratings, reviews, coordinates or opening hours

## Validation
PHP syntax and JavaScript syntax checks; `node tests/audit.test.mjs` (SEO content checks included); `node tests/seo-http.test.mjs` against a local WordPress; route/canonical/structured data integration checks; calculator/menu tests. Responsive layout checked on 21 routes at 360, 390, 768, 1024, 1366 and 1920 pixels. Live product dialog, mobile tables and footer checked separately.

## Deployment
`main` dalına push (veya Actions → Test and deploy plugin → Run workflow) eklentiyi Natro Plesk’teki `wp-content/plugins/rentalekran-growth/` dizinine kopyalar. Zip yüklemeye gerek yok.

GitHub → Settings → Secrets and variables → Actions:

| Secret | Örnek |
|---|---|
| `FTP_SERVER` | `ftp.rentalekran.com` veya `194.36.84.221` |
| `FTP_USERNAME` | Plesk FTP kullanıcısı |
| `FTP_PASSWORD` | Plesk FTP şifresi |
| `FTP_SERVER_DIR` | `/httpdocs/wp-content/plugins/rentalekran-growth/` (sondaki `/` zorunlu) |

Varsayılan protokol `ftps`. Natro SFTP isterse workflow’da `protocol: sftp` ve `port: 22` yap.

Plesk’te mümkünse yalnızca plugin klasörüne yetkili ayrı FTP kullanıcısı oluştur. İlk deploy’dan sonra `https://rentalekran.com/` ve `/iletisim/` kontrol et.

## SEO otomasyonu
Haftalık iş tarafından yapılan commit'ler `workflow_run` tetikleyicisiyle otomatik olarak canlıya gönderilir. Deploy sonrası cache bust isteği atılır; eklenti sürüm değişiminde WP Fastest Cache ve diğer önbellekleri temizler.

Kelime haritası: `rentalekran-growth/includes/keywords.json`. Haftalık iş kuyruktan bir yazı yayınlar ve `scripts/seo-topics.json` havuzundan kuyruğu yeniden doldurur. Manuel: `node scripts/seo-cycle.mjs` veya `--flush`.

Local browser smoke test (Playwright and Chromium required): `node tests/browser-smoke.cjs`. Override `RLE_TEST_URL` and `RLE_CHROMIUM_PATH` when needed. It checks six main pages at 390/1366 px, readable service cards, layout overflow and JavaScript errors. Screenshots are written under `/tmp`.
