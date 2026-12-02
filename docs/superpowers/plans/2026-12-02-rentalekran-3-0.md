# Rental Ekran 3.0 — tasarım, içerik ve SEO/GEO yeniden yapılandırma

## Teşhis (canlı tarama, 24 rota × 390/1440 px)
- Ürün sayfalarındaki 52 eski görsel 404 veriyordu (2023–2025 yüklemeleri sunucuda yok).
- Teknik tablolar mobilde satır satır yığılıyor, ürün sayfaları 30.000 px'e çıkıyordu; bazı tablolar iki kez basılıyordu.
- Elementor popup HTML'i, GetButton widget'ı ve stilsiz "Teklif Al / Ekran Fiyatı Hesapla" linki eklenti sayfalarının altına düşüyordu; Google Fonts (Work Sans + Inter, tüm ağırlıklar) ve Elementor JS yükleniyordu.
- Haftalık SEO işi konu havuzu tükendiği için 2 haftadır başarısızdı; bot commit'leri deploy'u tetiklemediği için yeni yazılar canlıya gitmiyordu.

## Yapılanlar
- Medya kütüphanesindeki gerçek fotoğraflar (fuar, sahne, gala, depo, flight case, kabin anatomisi) responsive WebP'ye çevrildi.
- Tasarım sistemi, şablonlar ve JS baştan yazıldı (README → Features).
- Yeni sayfalar: hesaplama aracı, sözlük, SSS merkezi, 404.
- Şema grafiği, llms.txt, robots AI politikası, IndexNow, sitemap lastmod.
- Rehberler 720–820 kelimeye derinleştirildi; seçim rehberine piksel aralığı/izleme mesafesi tablosu eklendi.
- Konu havuzuna 700+ kelimelik 10 yeni rehber eklendi; deploy `workflow_run` ile haftalık işe bağlandı.

## Doğrulama
- `node tests/audit.test.mjs` (yeni mimari, görsel manifest, şema tipleri, hesaplayıcı formülleri, içerik derinliği).
- Yerel WordPress + SQLite: 27 rota hatasız, 0 yatay taşma, 0 kırık görsel, geçerli JSON-LD.
- Lighthouse (yerel): Erişilebilirlik 100, En iyi uygulamalar 100, SEO 100; CLS 0.

## Sahip tarafında kalanlar
- Google Search Console ve Bing Webmaster Tools'a site haritası: `https://rentalekran.com/wp-sitemap.xml`.
- Google İşletme Profili: aynı NAP, web sitesi ana sayfa, gerçek proje fotoğrafları.
- Gerçek müşteri yorumları ve referans projeler geldikçe şemaya eklenebilir (uydurma puan eklenmez).
