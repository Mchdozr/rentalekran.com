<?php
defined('ABSPATH') || exit;

function rle_contact_redirect($route, $status) {
    $url = rle_navigation_url($route);
    $url = add_query_arg($status === 'ok' ? 'rle_sent' : 'rle_error', '1', $url);
    wp_safe_redirect($url . '#planlayici');
    exit;
}

/** Old URLs Google still requests: send them to the current page on the same topic. */
function rle_legacy_redirect_target($path) {
    $map = array(
        'ornek-sayfa' => '/',
        'elementor-3277' => '/transparan-led-ekran/',
        'blog' => '/blog-sayfasi/',
        'dub-serisi-rental-ekran' => '/rental-led-ekran/',
        'ali-serisi-rental-ekran' => '/rental-led-ekran/',
        'meg-serisi-rental-ekran' => '/rental-led-ekran/',
        'miz-serisi-rental-ekran' => '/rental-led-ekran/',
        'dogru-led-ekrani-secme-rehberi' => '/led-ekran-secim-rehberi/',
        'led-kontrol-kartlari-ile-icerik-yonetimi' => '/led-ekran-kontrol-sistemi-secimi/',
        'rgb-led-panellerin-avantajlari' => '/urunlerimiz/',
        'kurumsal-etkinliklerde-led-ekran-kullanimi-profesyonel-sunum-rehberi' => '/konferans-toplanti-led-ekran/',
        'led-ekran-icerigi-nasil-hazirlanir' => '/led-ekran-secim-rehberi/',
        'led-ekran-mi-projeksiyon-mu-dogru-secim-nasil-yapilir' => '/led-ekran-secim-rehberi/',
        'led-ekran-turleri-ve-kullanim-alanlari' => '/urunlerimiz/',
        'pixel-araligi-pitch-kavrami' => '/piksel-araligi-nedir-led-ekran/',
        'led-ekran-teknolojisi-ve-gelecegii' => '/led-ekran-sozlugu/',
        'colorlight-a35' => '/led-ekran-kontrol-sistemi-secimi/',
        'colorlight-e80' => '/led-ekran-kontrol-sistemi-secimi/',
    );
    if (isset($map[$path])) return $map[$path];
    $slug = basename($path);
    if (isset($map[$slug]) && preg_match('#^[0-9]{4}/#', $path)) return $map[$slug];
    if (preg_match('#^(?:blog/)?page/[0-9]+$#', $path) || preg_match('#^[0-9]+$#', $path)) return '/blog-sayfasi/';
    if (preg_match('#^[0-9]{4}(?:/[0-9]{2}(?:/[0-9]{2})?)?$#', $path)) return '/blog-sayfasi/';
    if (strpos($path, 'category/') === 0) return '/blog-sayfasi/';
    if ($path === 'author' || strpos($path, 'author/') === 0) return '/hakkimizda/';
    if ($path === 'portfolio' || strpos($path, 'portfolio/') === 0 || strpos($path, 'portfolio-category/') === 0) return '/case-studies/';
    if (strpos($path, 'metform-form/') === 0) return '/iletisim/';
    if (strpos($path, 'liquid-archives/') === 0 || strpos($path, 'liquid-title-wrapper/') === 0) return '/';
    return '';
}

add_action('template_redirect', function () {
    if (!rle_enabled()) return;
    $path = trim((string) ($GLOBALS['wp']->request ?? ''), '/');
    $target = rle_legacy_redirect_target($path);
    if ($target !== '') {
        wp_safe_redirect(home_url($target), 301);
        exit;
    }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || empty($_POST['rle_contact'])) return;
    $route = rle_route();
    if (!in_array($route, array('iletisim', 'led-ekran-teklif'), true)) return;
    if (!empty($_POST['rle_website'])) {
        rle_contact_redirect($route, 'ok');
    }
    if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'rle_contact')) {
        rle_contact_redirect($route, 'error');
    }
    $ip = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : '0';
    $key = 'rle_mail_' . md5($ip);
    $hits = (int) get_transient($key);
    if ($hits >= 5) {
        rle_contact_redirect($route, 'error');
    }
    $name = sanitize_text_field(wp_unslash(isset($_POST['contact_name']) ? $_POST['contact_name'] : ''));
    $phone = sanitize_text_field(wp_unslash(isset($_POST['contact_phone']) ? $_POST['contact_phone'] : ''));
    $email = sanitize_email(wp_unslash(isset($_POST['contact_email']) ? $_POST['contact_email'] : ''));
    $product = sanitize_text_field(wp_unslash(isset($_POST['product']) ? $_POST['product'] : ''));
    $request = sanitize_text_field(wp_unslash(isset($_POST['request']) ? $_POST['request'] : ''));
    $environment = sanitize_text_field(wp_unslash(isset($_POST['environment']) ? $_POST['environment'] : ''));
    $city = sanitize_text_field(wp_unslash(isset($_POST['city']) ? $_POST['city'] : ''));
    $width = sanitize_text_field(wp_unslash(isset($_POST['width']) ? $_POST['width'] : ''));
    $height = sanitize_text_field(wp_unslash(isset($_POST['height']) ? $_POST['height'] : ''));
    $distance = sanitize_text_field(wp_unslash(isset($_POST['distance']) ? $_POST['distance'] : ''));
    $date = sanitize_text_field(wp_unslash(isset($_POST['date']) ? $_POST['date'] : ''));
    $note = sanitize_textarea_field(wp_unslash(isset($_POST['note']) ? $_POST['note'] : ''));
    if ($name === '' || !is_email($email) || strlen(preg_replace('/\D/', '', $phone)) < 8) {
        rle_contact_redirect($route, 'error');
    }
    $product_label = $product;
    foreach (rle_products() as $item) {
        if ($item['slug'] === $product) {
            $product_label = $item['name'];
            break;
        }
    }
    if ($product === 'kararsiz') $product_label = 'Seçim için destek istiyorum';
    $settings = rle_settings();
    $body = implode("\n", array(
        'Yeni LED ekran teklif talebi',
        'Ad: ' . $name,
        'Telefon: ' . $phone,
        'E-posta: ' . $email,
        'Ürün: ' . $product_label,
        'Talep: ' . $request,
        'Ortam: ' . $environment,
        'Şehir: ' . ($city !== '' ? $city : 'Belirtilmedi'),
        'Ölçü: ' . $width . ' × ' . $height . ' m',
        'İzleme mesafesi: ' . ($distance !== '' ? $distance : 'Belirtilmedi'),
        'Tarih / süre: ' . ($date !== '' ? $date : 'Belirtilmedi'),
        'Not: ' . ($note !== '' ? $note : 'Yok'),
        'Sayfa: ' . $route,
    ));
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $name . ' <' . $email . '>',
    );
    $sent = wp_mail($settings['email'], 'LED ekran teklif talebi — ' . $name, $body, $headers);
    set_transient($key, $hits + 1, HOUR_IN_SECONDS);
    rle_contact_redirect($route, $sent ? 'ok' : 'error');
}, 2);

function rle_contact_notice() {
    if (isset($_GET['rle_sent'])) {
        echo '<p class="rle-notice ok" role="status" data-track-sent>Talebiniz iletildi. Teknik ekibimiz en kısa sürede dönüş yapacak.</p>';
        return;
    }
    if (isset($_GET['rle_error'])) {
        echo '<p class="rle-notice err" role="alert">Talep gönderilemedi. Ad, telefon ve e-postayı kontrol edip tekrar deneyin veya doğrudan arayın.</p>';
    }
}
