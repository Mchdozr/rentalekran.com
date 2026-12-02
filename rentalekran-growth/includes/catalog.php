<?php
defined('ABSPATH') || exit;
function rle_products() {
    static $data;
    if ($data === null) $data = json_decode(file_get_contents(RLE_DIR . 'includes/products.json'), true);
    return $data;
}
function rle_keywords() {
    static $data;
    if ($data === null) {
        $path = RLE_DIR . 'includes/keywords.json';
        $data = file_exists($path) ? json_decode(file_get_contents($path), true) : array();
        if (!is_array($data)) $data = array();
    }
    return $data;
}
function rle_keyword_page($slug) {
    $pages = isset(rle_keywords()['pages']) ? rle_keywords()['pages'] : array();
    return isset($pages[$slug]) ? $pages[$slug] : array();
}
function rle_keyword_faqs($slug) {
    $faqs = isset(rle_keywords()['faqs']) ? rle_keywords()['faqs'] : array();
    return isset($faqs[$slug]) ? $faqs[$slug] : array();
}
function rle_apply_keyword_seo($routes) {
    foreach (rle_keywords()['pages'] ?? array() as $slug => $seo) {
        if (!isset($routes[$slug])) continue;
        if (!empty($seo['title'])) $routes[$slug]['title'] = $seo['title'];
        if (!empty($seo['description'])) $routes[$slug]['description'] = $seo['description'];
        if (!empty($seo['name'])) $routes[$slug]['name'] = $seo['name'];
    }
    return $routes;
}
function rle_render_faq($slug, $title = 'Arama yapanların sorduğu sorular') {
    rle_faq_section(rle_keyword_faqs($slug), $title);
}
function rle_legacy_content($slug) {
    static $data;
    if ($data === null) $data = json_decode(file_get_contents(RLE_DIR . 'includes/legacy-content.json'), true);
    if ($slug === 'transparan-led-ekran') $slug = 'elementor-3277';
    return isset($data[$slug]) ? $data[$slug] : array('images'=>array(),'tables'=>array(),'sections'=>array());
}
function rle_settings() {
    return wp_parse_args(get_option('rle_settings', array()), array(
        'phone' => '+90 543 879 51 08', 'phone_office' => '+90 212 220 40 04', 'phone_alt' => '+90 530 405 67 68',
        'whatsapp' => '905438795108',
        'email' => 'rental@ledajans.com', 'address' => 'Halide Edip Adıvar Mah. Gül 2 Sk. No:10a, 34382 Şişli / İstanbul',
        'business_mode' => 'both', 'live_enabled' => false, 'ga_id' => ''
    ));
}
function rle_routes() {
    $routes = array(
        '' => array('name'=>'LED ekran satış ve kiralama', 'title'=>'LED Ekran | Rental Ekran Satış ve Kiralama', 'description'=>'İstanbul merkezli LED ekran satış ve kiralama çözümleri. Türkiye genelindeki sahne, fuar, vitrin ve kurumsal projeleriniz için model seçin, teklif isteyin.'),
        'led-ekran-teklif'=>array('name'=>'LED ekran proje teklifi','title'=>'LED Ekran Projesi için İletişim ve Teklif | Rental Ekran','description'=>'Ekran ölçüsü, kullanım alanı ve şehir bilgisiyle LED ekran proje teklifinizi hazırlayın. Rental Ekran İstanbul iletişim bilgilerine ulaşın.'),
        'urunlerimiz'=>array('name'=>'LED ekran ürünleri','title'=>'LED Ekran Ürünleri | Rental Ekran','description'=>'Rental, Front, AIR / STAR, COB, GOB, Floor ve transparan LED ekran serilerini görselleri, teknik tabloları ve kullanım alanlarıyla inceleyin.'),
        'iletisim'=>array('name'=>'İletişim ve teklif','title'=>'LED Ekran İletişim ve Teklif | Rental Ekran','description'=>'LED ekran satış veya kiralama projeniz için ölçü, mekân ve şehir bilgisiyle teklif talebi hazırlayın.'),
        'blog-sayfasi'=>array('name'=>'LED ekran blog','title'=>'LED Ekran Blog | Rental Ekran','description'=>'LED ekran teknolojileri, kontrol sistemleri ve proje seçimi hakkında Rental Ekran blog yazılarını inceleyin.'),
        'hakkimizda'=>array('name'=>'Hakkımızda','title'=>'Hakkımızda | Rental Ekran','description'=>'Rental Ekran’ın LED ekran çözüm yaklaşımı, ürünleri ve iletişim bilgileri.'),
        'firma-bilgilerimiz'=>array('name'=>'Firma bilgileri','title'=>'Firma Bilgileri | Rental Ekran','description'=>'Rental Ekran firma, iletişim ve adres bilgileri.'),
        'case-studies'=>array('name'=>'Projeler ve referans içerikleri','title'=>'Projeler ve Referans İçerikleri | Rental Ekran','description'=>'Rental Ekran arşivindeki proje ve referans içeriklerini inceleyin.'),
        'shipment'=>array('name'=>'Sevkiyat ve kurulum içeriği','title'=>'LED Ekran Sevkiyat ve Kurulum | Rental Ekran','description'=>'LED ekran sevkiyat ve kurulum kapsamını proje koşullarına göre değerlendirin.'),
        'partners'=>array('name'=>'İş ortakları içeriği','title'=>'İş Ortakları | Rental Ekran','description'=>'Rental Ekran arşivindeki iş ortaklığı içeriklerini inceleyin.'),
        'services'=>array('name'=>'Hizmetler','title'=>'LED Ekran Hizmetleri | Rental Ekran','description'=>'LED ekran satış, kiralama ve proje hizmetlerini inceleyin.'),
        'led-ekran-fiyatlari'=>array('name'=>'LED ekran fiyatları nasıl belirlenir?','title'=>'LED Ekran Fiyatları: Teklifi Belirleyen Etkenler | Rental Ekran','description'=>'LED ekran fiyatını etkileyen ölçü, piksel aralığı, kabin, kontrol sistemi ve montaj kapsamını öğrenin. Karşılaştırılabilir teklif için kontrol listesi.'),
        'led-ekran-secim-rehberi'=>array('name'=>'Projeniz için LED ekran seçimi','title'=>'LED Ekran Seçim Rehberi: Ölçü, Piksel ve Mekân | Rental Ekran','description'=>'İzleme mesafesi, içerik, ekran ölçüsü ve bakım erişimine göre LED ekran seçimini planlayın. Yedi ürün ailesini ihtiyaçlarınıza göre değerlendirin.'),
        'ic-mekan-dis-mekan-led-ekran'=>array('name'=>'İç mekân mı, dış mekân mı?','title'=>'İç Mekân ve Dış Mekân LED Ekran Farkları | Rental Ekran','description'=>'İç ve dış mekân LED ekran seçerken parlaklık, koruma, bakım ve montaj farklarını inceleyin. Vitrin, sahne ve sabit projeler için seçim kriterleri.'),
        'led-ekran-kiralama'=>array('name'=>'LED ekran kiralama','title'=>'LED Ekran Kiralama | Sahne, Fuar, Etkinlik | Rental Ekran','description'=>'Sahne, fuar ve etkinlikler için LED ekran kiralama talebinizi hazırlayın. İstanbul ve Türkiye genelindeki projeler için tarih, ölçü ve mekâna göre teklif alın.'),
        'led-ekran-satisi'=>array('name'=>'LED ekran satışı','title'=>'LED Ekran Satışı | Satın Alma ve Proje | Rental Ekran','description'=>'LED ekran satışı ve satın alma: kalıcı kurulum, piksel aralığı ve montaj kapsamına göre proje teklifi. İstanbul merkezli Rental Ekran.'),
        'istanbul-led-ekran'=>array('name'=>'İstanbul LED ekran satış ve kiralama','title'=>'İstanbul LED Ekran Kiralama ve Satış | Şişli | Rental Ekran','description'=>'Şişli, İstanbul merkezli Rental Ekran ile LED ekran satış ve kiralama projenizi planlayın. Türkiye genelindeki talepler için ölçü, tarih ve mekânı paylaşın.'),
        'led-ekran-hesaplama'=>array('name'=>'LED ekran hesaplama aracı','title'=>'LED Ekran Hesaplama: Piksel Aralığı, Çözünürlük, Kabin | Rental Ekran','description'=>'Ücretsiz LED ekran hesaplama aracı: izleme mesafesine göre piksel aralığı, ekran çözünürlüğü, kabin adedi, ağırlık ve güç tüketimini saniyeler içinde hesaplayın.'),
        'led-ekran-sozlugu'=>array('name'=>'LED ekran sözlüğü','title'=>'LED Ekran Sözlüğü: Pitch, Nit, COB, GOB ve 30 Terim | Rental Ekran','description'=>'Piksel aralığı, nit, yenileme hızı, kabin, SMD, COB, GOB, IP sınıfı ve kontrol kartı: LED ekran teklif ve teknik tablolarındaki terimlerin sade Türkçe açıklamaları.'),
        'sik-sorulan-sorular'=>array('name'=>'LED ekran sık sorulan sorular','title'=>'LED Ekran Sık Sorulan Sorular: Kiralama, Satış, Fiyat | Rental Ekran','description'=>'LED ekran kiralama, satış, fiyat, kurulum, iç/dış mekân ve teknik seçim hakkında en çok sorulan soruların kısa ve net yanıtları tek sayfada.')
    );
    foreach (rle_products() as $product) $routes[$product['slug']] = $product;
    return rle_apply_keyword_seo($routes);
}
function rle_canonical_for($slug) {
    return home_url($slug === '' ? '/' : '/' . $slug . '/');
}
/** Canonical target for duplicate routes (the quote form lives on /iletisim/). */
function rle_canonical_target($slug) {
    return $slug === 'led-ekran-teklif' ? 'iletisim' : $slug;
}
function rle_logo_url() {
    return RLE_URL . 'assets/rental-ekran-logo.png';
}
function rle_phones() {
    $s = rle_settings();
    $list = array($s['phone']);
    foreach (array('phone_office', 'phone_alt') as $key) {
        if (!empty($s[$key])) $list[] = $s[$key];
    }
    return array_values(array_unique(array_filter($list)));
}
function rle_live() { return !empty(rle_settings()['live_enabled']); }
function rle_preview() {
    return isset($_GET['rle_preview']) && is_scalar($_GET['rle_preview']) && (string)$_GET['rle_preview']==='1' && current_user_can('manage_options');
}
function rle_enabled() { return rle_live() || rle_preview(); }
function rle_navigation_url($slug) {
    $url=rle_canonical_for($slug);
    return rle_preview() ? add_query_arg('rle_preview','1',$url) : $url;
}
function rle_link($slug) { return esc_url(rle_navigation_url($slug)); }
function rle_legacy_url($slug='') {
    $url=home_url($slug === '' ? '/' : '/'.$slug.'/');
    return rle_preview() ? add_query_arg('rle_preview','1',$url) : $url;
}
function rle_product($slug) {
    foreach (rle_products() as $product) if ($product['slug'] === $slug || (!empty($product['legacy']) && $product['legacy'] === $slug)) return $product;
    return null;
}
function rle_demo_ids() {
    $ids = array();
    // "Örnek Sayfa" WordPress'in kurulumla gelen sayfasıdır; diğer eski
    // kurumsal sayfalar yeni tasarımda gerçek içerik olarak yayınlanır.
    foreach (array('ornek-sayfa') as $slug) {
        $post = get_page_by_path($slug); if ($post) $ids[] = $post->ID;
    }
    return $ids;
}

function rle_map_url() {
    return 'https://www.google.com/maps?q=' . rawurlencode(rle_settings()['address']);
}
function rle_map() {
    $settings = rle_settings();
    $tel = preg_replace('/[^+0-9]/', '', $settings['phone']);
    ?><section class="section wrap rle-map" aria-labelledby="map-title"><div class="map-card"><div class="map-copy"><p class="eyebrow">ŞİŞLİ · İSTANBUL</p><h2 id="map-title">Rental Ekran İstanbul iletişim noktası</h2><address><span><?php echo esc_html($settings['address']); ?></span><a href="tel:<?php echo esc_attr($tel); ?>"><?php echo esc_html($settings['phone']); ?></a><a href="mailto:<?php echo esc_attr($settings['email']); ?>"><?php echo esc_html($settings['email']); ?></a></address><p class="small muted">Ziyaret öncesi lütfen telefonla randevu planlayın.</p><a class="button button--ghost" href="<?php echo esc_url(rle_map_url()); ?>" target="_blank" rel="noopener noreferrer">Yol tarifi al <span aria-hidden="true">↗</span></a></div><div class="map-frame" data-map-src="<?php echo esc_url(rle_map_url() . '&output=embed'); ?>"><button class="map-load" type="button">Haritayı yükle <span aria-hidden="true">↓</span></button><noscript><iframe title="Rental Ekran İstanbul adres haritası" src="<?php echo esc_url(rle_map_url() . '&output=embed'); ?>" width="600" height="360" style="border:0" loading="lazy"></iframe></noscript></div></div></section><?php
}
function rle_image_dimensions($relative) {
    $path = RLE_DIR . ltrim($relative, '/');
    if (!is_file($path)) return '';
    $size = getimagesize($path);
    return $size ? 'width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '';
}
function rle_social_image($slug = null) {
    $product = $slug !== null ? rle_product($slug) : null;
    $relative = $product && !empty($product['image']) ? $product['image'] : 'assets/img/og-rental-ekran.jpg';
    $size = is_file(RLE_DIR . $relative) ? getimagesize(RLE_DIR . $relative) : array(1200, 630);
    return array('url' => RLE_URL . $relative, 'width' => $size[0], 'height' => $size[1]);
}

/**
 * Resolve an internal slug to a URL: plugin route first, then a published post.
 * Returns '' when the target does not exist yet (e.g. a queued article).
 */
function rle_smart_url($slug) {
    if ($slug === null) return '';
    if (array_key_exists($slug, rle_routes())) return rle_navigation_url($slug);
    static $cache = array();
    if (!array_key_exists($slug, $cache)) {
        $post = get_page_by_path($slug, OBJECT, 'post');
        $cache[$slug] = ($post && $post->post_status === 'publish') ? get_permalink($post) : '';
    }
    return $cache[$slug];
}

/** Cheap content fingerprint used as dateModified / sitemap lastmod. */
function rle_content_modified() {
    static $time;
    if ($time === null) {
        $time = 0;
        foreach (array('includes/keywords.json', 'includes/products.json', 'includes/content.php', 'templates/page.php', 'templates/guides.php') as $rel) {
            if (is_file(RLE_DIR . $rel)) $time = max($time, filemtime(RLE_DIR . $rel));
        }
    }
    return $time ?: time();
}
