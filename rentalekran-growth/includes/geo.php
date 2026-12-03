<?php
defined('ABSPATH') || exit;

/**
 * Generative-engine optimisation (GEO): machine-readable summaries for AI
 * search/answer engines (llms.txt convention) and an explicit robots policy.
 */

function rle_llms_text($full = false) {
    $s = rle_settings();
    $c = rle_company();
    $answers = rle_quick_answers();
    $out = array();
    $out[] = '# Rental Ekran';
    $out[] = '';
    $out[] = '> ' . $answers[''];
    $out[] = '';
    $out[] = '- Marka: Rental Ekran (' . $c['legal'] . ')';
    $out[] = '- Adres: ' . $s['address'];
    $out[] = '- Telefon: ' . implode(', ', rle_phones());
    $out[] = '- E-posta: ' . $s['email'];
    $out[] = '- Hizmet bölgesi: İstanbul merkezli, Türkiye geneli';
    $out[] = '- Hizmetler: LED ekran satışı, LED ekran kiralama, keşif, kurulum, söküm, teknik destek';
    $out[] = '';
    $out[] = '## Hizmet sayfaları';
    foreach (array('led-ekran-kiralama', 'led-ekran-satisi', 'istanbul-led-ekran', 'services', 'shipment', 'iletisim') as $slug) {
        $r = rle_routes()[$slug];
        $out[] = '- [' . $r['name'] . '](' . rle_canonical_for($slug) . '): ' . $r['description'];
    }
    $out[] = '';
    $out[] = '## Ürün aileleri';
    foreach (rle_products() as $p) {
        $line = '- [' . $p['name'] . '](' . rle_canonical_for($p['slug']) . '): ' . $p['intro'];
        $specs = array();
        foreach ($p['specs'] as $sp) $specs[] = $sp[0] . ': ' . $sp[1];
        $out[] = $line . ' (' . implode('; ', $specs) . ')';
    }
    $out[] = '';
    $out[] = '## Rehberler ve araçlar';
    foreach (array('led-ekran-secim-rehberi', 'led-ekran-fiyatlari', 'ic-mekan-dis-mekan-led-ekran', 'led-ekran-hesaplama', 'led-ekran-sozlugu', 'sik-sorulan-sorular') as $slug) {
        $r = rle_routes()[$slug];
        $out[] = '- [' . $r['name'] . '](' . rle_canonical_for($slug) . '): ' . (isset($answers[$slug]) ? $answers[$slug] : $r['description']);
    }
    $posts = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => $full ? -1 : 12));
    if ($posts) {
        $out[] = '';
        $out[] = '## Blog';
        foreach ($posts as $post) $out[] = '- [' . get_the_title($post) . '](' . get_permalink($post) . '): ' . wp_strip_all_tags($post->post_excerpt);
    }
    if ($full) {
        $out[] = '';
        $out[] = '## Sık sorulan sorular';
        foreach (rle_faq_groups() as $g) {
            foreach (rle_keyword_faqs($g[1]) as $qa) { $out[] = ''; $out[] = '### ' . $qa[0]; $out[] = $qa[1]; }
        }
        foreach (rle_products() as $p) foreach ($p['questions'] as $qa) { $out[] = ''; $out[] = '### ' . $qa[0] . ' (' . $p['name'] . ')'; $out[] = $qa[1]; }
        $out[] = '';
        $out[] = '## LED ekran sözlüğü';
        foreach (rle_glossary() as $t) { $out[] = ''; $out[] = '### ' . $t[0]; $out[] = $t[1]; }
    } else {
        $out[] = '';
        $out[] = '## Optional';
        $out[] = '- [Tam içerik (SSS ve sözlük dahil)](' . home_url('/llms-full.txt') . ')';
        $out[] = '- [Firma bilgileri](' . rle_canonical_for('firma-bilgilerimiz') . ')';
    }
    $out[] = '';
    $out[] = 'Not: Fiyatlar proje kapsamına göre yazılı teklifle verilir; sitede sabit fiyat listesi yoktur. Teknik değerler seçilen modelin güncel belgesiyle doğrulanır.';
    return implode("\n", $out) . "\n";
}

/** IndexNow ownership key (Bing, Yandex, Seznam…). Public by design. */
define('RLE_INDEXNOW_KEY', '017173344d08ab31f42e8cbe8bb469fb');

add_action('parse_request', function ($wp) {
    if (!rle_live()) return;
    $path = trim((string) $wp->request, '/');
    if ($path === RLE_INDEXNOW_KEY . '.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo RLE_INDEXNOW_KEY;
        exit;
    }
    if ($path !== 'llms.txt' && $path !== 'llms-full.txt') return;
    status_header(200);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex');
    header('Cache-Control: public, max-age=3600');
    echo rle_llms_text($path === 'llms-full.txt');
    exit;
}, 1);

add_filter('robots_txt', function ($output, $public) {
    if (!rle_live() || !$public) return $output;
    $lines = array(
        'User-agent: *',
        'Disallow: /wp-admin/',
        'Allow: /wp-admin/admin-ajax.php',
        'Disallow: /?s=',
        'Disallow: /*?rle_original=',
        'Disallow: /*?rle_preview=',
        '',
        '# AI arama ve yanıt motorları: herkese açık içerik serbest',
    );
    foreach (array('GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended', 'Bingbot', 'YandexBot') as $bot) {
        $lines[] = 'User-agent: ' . $bot;
        $lines[] = 'Allow: /';
        $lines[] = 'Disallow: /wp-admin/';
        $lines[] = 'Disallow: /?s=';
        $lines[] = 'Disallow: /*?rle_original=';
        $lines[] = 'Disallow: /*?rle_preview=';
        $lines[] = '';
    }
    $lines[] = 'Sitemap: ' . home_url('/wp-sitemap.xml');
    $lines[] = '# LLM özeti: ' . home_url('/llms.txt');
    return implode("\n", $lines) . "\n";
}, 99, 2);

/** Expose llms.txt to crawlers that look for it in <head>. */
add_action('wp_head', function () {
    if (!rle_shell_active()) return;
    echo '<link rel="alternate" type="text/plain" title="LLM özeti" href="' . esc_url(home_url('/llms.txt')) . '">' . "\n";
}, 7);

/**
 * Tell IndexNow (Bing, Yandex) about the public URLs once per plugin version.
 * Runs only on the production host, after the key file route is registered.
 */
function rle_ping_indexnow() {
    if (!rle_live()) return;
    $host = wp_parse_url(home_url('/'), PHP_URL_HOST);
    if (!is_string($host) || ($host !== 'rentalekran.com' && $host !== 'www.rentalekran.com')) return;
    if (get_option('rle_indexnow_version') === RLE_VERSION) return;
    if (get_transient('rle_indexnow_retry')) return;
    $urls = array();
    foreach (rle_routes() as $slug => $page) {
        if ($slug === 'ornek-sayfa' || $slug === 'elementor-3277' || rle_canonical_target($slug) !== $slug) continue;
        $urls[] = rle_canonical_for($slug);
    }
    foreach (get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 50)) as $post) {
        $urls[] = get_permalink($post);
    }
    $urls = array_values(array_unique(array_filter($urls)));
    if (!$urls) return;
    $response = wp_remote_post('https://api.indexnow.org/indexnow', array(
        'timeout' => 5,
        'headers' => array('Content-Type' => 'application/json; charset=utf-8'),
        'body' => wp_json_encode(array(
            'host' => $host,
            'key' => RLE_INDEXNOW_KEY,
            'keyLocation' => home_url('/' . RLE_INDEXNOW_KEY . '.txt'),
            'urlList' => $urls,
        )),
    ));
    $code = is_wp_error($response) ? 0 : (int) wp_remote_retrieve_response_code($response);
    if ($code === 200 || $code === 202) {
        update_option('rle_indexnow_version', RLE_VERSION);
        return;
    }
    set_transient('rle_indexnow_retry', 1, 15 * MINUTE_IN_SECONDS);
}
add_action('init', 'rle_ping_indexnow', 100);

/** Head cleanup inside the plugin shell. */
add_action('template_redirect', function () {
    if (!rle_shell_active()) return;
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'rest_output_link_wp_head');
}, 5);
