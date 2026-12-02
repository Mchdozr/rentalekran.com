<?php
defined('ABSPATH') || exit;

function rle_shell_active() {
    if (!rle_enabled() || rle_original()) return false;
    if (rle_route() !== null) return true;
    if (is_404()) return true;
    return is_singular('post') && !is_attachment();
}

function rle_icon($name, $class = '') {
    return '<svg class="icon ' . esc_attr($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . esc_attr($name) . '"></use></svg>';
}

function rle_icon_sprite() {
    ?><svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h13M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
<symbol id="i-out" viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
<symbol id="i-chev" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
<symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
<symbol id="i-wa" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2m0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2m4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.8-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .1-1.3c0-.1-.2-.2-.4-.3"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><path d="M3 6h18v12H3zM3 7l9 6 9-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></symbol>
<symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="9" r="2.5" fill="none" stroke="currentColor" stroke-width="2"/></symbol>
<symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
<symbol id="i-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
<symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4.5 4.5L19 7" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
<symbol id="i-calc" viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M8 7h8M8 12h2M14 12h2M8 16h2M14 16h2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
<symbol id="i-book" viewBox="0 0 24 24"><path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2zM4 21V5M8 7h7" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></symbol>
<symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 7v5l3 2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></symbol>
<symbol id="i-grid" viewBox="0 0 24 24"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></symbol>
</svg><?php
}

function rle_nav_products() {
    $items = array();
    foreach (rle_products() as $p) {
        $key = rle_img_key_for_asset(isset($p['image']) ? $p['image'] : '');
        $items[] = array('slug' => $p['slug'], 'name' => $p['name'], 'tag' => $p['tag'], 'img' => $key);
    }
    return $items;
}

function rle_render_header() {
    $settings = rle_settings();
    $route = rle_route();
    $tel = preg_replace('/[^+0-9]/', '', $settings['phone']);
    $current = function ($slug) use ($route) { return $route === $slug ? ' aria-current="page"' : ''; };
    ?>
<header class="site-header" data-header>
    <div class="header-bar wrap">
        <a class="brand" href="<?php echo rle_link(''); ?>" aria-label="Rental Ekran ana sayfa"><?php echo rle_logo_img('brand-logo'); ?></a>
        <nav id="main-nav" class="main-nav" aria-label="Ana gezinme">
            <ul class="nav-list">
                <li class="nav-item has-drop has-mega">
                    <button class="nav-trigger" type="button" aria-expanded="false" aria-controls="drop-products">Ürünler <span class="nav-badge"><?php echo esc_html(count(rle_products())); ?></span><?php echo rle_icon('chev', 'chev'); ?></button>
                    <div class="nav-drop mega" id="drop-products">
                        <div class="mega-grid">
                            <?php foreach (rle_nav_products() as $p): ?>
                            <a class="mega-card" href="<?php echo rle_link($p['slug']); ?>"<?php echo $current($p['slug']); ?>>
                                <span class="mega-thumb"><?php echo $p['img'] ? rle_img($p['img'], '', '96px', array('width' => null)) : ''; ?></span>
                                <span><strong><?php echo esc_html($p['name']); ?></strong><small><?php echo esc_html($p['tag']); ?></small></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <div class="mega-side">
                            <a class="mega-link" href="<?php echo rle_link('urunlerimiz'); ?>"><?php echo rle_icon('grid'); ?> Tüm modelleri karşılaştırın</a>
                            <a class="mega-link" href="<?php echo rle_link('led-ekran-hesaplama'); ?>"><?php echo rle_icon('calc'); ?> LED ekran hesaplama</a>
                            <a class="mega-link" href="https://drive.google.com/file/d/17NBv7dyLgH8kbWdPiN_vM-fTWF9a3VF5/view" target="_blank" rel="noopener"><?php echo rle_icon('book'); ?> Stadium Screen dokümanı <?php echo rle_icon('out'); ?></a>
                            <p class="mega-note">Hangi seri size uygun? <a href="<?php echo rle_link('led-ekran-secim-rehberi'); ?>">Seçim rehberi →</a></p>
                        </div>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link" href="<?php echo rle_link('led-ekran-kiralama'); ?>"<?php echo $current('led-ekran-kiralama'); ?>>Kiralama</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo rle_link('led-ekran-satisi'); ?>"<?php echo $current('led-ekran-satisi'); ?>>Satış</a></li>
                <li class="nav-item has-drop">
                    <button class="nav-trigger" type="button" aria-expanded="false" aria-controls="drop-guides">Rehberler<?php echo rle_icon('chev', 'chev'); ?></button>
                    <div class="nav-drop" id="drop-guides">
                        <a href="<?php echo rle_link('led-ekran-secim-rehberi'); ?>"<?php echo $current('led-ekran-secim-rehberi'); ?>><strong>LED ekran seçim rehberi</strong><small>Ölçü, piksel aralığı, mekân</small></a>
                        <a href="<?php echo rle_link('led-ekran-fiyatlari'); ?>"<?php echo $current('led-ekran-fiyatlari'); ?>><strong>LED ekran fiyatları</strong><small>Teklifi belirleyen kalemler</small></a>
                        <a href="<?php echo rle_link('ic-mekan-dis-mekan-led-ekran'); ?>"<?php echo $current('ic-mekan-dis-mekan-led-ekran'); ?>><strong>İç / dış mekân farkları</strong><small>Parlaklık, IP, montaj</small></a>
                        <a href="<?php echo rle_link('led-ekran-hesaplama'); ?>"<?php echo $current('led-ekran-hesaplama'); ?>><strong>Hesaplama aracı</strong><small>Çözünürlük, kabin, güç</small></a>
                        <a href="<?php echo rle_link('led-ekran-sozlugu'); ?>"<?php echo $current('led-ekran-sozlugu'); ?>><strong>LED ekran sözlüğü</strong><small>30 terim, sade Türkçe</small></a>
                        <a href="<?php echo rle_link('sik-sorulan-sorular'); ?>"<?php echo $current('sik-sorulan-sorular'); ?>><strong>Sık sorulan sorular</strong><small>Kısa ve net yanıtlar</small></a>
                        <a href="<?php echo rle_link('blog-sayfasi'); ?>"<?php echo $current('blog-sayfasi'); ?>><strong>Blog</strong><small>Uygulama ve teknik yazılar</small></a>
                    </div>
                </li>
                <li class="nav-item has-drop">
                    <button class="nav-trigger" type="button" aria-expanded="false" aria-controls="drop-corp">Kurumsal<?php echo rle_icon('chev', 'chev'); ?></button>
                    <div class="nav-drop" id="drop-corp">
                        <a href="<?php echo rle_link('hakkimizda'); ?>"<?php echo $current('hakkimizda'); ?>><strong>Hakkımızda</strong></a>
                        <a href="<?php echo rle_link('services'); ?>"<?php echo $current('services'); ?>><strong>Hizmetler</strong></a>
                        <a href="<?php echo rle_link('case-studies'); ?>"<?php echo $current('case-studies'); ?>><strong>Uygulama alanları</strong></a>
                        <a href="<?php echo rle_link('shipment'); ?>"<?php echo $current('shipment'); ?>><strong>Sevkiyat ve kurulum</strong></a>
                        <a href="<?php echo rle_link('istanbul-led-ekran'); ?>"<?php echo $current('istanbul-led-ekran'); ?>><strong>İstanbul LED ekran</strong></a>
                        <a href="<?php echo rle_link('partners'); ?>"<?php echo $current('partners'); ?>><strong>İş ortaklığı</strong></a>
                        <a href="<?php echo rle_link('firma-bilgilerimiz'); ?>"<?php echo $current('firma-bilgilerimiz'); ?>><strong>Firma bilgileri</strong></a>
                        <a href="<?php echo rle_link('iletisim'); ?>"<?php echo $current('iletisim'); ?>><strong>İletişim</strong></a>
                    </div>
                </li>
            </ul>
            <div class="nav-mobile-contact">
                <a class="button" href="<?php echo rle_link('iletisim'); ?>#planlayici">Ücretsiz teklif alın <?php echo rle_icon('arrow'); ?></a>
                <a class="button button--ghost" href="tel:<?php echo esc_attr($tel); ?>"><?php echo rle_icon('phone'); ?> <?php echo esc_html($settings['phone']); ?></a>
            </div>
        </nav>
        <div class="header-actions">
            <a class="header-phone" href="tel:<?php echo esc_attr($tel); ?>"><?php echo rle_icon('phone'); ?><span><?php echo esc_html($settings['phone']); ?></span></a>
            <a class="button button--sm header-cta" href="<?php echo rle_link('iletisim'); ?>#planlayici">Teklif alın</a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Menüyü aç"><?php echo rle_icon('menu', 'i-open') . rle_icon('close', 'i-close'); ?></button>
        </div>
    </div>
</header>
    <?php
}

function rle_render_footer() {
    $settings = rle_settings();
    $company = rle_company();
    $tel = preg_replace('/[^+0-9]/', '', $settings['phone']);
    $wa = 'https://wa.me/' . $settings['whatsapp'] . '?text=' . rawurlencode('Merhaba, LED ekran projem için bilgi almak istiyorum.');
    ?>
<footer class="site-footer">
    <div class="footer-cta wrap">
        <div>
            <p class="eyebrow eyebrow--light">HIZLI İLETİŞİM</p>
            <p class="footer-cta-title">Bir telefon<br>uzağınızdayız.</p>
        </div>
        <div class="footer-cta-actions">
            <a class="button button--light" href="<?php echo rle_link('iletisim'); ?>#planlayici">Teklif formu <?php echo rle_icon('arrow'); ?></a>
            <a class="button button--outline-light" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener" data-track="whatsapp"><?php echo rle_icon('wa'); ?> WhatsApp</a>
            <a class="button button--outline-light" href="tel:<?php echo esc_attr($tel); ?>" data-track="phone"><?php echo rle_icon('phone'); ?> Hemen arayın</a>
        </div>
    </div>
    <div class="footer-grid wrap">
        <section class="footer-brand" aria-label="Rental Ekran">
            <a class="brand brand--light" href="<?php echo rle_link(''); ?>"><?php echo rle_logo_img('brand-logo', false); ?></a>
            <p>Rental Ekran; sahne, fuar, mağaza ve kurumsal mekânlar için LED ekran satış ve kiralama projelerinde doğru ekranı birlikte belirler. İstanbul Şişli merkezli, Türkiye geneli.</p>
            <address class="footer-nap">
                <a href="<?php echo esc_url(rle_map_url()); ?>" target="_blank" rel="noopener"><?php echo rle_icon('pin'); ?><span><?php echo esc_html($settings['address']); ?></span></a>
                <?php foreach (rle_phones() as $phone): ?><a href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>"><?php echo rle_icon('phone'); ?><span><?php echo esc_html($phone); ?></span></a><?php endforeach; ?>
                <a href="mailto:<?php echo esc_attr($settings['email']); ?>"><?php echo rle_icon('mail'); ?><span><?php echo esc_html($settings['email']); ?></span></a>
            </address>
        </section>
        <nav class="footer-col" aria-label="Ürünler">
            <p class="footer-title">Ürünler</p>
            <?php foreach (rle_products() as $p): ?><a href="<?php echo rle_link($p['slug']); ?>"><?php echo esc_html($p['name']); ?></a><?php endforeach; ?>
            <a href="<?php echo rle_link('urunlerimiz'); ?>">Tüm modeller</a>
        </nav>
        <nav class="footer-col" aria-label="Hizmetler">
            <p class="footer-title">Hizmetler</p>
            <a href="<?php echo rle_link('led-ekran-kiralama'); ?>">LED ekran kiralama</a>
            <a href="<?php echo rle_link('led-ekran-satisi'); ?>">LED ekran satışı</a>
            <a href="<?php echo rle_link('istanbul-led-ekran'); ?>">İstanbul LED ekran</a>
            <a href="<?php echo rle_link('services'); ?>">Keşif, kurulum, destek</a>
            <a href="<?php echo rle_link('shipment'); ?>">Sevkiyat ve söküm</a>
            <a href="<?php echo rle_link('case-studies'); ?>">Uygulama alanları</a>
        </nav>
        <nav class="footer-col" aria-label="Rehberler">
            <p class="footer-title">Bilgi merkezi</p>
            <a href="<?php echo rle_link('led-ekran-hesaplama'); ?>">LED ekran hesaplama</a>
            <a href="<?php echo rle_link('led-ekran-secim-rehberi'); ?>">Seçim rehberi</a>
            <a href="<?php echo rle_link('led-ekran-fiyatlari'); ?>">LED ekran fiyatları</a>
            <a href="<?php echo rle_link('ic-mekan-dis-mekan-led-ekran'); ?>">İç / dış mekân</a>
            <a href="<?php echo rle_link('led-ekran-sozlugu'); ?>">LED ekran sözlüğü</a>
            <a href="<?php echo rle_link('sik-sorulan-sorular'); ?>">Sık sorulan sorular</a>
            <a href="<?php echo rle_link('blog-sayfasi'); ?>">Blog</a>
        </nav>
        <nav class="footer-col" aria-label="Kurumsal">
            <p class="footer-title">Kurumsal</p>
            <a href="<?php echo rle_link('hakkimizda'); ?>">Hakkımızda</a>
            <a href="<?php echo rle_link('firma-bilgilerimiz'); ?>">Firma bilgileri</a>
            <a href="<?php echo rle_link('partners'); ?>">İş ortaklığı</a>
            <a href="<?php echo rle_link('iletisim'); ?>">İletişim</a>
            <a href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener">WhatsApp hattı</a>
        </nav>
    </div>
    <div class="footer-bottom wrap">
        <span>© <?php echo esc_html(wp_date('Y')); ?> Rental Ekran · <?php echo esc_html($company['legal']); ?></span>
        <span>İstanbul merkezli · Türkiye geneli LED ekran satış ve kiralama</span>
    </div>
</footer>
<nav class="action-bar" aria-label="Hızlı iletişim">
    <a href="tel:<?php echo esc_attr($tel); ?>" data-track="phone"><?php echo rle_icon('phone'); ?><span>Ara</span></a>
    <a href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener" data-track="whatsapp"><?php echo rle_icon('wa'); ?><span>WhatsApp</span></a>
    <a class="action-primary" href="<?php echo rle_link('iletisim'); ?>#planlayici"><span>Teklif alın</span><?php echo rle_icon('arrow'); ?></a>
</nav>
<a class="wa-float" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener" aria-label="WhatsApp ile yazın" data-track="whatsapp"><?php echo rle_icon('wa'); ?></a>
    <?php
}

function rle_render_shell_open() {
    $route = rle_route();
    $body = 'rle-site';
    if ($route !== null) $body .= ' rle-route-' . ($route === '' ? 'home' : sanitize_html_class($route));
    elseif (is_singular('post')) $body .= ' rle-post';
    elseif (is_404()) $body .= ' rle-404';
    ?><!doctype html><html lang="tr"><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><meta name="theme-color" content="#101114"><meta name="format-detection" content="telephone=no">
<link rel="preload" href="<?php echo esc_url(RLE_URL . 'assets/fonts/inter-latin.woff2'); ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo esc_url(RLE_URL . 'assets/fonts/archivo-latin.woff2'); ?>" as="font" type="font/woff2" crossorigin>
<?php rle_font_faces(); wp_head(); ?></head>
<body class="<?php echo esc_attr($body); ?>"><a class="skip-link" href="#main">İçeriğe geç</a><?php wp_body_open(); rle_icon_sprite(); ?>
    <?php
    rle_render_header();
    echo '<main id="main">';
    if (rle_preview()) {
        echo '<div class="preview-notice wrap">Yönetici önizlemesi — bu görünüm ziyaretçilere açık değildir.</div>';
    }
}

function rle_font_faces() {
    $f = RLE_URL . 'assets/fonts/';
    $latin = 'U+0000-00FF,U+0152-0153,U+2000-206F,U+20BA,U+2122,U+2190-2199,U+2212,U+2215,U+2264-2265';
    $tr = 'U+011E-011F,U+0130-0131,U+015E-015F';
    $css = '';
    foreach (array(array('Inter', 'inter', '400 700', ''), array('Archivo', 'archivo', '500 800', 'font-stretch:75% 100%;')) as $font) {
        foreach (array(array('latin', $latin), array('tr', $tr)) as $sub) {
            $css .= '@font-face{font-family:"' . $font[0] . '";src:url(' . esc_url($f . $font[1] . '-' . $sub[0] . '.woff2') . ') format("woff2");font-weight:' . $font[2] . ';' . $font[3] . 'font-style:normal;font-display:swap;unicode-range:' . $sub[1] . '}';
        }
    }
    echo '<style id="rle-fonts">' . $css . '</style>' . "\n";
}

function rle_render_shell_close() {
    echo '</main>';
    rle_render_footer();
    wp_footer();
    echo '</body></html>';
}

/**
 * Third-party footer output (Elementor popups, floating widgets, chat buttons)
 * is built for the old theme and renders unstyled inside this shell. Keep only
 * WordPress core output and this plugin's own hooks.
 */
function rle_clean_foreign_hooks() {
    if (!rle_shell_active()) return;
    global $wp_filter;
    $allowed = array('wp_print_footer_scripts', 'wp_admin_bar_render', 'wp_print_speculation_rules', 'wp_maybe_inline_styles', 'the_block_template_skip_link', 'wp_enqueue_stored_styles', 'print_footer_scripts');
    foreach (array('wp_footer', 'wp_body_open') as $hook) {
        if (empty($wp_filter[$hook])) continue;
        foreach ($wp_filter[$hook]->callbacks as $priority => $callbacks) {
            foreach ($callbacks as $id => $cb) {
                $fn = $cb['function'];
                $keep = false;
                if (is_string($fn) && (in_array($fn, $allowed, true) || strpos($fn, 'rle_') === 0)) $keep = true;
                if ($fn instanceof Closure) {
                    $ref = new ReflectionFunction($fn);
                    if (strpos(wp_normalize_path((string) $ref->getFileName()), wp_normalize_path(RLE_DIR)) === 0) $keep = true;
                }
                if (!$keep) {
                    // Keep analytics, tag managers and consent banners from other plugins.
                    $label = is_string($fn) ? $fn : (is_array($fn) ? (is_object($fn[0]) ? get_class($fn[0]) : (string) $fn[0]) . '::' . $fn[1] : '');
                    if ($fn instanceof Closure) { $ref = new ReflectionFunction($fn); $label = (string) $ref->getFileName(); }
                    if (preg_match('/gtag|analytics|tag_?manager|gtm|sitekit|site-kit|cookie|consent|kvkk|gdpr|pixel|clarity|hotjar|yandex|metrica/i', $label)) $keep = true;
                }
                if (!$keep) remove_action($hook, $fn, $priority);
            }
        }
    }
}
add_action('template_redirect', 'rle_clean_foreign_hooks', 99);

/** Late pass: drop any style/script another plugin queued after our cleanup. */
function rle_late_dequeue() {
    if (!rle_shell_active()) return;
    global $wp_styles, $wp_scripts;
    $keep_styles = array('rle-site', 'admin-bar', 'dashicons');
    $keep_scripts = array('rle-planner', 'admin-bar');
    if ($wp_styles) foreach ((array) $wp_styles->queue as $h) if (!in_array($h, $keep_styles, true)) wp_dequeue_style($h);
    if ($wp_scripts) foreach ((array) $wp_scripts->queue as $h) if (!in_array($h, $keep_scripts, true)) wp_dequeue_script($h);
}
add_action('wp_print_styles', 'rle_late_dequeue', 0);
add_action('wp_print_footer_scripts', 'rle_late_dequeue', 0);
add_action('wp_footer', 'rle_late_dequeue', 0);
