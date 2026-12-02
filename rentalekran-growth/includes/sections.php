<?php
defined('ABSPATH') || exit;

/** Reusable page sections. Every function echoes markup. */

function rle_section_head($eyebrow, $title, $lead = '', $id = '') {
    ?><div class="section-head"><div><?php if ($eyebrow): ?><p class="eyebrow"><?php echo esc_html($eyebrow); ?></p><?php endif; ?><h2<?php echo $id ? ' id="' . esc_attr($id) . '"' : ''; ?>><?php echo esc_html($title); ?></h2></div><?php if ($lead): ?><p class="section-lead"><?php echo wp_kses_post($lead); ?></p><?php endif; ?></div><?php
}

function rle_breadcrumbs($trail) {
    if (!$trail) return;
    echo '<nav class="breadcrumbs wrap" aria-label="İçerik yolu"><ol>';
    $last = count($trail) - 1;
    foreach ($trail as $i => $item) {
        if ($i === $last) echo '<li><span aria-current="page">' . esc_html($item[0]) . '</span></li>';
        else echo '<li><a href="' . esc_url($item[1]) . '">' . esc_html($item[0]) . '</a></li>';
    }
    echo '</ol></nav>';
}

function rle_route_trail($route) {
    $page = rle_routes()[$route];
    $trail = array(array('Ana sayfa', rle_navigation_url('')));
    if (rle_product($route)) $trail[] = array('LED ekran modelleri', rle_navigation_url('urunlerimiz'));
    elseif (in_array($route, array('led-ekran-secim-rehberi', 'led-ekran-fiyatlari', 'ic-mekan-dis-mekan-led-ekran', 'led-ekran-hesaplama', 'led-ekran-sozlugu', 'sik-sorulan-sorular'), true)) $trail[] = array('Bilgi merkezi', rle_navigation_url('blog-sayfasi'));
    elseif (in_array($route, array('services', 'case-studies', 'shipment', 'partners', 'firma-bilgilerimiz'), true)) $trail[] = array('Kurumsal', rle_navigation_url('hakkimizda'));
    $trail[] = array($page['name'], rle_navigation_url($route));
    return $trail;
}

function rle_quick_answer($slug, $label = 'Kısa cevap') {
    $answers = rle_quick_answers();
    if (empty($answers[$slug])) return;
    ?><aside class="quick-answer" aria-label="<?php echo esc_attr($label); ?>"><p class="eyebrow"><?php echo esc_html($label); ?></p><p><?php echo esc_html($answers[$slug]); ?></p></aside><?php
}

function rle_updated_line() {
    $date = wp_date('j F Y', rle_content_modified());
    $iso = wp_date('Y-m-d', rle_content_modified());
    ?><p class="meta-line"><?php echo rle_icon('clock'); ?> Son güncelleme: <time datetime="<?php echo esc_attr($iso); ?>"><?php echo esc_html($date); ?></time> · Hazırlayan: Rental Ekran teknik ekibi</p><?php
}

function rle_product_card($p, $i, $heading = 'h3') {
    $key = rle_img_key_for_asset(isset($p['image']) ? $p['image'] : '');
    ?>
    <a class="product-card" href="<?php echo rle_link($p['slug']); ?>">
        <span class="card-visual"><?php echo $key ? rle_img($key, $p['name'] . ' ürün görünümü', '(max-width: 640px) 92vw, (max-width: 1100px) 46vw, 380px') : ''; ?><span class="card-index"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span></span>
        <span class="card-copy">
            <span class="eyebrow"><?php echo esc_html($p['tag']); ?></span>
            <<?php echo $heading; ?> class="card-title"><?php echo esc_html($p['name']); ?></<?php echo $heading; ?>>
            <span class="card-text"><?php echo esc_html($p['intro']); ?></span>
            <?php if (!empty($p['specs'][1][1]) && preg_match('/\d/', $p['specs'][1][1])): ?><span class="card-chip"><?php echo esc_html($p['specs'][1][1]); ?></span><?php endif; ?>
            <span class="text-link">Seriyi inceleyin <?php echo rle_icon('arrow'); ?></span>
        </span>
    </a><?php
}

function rle_cards($exclude = null) {
    $i = 0;
    foreach (rle_products() as $idx => $p) {
        if ($exclude && $p['slug'] === $exclude) continue;
        rle_product_card($p, $idx);
        $i++;
    }
    if ($exclude === null) { ?>
    <a class="product-card product-card--doc" href="https://drive.google.com/file/d/17NBv7dyLgH8kbWdPiN_vM-fTWF9a3VF5/view" target="_blank" rel="noopener">
        <span class="card-visual card-visual--doc"><span class="doc-mark">STADIUM<br>SCREEN</span><span class="card-index">08</span></span>
        <span class="card-copy"><span class="eyebrow">Stadyum · Geniş alan</span><h3 class="card-title">Stadium Screen</h3><span class="card-text">Stadyum ve geniş alan uygulamaları için teknik ürün dokümanı (PDF, Google Drive).</span><span class="text-link">Dokümanı açın <?php echo rle_icon('out'); ?></span></span>
    </a><?php }
}

function rle_guides() { ?>
<section class="section guides" aria-labelledby="guides-title"><?php rle_section_head('KARAR VERMEDEN ÖNCE', 'Doğru sorular, doğru ekran.', 'Ürün adından değil, projenizin gerçek ihtiyacından başlayın.', 'guides-title'); ?><div class="guide-grid">
<?php foreach (array('led-ekran-secim-rehberi' => array('01', 'Seçim', 'İçerik, mesafe ve mekâna göre doğru seri.'), 'led-ekran-fiyatlari' => array('02', 'Bütçe', 'Teklifi oluşturan kalemleri tanıyın.'), 'led-ekran-hesaplama' => array('03', 'Hesaplama', 'Çözünürlük, kabin, ağırlık, güç.'), 'ic-mekan-dis-mekan-led-ekran' => array('04', 'Ortam', 'Parlaklık, IP sınıfı ve montaj.')) as $slug => $g): ?>
<a class="guide-card" href="<?php echo rle_link($slug); ?>"><span class="guide-num"><?php echo esc_html($g[0]); ?></span><span class="eyebrow"><?php echo esc_html($g[1]); ?></span><span class="guide-title"><?php echo esc_html(rle_routes()[$slug]['name']); ?></span><span class="guide-text"><?php echo esc_html($g[2]); ?></span><span class="guide-arrow"><?php echo rle_icon('arrow'); ?></span></a><?php endforeach; ?></div></section><?php }

function rle_cta($title = 'Ölçüyü siz verin.<br>Seçenekleri birlikte netleştirelim.', $eyebrow = 'BİR EKRANDAN FAZLASI') {
    $settings = rle_settings();
    ?>
<section class="project-cta"><div class="project-cta-copy"><p class="eyebrow eyebrow--light"><?php echo esc_html($eyebrow); ?></p><p class="project-cta-title"><?php echo wp_kses($title, array('br' => array())); ?></p><p class="project-cta-text">Genişlik, yükseklik, şehir ve tarih yeterli. Teknik ekibimiz uygun ürün ailesini ve kapsamı yazılı teklifle iletir.</p></div><div class="project-cta-actions"><a class="button button--light" href="<?php echo rle_link('iletisim'); ?>#planlayici">Projeniz için teklif isteyin <?php echo rle_icon('arrow'); ?></a><a class="button button--outline-light" href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $settings['phone'])); ?>"><?php echo rle_icon('phone'); ?> <?php echo esc_html($settings['phone']); ?></a></div></section><?php
}

function rle_faq_list($faqs, $open_first = false) {
    foreach ($faqs as $i => $qa) {
        echo '<details class="faq-item"' . ($open_first && $i === 0 ? ' open' : '') . '><summary><span>' . esc_html($qa[0]) . '</span><span class="faq-icon" aria-hidden="true"></span></summary><div class="faq-answer"><p>' . esc_html($qa[1]) . '</p></div></details>';
    }
}

function rle_faq_section($faqs, $title = 'Sık sorulan sorular', $eyebrow = 'SIK SORULANLAR') {
    if (!$faqs) return;
    ?><section class="section faq" aria-labelledby="faq-title"><div class="faq-layout"><div class="faq-intro"><p class="eyebrow"><?php echo esc_html($eyebrow); ?></p><h2 id="faq-title"><?php echo esc_html($title); ?></h2><p>Cevabını bulamadığınız bir soru mu var? <a href="<?php echo rle_link('sik-sorulan-sorular'); ?>">Tüm soruları</a> inceleyin veya doğrudan <a href="<?php echo rle_link('iletisim'); ?>">bize yazın</a>.</p></div><div class="faq-list"><?php rle_faq_list($faqs, true); ?></div></div></section><?php
}

function rle_use_cases_grid() {
    ?><section class="section wrap" aria-labelledby="uses-title"><?php rle_section_head('KULLANIM ALANLARI', 'Etkinlikten vitrine, her alan için ayrı plan.', 'Her kullanım alanının izleme mesafesi, kurulum süresi ve ortam koşulları farklıdır. Senaryonuzu seçin, ayrıntılı rehbere geçin.', 'uses-title'); ?><div class="use-grid"><?php
    foreach (rle_use_cases() as $u) {
        $url = rle_smart_url($u['link']);
        if (!$url) $url = rle_navigation_url('led-ekran-kiralama');
        ?><a class="use-card" href="<?php echo esc_url($url); ?>"><span class="use-media"><?php echo rle_img($u['img'], $u['alt'], '(max-width: 640px) 92vw, (max-width: 1100px) 46vw, 400px'); ?></span><span class="use-copy"><span class="use-tag"><?php echo esc_html($u['tag']); ?></span><h3 class="use-title"><?php echo esc_html($u['title']); ?></h3><span class="use-text"><?php echo esc_html($u['text']); ?></span><span class="text-link">Ayrıntılar <?php echo rle_icon('arrow'); ?></span></span></a><?php
    }
    ?></div></section><?php
}

function rle_process_section() {
    ?><section class="section section--tint" aria-labelledby="process-title"><div class="wrap"><?php rle_section_head('NASIL ÇALIŞIYORUZ', 'Talepten kuruluma dört adım.', 'Her adımda neyin netleştiği yazılıdır; böylece teklifler karşılaştırılabilir olur.', 'process-title'); ?><ol class="process-list"><?php foreach (rle_process_steps() as $s): ?><li class="process-step"><span class="process-num"><?php echo esc_html($s['n']); ?></span><h3><?php echo esc_html($s['title']); ?></h3><p><?php echo esc_html($s['text']); ?></p></li><?php endforeach; ?></ol></div></section><?php
}

function rle_field_gallery($title = 'Sahadan ve depodan gerçek kareler.', $eyebrow = 'SAHA GÖRSELLERİ') {
    $photos = rle_field_photos();
    ?><section class="section wrap" aria-labelledby="field-title"><?php rle_section_head($eyebrow, $title, 'Kurulumdan önce kabinler depoda test edilir, flight case’lerle taşınır ve sahada kurulur.', 'field-title'); ?><div class="field-gallery" data-lightbox-group><?php foreach ($photos as $i => $ph): ?><figure class="field-item field-item--<?php echo (int) $i; ?>"><?php echo rle_img($ph['img'], $ph['alt'], $i === 0 ? '(max-width: 760px) 92vw, 60vw' : '(max-width: 760px) 46vw, 30vw'); ?><figcaption><?php echo esc_html($ph['caption']); ?></figcaption></figure><?php endforeach; ?></div></section><?php
}

function rle_calc_teaser() {
    ?><section class="section wrap" aria-labelledby="calc-teaser-title"><div class="calc-teaser" data-mini-calc><div class="calc-teaser-copy"><p class="eyebrow">ÜCRETSİZ ARAÇ</p><h2 id="calc-teaser-title">Hangi piksel aralığı size uygun?</h2><p>En yakın izleyicinin ekrana uzaklığını girin; başlangıç için önerilen piksel aralığını ve örnek ürün ailesini görün.</p><a class="text-link" href="<?php echo rle_link('led-ekran-hesaplama'); ?>">Tam hesaplama aracını açın <?php echo rle_icon('arrow'); ?></a></div><div class="calc-teaser-tool"><label for="mini-distance">En yakın izleme mesafesi</label><div class="range-row"><input id="mini-distance" type="range" min="0.5" max="20" step="0.5" value="3"><output for="mini-distance" data-mini-out>3 m</output></div><div class="mini-result" aria-live="polite"><div><span>Önerilen piksel aralığı</span><strong data-mini-pitch>P2.6 – P3.9</strong></div><div><span>Başlangıç serisi</span><strong data-mini-series>Rental LED / AIR</strong></div></div><p class="small muted">Yaklaşık başlangıç değeridir; içerik ve model belgesiyle doğrulanır.</p></div></div></section><?php
}

function rle_latest_posts($limit = 3, $exclude = array()) {
    $posts = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => $limit, 'exclude' => $exclude));
    if (!$posts) return;
    ?><section class="section wrap" aria-labelledby="posts-title"><?php rle_section_head('BİLGİ MERKEZİ', 'Son yazılar', '<a class="text-link" href="' . esc_url(rle_navigation_url('blog-sayfasi')) . '">Tüm yazılar →</a>', 'posts-title'); ?><div class="blog-grid"><?php foreach ($posts as $post) rle_blog_card($post, 'h3'); ?></div></section><?php
}

function rle_reading_minutes($post) {
    $words = count(preg_split('/\s+/u', trim(wp_strip_all_tags($post->post_content))));
    return max(1, (int) round($words / 200));
}

function rle_blog_card($post, $heading = 'h2', $featured = false) {
    $cats = get_the_category($post->ID);
    $cat = $cats ? $cats[0]->name : 'LED Ekran';
    ?><article class="blog-card<?php echo $featured ? ' blog-card--featured' : ''; ?>" data-cat="<?php echo esc_attr(sanitize_title($cat)); ?>"><a class="blog-card-media" href="<?php echo esc_url(get_permalink($post)); ?>" tabindex="-1" aria-hidden="true"><?php if (has_post_thumbnail($post)): echo get_the_post_thumbnail($post, $featured ? 'large' : 'medium_large', array('alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => $featured ? '(max-width: 900px) 92vw, 60vw' : '(max-width: 640px) 92vw, 380px')); else: ?><span class="blog-card-placeholder">LED</span><?php endif; ?></a><div class="blog-card-body"><p class="blog-card-meta"><span class="blog-cat"><?php echo esc_html($cat); ?></span><time datetime="<?php echo esc_attr(get_the_date('c', $post)); ?>"><?php echo esc_html(get_the_date('j F Y', $post)); ?></time><span><?php echo esc_html(rle_reading_minutes($post)); ?> dk</span></p><<?php echo $heading; ?> class="blog-card-title"><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo esc_html(get_the_title($post)); ?></a></<?php echo $heading; ?>><p class="blog-card-excerpt"><?php echo esc_html(wp_trim_words(wp_strip_all_tags($post->post_excerpt ?: $post->post_content), $featured ? 40 : 22)); ?></p></div></article><?php
}

/** Normalise a legacy spec table: header row → thead, drop running "No" column. */
function rle_normalise_table($table) {
    if (!$table || !is_array($table[0])) return null;
    $head = $table[0];
    $rows = array_slice($table, 1);
    $drop = isset($head[0]) && in_array(trim(rtrim($head[0], '.')), array('No', 'Sıra'), true);
    if ($drop) {
        $head = array_slice($head, 1);
        foreach ($rows as $k => $r) $rows[$k] = array_slice($r, 1);
    }
    $rows = array_values(array_filter($rows, function ($r) { return trim(implode('', $r)) !== ''; }));
    $caption = '';
    foreach ($rows as $r) {
        if (count($head) === 2 && preg_match('/pitch|piksel aral/i', $r[0]) && !empty($r[1])) { $caption = $r[1]; break; }
    }
    return array('head' => $head, 'rows' => $rows, 'caption' => $caption);
}

function rle_spec_tables($slug, $name) {
    $content = rle_legacy_content($slug);
    if (empty($content['tables'])) return;
    $tables = array();
    foreach ($content['tables'] as $t) { $n = rle_normalise_table($t); if ($n && $n['rows']) $tables[] = $n; }
    if (!$tables) return;
    ?><section class="section wrap spec-section" id="teknik-tablo" aria-labelledby="spec-title"><?php rle_section_head('TEKNİK TABLOLAR', 'Model ve kabin verileri', 'Üretici belgelerinden derlenen değerler. Seçilen model ve güncel belge ile teklif aşamasında doğrulanır.', 'spec-title'); ?>
    <?php foreach ($tables as $i => $t): $long = count($t['rows']) > 12; ?>
    <figure class="spec-table<?php echo $long ? ' is-collapsible' : ''; ?>" data-spec>
        <figcaption><?php echo esc_html($name . ' — teknik tablo ' . ($i + 1) . ($t['caption'] ? ' · ' . $t['caption'] : '')); ?><span><?php echo esc_html(count($t['rows'])); ?> özellik</span></figcaption>
        <div class="table-scroll" tabindex="0" role="region" aria-label="<?php echo esc_attr($name . ' teknik tablo ' . ($i + 1)); ?>"><table class="spec"><thead><tr><?php foreach ($t['head'] as $h): ?><th scope="col"><?php echo esc_html($h); ?></th><?php endforeach; ?></tr></thead><tbody><?php foreach ($t['rows'] as $r): ?><tr><?php foreach ($r as $j => $cell): ?><?php if ($j === 0): ?><th scope="row"><?php echo esc_html($cell); ?></th><?php else: ?><td><?php echo esc_html($cell); ?></td><?php endif; ?><?php endforeach; ?></tr><?php endforeach; ?></tbody></table></div>
        <?php if ($long): ?><button class="spec-toggle" type="button" aria-expanded="false">Tüm özellikleri göster (<?php echo esc_html(count($t['rows'])); ?>)</button><?php endif; ?>
    </figure>
    <?php endforeach; ?></section><?php
}

function rle_legacy_sections($slug) {
    $content = rle_legacy_content($slug);
    if (empty($content['sections'])) return;
    ?><section class="section wrap" aria-labelledby="detail-title"><?php rle_section_head('TEKNİK DETAYLAR', 'Kullanım senaryoları ve avantajlar', '', 'detail-title'); ?><div class="detail-grid"><?php foreach ($content['sections'] as $i => $section): $title = trim($section['title']); if (preg_match('/^\d+\.?$/', $title)) $title = 'Uygulama notu ' . $title; ?><article class="detail-card"><span class="detail-index"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span><h3><?php echo esc_html(rtrim($title, '.')); ?></h3><?php foreach ($section['text'] as $text): ?><p><?php echo esc_html(trim($text)); ?></p><?php endforeach; ?></article><?php endforeach; ?></div></section><?php
}

function rle_product_slider($product, $slug) {
    $slides = rle_product_gallery($slug);
    if (!$slides) {
        $key = rle_img_key_for_asset(isset($product['image']) ? $product['image'] : '');
        if ($key) $slides = array(array($key, $product['name'] . ' ürün görünümü'));
    }
    if (!$slides) return;
    ?><section class="product-slider" data-rle-slider aria-roledescription="carousel" aria-label="<?php echo esc_attr($product['name'] . ' görselleri'); ?>"><div class="product-slider-track"><?php foreach ($slides as $i => $s): ?><figure class="product-slider-slide"<?php echo $i > 0 ? ' hidden' : ''; ?> aria-roledescription="slide" aria-label="<?php echo esc_attr(($i + 1) . ' / ' . count($slides)); ?>"><?php echo rle_img($s[0], $s[1], '(max-width: 900px) 92vw, 600px', $i === 0 ? array('fetchpriority' => 'high', 'loading' => null) : array()); ?></figure><?php endforeach; ?></div><?php if (count($slides) > 1): ?><div class="product-slider-controls"><button class="slider-button" type="button" data-slider-prev aria-label="Önceki görsel"><?php echo rle_icon('arrow', 'flip'); ?></button><span class="slider-count" data-slider-count>1 / <?php echo esc_html(count($slides)); ?></span><button class="slider-button" type="button" data-slider-next aria-label="Sonraki görsel"><?php echo rle_icon('arrow'); ?></button></div><div class="slider-thumbs"><?php foreach ($slides as $i => $s): ?><button type="button" data-slider-dot="<?php echo esc_attr($i); ?>" aria-label="<?php echo esc_attr(($i + 1) . '. görsel'); ?>"<?php echo $i === 0 ? ' aria-current="true"' : ''; ?>><img src="<?php echo esc_url(rle_img_url($s[0], 480)); ?>" alt="" width="96" height="64" loading="lazy" decoding="async"></button><?php endforeach; ?></div><?php endif; ?></section><?php
}

function rle_render_404_body() {
    ?><section class="page-hero wrap not-found"><p class="eyebrow">HATA 404</p><h1>Aradığınız sayfa taşınmış olabilir.</h1><p class="page-lead">Bağlantı eski siteden kalmış ya da yanlış yazılmış olabilir. Aşağıdaki sayfalardan devam edebilir veya bize doğrudan ulaşabilirsiniz.</p><div class="actions"><a class="button" href="<?php echo rle_link(''); ?>">Ana sayfa <?php echo rle_icon('arrow'); ?></a><a class="button button--ghost" href="<?php echo rle_link('urunlerimiz'); ?>">LED ekran modelleri</a><a class="text-link" href="<?php echo rle_link('iletisim'); ?>">İletişim →</a></div></section><section class="section wrap compact"><div class="product-grid"><?php rle_cards(); ?></div></section><?php
}
