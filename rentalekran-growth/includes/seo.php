<?php
defined('ABSPATH') || exit;
function rle_has_seo_plugin() { return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION') || defined('THE_SEO_FRAMEWORK_VERSION'); }
function rle_description() {
    $route = rle_route();
    if ($route !== null) return rle_routes()[$route]['description'];
    if (is_singular()) {
        $post = get_queried_object();
        $text = $post->post_excerpt ?: wp_strip_all_tags(strip_shortcodes($post->post_content));
        return wp_html_excerpt(preg_replace('/\s+/u', ' ', $text), 155, '…');
    }
    return '';
}
function rle_legacy_seo() {
    $data=array(
        'urunlerimiz'=>array('title'=>'LED Ekran Modelleri | Rental Ekran','description'=>'Rental, Front, AIR / STAR, COB, GOB, Floor ve transparan LED ekran ürünlerini kullanım alanına göre inceleyin.'),
        'iletisim'=>array('title'=>'LED Ekran İletişim | Rental Ekran İstanbul','description'=>'LED ekran satış ve kiralama projeniz için Rental Ekran İstanbul iletişim bilgilerine ulaşın.'),
        'hakkimizda'=>array('title'=>'Hakkımızda | Rental Ekran','description'=>'Rental Ekran hakkında bilgi alın; LED ekran çözümleri ve ürün hizmet alanlarını inceleyin.'),
        'firma-bilgilerimiz'=>array('title'=>'Firma Bilgileri | Rental Ekran','description'=>'Rental Ekran firma ve iletişim bilgilerine ulaşın.'),
        'blog-sayfasi'=>array('title'=>'LED Ekran Blog | Rental Ekran','description'=>'LED ekran teknolojileri, kullanım alanları ve proje seçimi hakkında içerikleri inceleyin.'),
        'rental-led-ekran'=>array('title'=>'Rental LED Ekran | Rental Ekran','description'=>'Rental LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.'),
        'front'=>array('title'=>'Front LED Ekran | Rental Ekran','description'=>'Front LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.'),
        'air-star'=>array('title'=>'AIR / STAR LED Ekran | Rental Ekran','description'=>'AIR / STAR LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.'),
        'cob'=>array('title'=>'COB LED Ekran | Rental Ekran','description'=>'COB LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.'),
        'gob'=>array('title'=>'GOB LED Ekran | Rental Ekran','description'=>'GOB LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.'),
        'floor'=>array('title'=>'Floor Zemin LED Ekran | Rental Ekran','description'=>'Floor zemin LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.'),
        'elementor-3277'=>array('title'=>'Transparan LED Ekran | Rental Ekran','description'=>'Transparan LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.'),
        'transparan-led-ekran'=>array('title'=>'Transparan LED Ekran | Rental Ekran','description'=>'Transparan LED ekran serisinin mevcut ürün, görsel ve teknik tablolarını inceleyin.')
    );
    $post=get_queried_object();
    return is_object($post) && isset($post->post_name,$data[$post->post_name]) ? $data[$post->post_name] : null;
}
add_filter('pre_get_document_title', function ($title) {
    if (rle_shell_active() && is_singular('post')) return get_the_title() . ' | Rental Ekran';
    $meta=rle_route() !== null ? rle_routes()[rle_route()] : rle_legacy_seo();
    return !empty($meta['title']) ? $meta['title'] : $title;
}, 999);
add_filter('wp_robots', function ($robots) {
    if (rle_preview() || (rle_enabled() && (rle_original() || is_search() || is_404() || is_attachment() || is_author() || is_category() || is_tag() || is_tax() || is_date() || is_page(rle_demo_ids())))) {
        $robots['noindex'] = true; unset($robots['index']);
    }
    return $robots;
});
function rle_org_node() {
    $settings = rle_settings(); $home = home_url('/'); $c = rle_company();
    $phone = preg_replace('/[^+0-9]/', '', $settings['phone']);
    $catalog = array();
    foreach (rle_products() as $i => $p) $catalog[] = array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Product', 'name' => $p['name'], 'url' => rle_canonical_for($p['slug'])));
    return array(
        '@type' => array('Organization', 'LocalBusiness'),
        '@id' => $home . '#organization',
        'name' => 'Rental Ekran',
        'alternateName' => 'Rental LED Ekran',
        'legalName' => $c['legal'],
        'taxID' => $c['tax_id'],
        'url' => $home,
        'logo' => array('@type' => 'ImageObject', '@id' => $home . '#logo', 'url' => rle_logo_url(), 'width' => 928, 'height' => 168, 'caption' => 'Rental Ekran'),
        'image' => array(RLE_URL . 'assets/img/og-rental-ekran.jpg', rle_img_url('fuar-led-ekran-stand', 1200), rle_img_url('sahne-led-ekran-acik-hava', 1024)),
        'description' => 'İstanbul Şişli merkezli LED ekran satış ve kiralama firması. Sahne, fuar, vitrin ve kurumsal alanlar için rental, Front, AIR / STAR, COB, GOB, Floor ve transparan LED ekranlar.',
        'telephone' => $settings['phone'],
        'email' => $settings['email'],
        'priceRange' => 'Projeye göre teklif',
        'currenciesAccepted' => 'TRY, USD, EUR',
        'address' => array('@type' => 'PostalAddress', 'streetAddress' => $c['street'], 'addressLocality' => $c['district'], 'addressRegion' => $c['city'], 'postalCode' => $c['postal'], 'addressCountry' => 'TR'),
        'hasMap' => rle_map_url(),
        'areaServed' => array(array('@type' => 'City', 'name' => 'İstanbul'), array('@type' => 'Country', 'name' => 'Türkiye')),
        'contactPoint' => array(
            array('@type' => 'ContactPoint', 'contactType' => 'sales', 'telephone' => $phone, 'email' => $settings['email'], 'availableLanguage' => array('Turkish', 'English'), 'areaServed' => 'TR'),
            array('@type' => 'ContactPoint', 'contactType' => 'customer support', 'telephone' => preg_replace('/[^+0-9]/', '', $settings['phone_office'] ?: $settings['phone']), 'availableLanguage' => 'Turkish', 'areaServed' => 'TR'),
        ),
        'knowsAbout' => array('LED ekran', 'LED ekran kiralama', 'LED ekran satışı', 'rental LED ekran', 'sahne LED ekran', 'fuar LED ekran', 'transparan LED ekran', 'COB LED ekran', 'piksel aralığı', 'LED ekran kurulumu'),
        'hasOfferCatalog' => array('@type' => 'OfferCatalog', 'name' => 'LED ekran ürün aileleri', 'itemListElement' => $catalog),
    );
}

function rle_schema($slug) {
    $page = rle_routes()[$slug]; $url = rle_canonical_for($slug); $home = home_url('/');
    $org_ref = array('@id' => $home . '#organization');
    $modified = wp_date('c', rle_content_modified());
    $image = rle_social_image($slug);
    $web = array('@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => 'Rental Ekran', 'alternateName' => 'rentalekran.com', 'publisher' => $org_ref, 'inLanguage' => 'tr-TR');
    $types = array('WebPage');
    if ($slug === 'urunlerimiz' || $slug === 'blog-sayfasi') $types = array('CollectionPage');
    if (in_array($slug, array('iletisim', 'led-ekran-teklif'), true)) $types = array('ContactPage');
    if (in_array($slug, array('hakkimizda', 'firma-bilgilerimiz'), true)) $types = array('AboutPage');
    if ($slug === 'sik-sorulan-sorular') $types = array('FAQPage');
    $entry = array('@type' => count($types) === 1 ? $types[0] : $types, '@id' => $url . '#webpage', 'url' => $url, 'name' => $page['title'], 'description' => $page['description'], 'isPartOf' => array('@id' => $home . '#website'), 'about' => $org_ref, 'inLanguage' => 'tr-TR', 'dateModified' => $modified, 'primaryImageOfPage' => array('@type' => 'ImageObject', 'url' => $image['url'], 'width' => $image['width'], 'height' => $image['height']));
    $answers = rle_quick_answers();
    if ($slug !== '' && isset($answers[$slug])) $entry['speakable'] = array('@type' => 'SpeakableSpecification', 'cssSelector' => array('h1', '.quick-answer'));
    $nodes = array(rle_org_node(), $web);
    if ($slug !== '') {
        $crumbs = array();
        foreach (rle_route_trail($slug) as $i => $c) $crumbs[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $i === 0 ? $home : (rle_route_trail($slug)[$i][1]));
        $nodes[] = array('@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $crumbs);
        $entry['breadcrumb'] = array('@id' => $url . '#breadcrumb');
    }
    $product = rle_product($slug);
    if ($product) {
        $props = array();
        foreach ($product['specs'] as $sp) $props[] = array('@type' => 'PropertyValue', 'name' => $sp[0], 'value' => $sp[1]);
        $images = array();
        foreach (rle_product_gallery($slug) as $g) $images[] = rle_img_url($g[0], 1600);
        if (!$images) $images[] = $image['url'];
        $nodes[] = array('@type' => 'Product', '@id' => $url . '#product', 'name' => $product['name'], 'description' => $product['intro'] . ' ' . $product['body'], 'image' => $images, 'brand' => array('@type' => 'Brand', 'name' => 'Rental Ekran'), 'category' => 'LED ekran', 'url' => $url, 'additionalProperty' => $props, 'isRelatedTo' => array('@type' => 'Service', 'name' => 'LED ekran kiralama ve satış', 'provider' => $org_ref), 'subjectOf' => array('@id' => $url . '#webpage'));
        $entry['mainEntity'] = array('@id' => $url . '#product');
    }
    if ($slug === 'led-ekran-kiralama' || $slug === 'led-ekran-satisi' || $slug === 'istanbul-led-ekran' || $slug === 'services') {
        $name = array('led-ekran-kiralama' => 'LED ekran kiralama', 'led-ekran-satisi' => 'LED ekran satışı', 'istanbul-led-ekran' => 'İstanbul LED ekran kiralama ve satış', 'services' => 'LED ekran satış, kiralama, keşif ve kurulum')[$slug];
        $offers = array();
        foreach (rle_products() as $p) $offers[] = array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Product', 'name' => $p['name'], 'url' => rle_canonical_for($p['slug'])));
        $nodes[] = array('@type' => 'Service', '@id' => $url . '#service', 'name' => $name, 'serviceType' => $name, 'description' => $page['description'], 'provider' => $org_ref, 'areaServed' => $slug === 'istanbul-led-ekran' ? array('@type' => 'City', 'name' => 'İstanbul') : array(array('@type' => 'City', 'name' => 'İstanbul'), array('@type' => 'Country', 'name' => 'Türkiye')), 'url' => $url, 'hasOfferCatalog' => array('@type' => 'OfferCatalog', 'name' => $name . ' ürünleri', 'itemListElement' => $offers));
        $entry['mainEntity'] = array('@id' => $url . '#service');
    }
    if (in_array($slug, array('led-ekran-secim-rehberi', 'led-ekran-fiyatlari', 'ic-mekan-dis-mekan-led-ekran', 'led-ekran-kiralama', 'led-ekran-satisi', 'istanbul-led-ekran'), true)) {
        $nodes[] = array('@type' => 'Article', '@id' => $url . '#article', 'headline' => $page['name'], 'description' => $page['description'], 'author' => array('@type' => 'Organization', 'name' => 'Rental Ekran teknik ekibi', 'url' => rle_canonical_for('hakkimizda')), 'publisher' => $org_ref, 'dateModified' => $modified, 'image' => $image['url'], 'mainEntityOfPage' => array('@id' => $url . '#webpage'), 'inLanguage' => 'tr-TR');
    }
    if ($slug === 'led-ekran-hesaplama') {
        $nodes[] = array('@type' => 'WebApplication', '@id' => $url . '#app', 'name' => 'LED ekran hesaplama aracı', 'url' => $url, 'applicationCategory' => 'UtilitiesApplication', 'operatingSystem' => 'Web tarayıcı', 'browserRequirements' => 'JavaScript', 'isAccessibleForFree' => true, 'offers' => array('@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'TRY'), 'featureList' => array('İzleme mesafesine göre piksel aralığı önerisi', 'Ekran çözünürlüğü hesabı', 'Kabin adedi ve gerçek ekran ölçüsü', 'Yaklaşık ağırlık ve güç tüketimi'), 'provider' => $org_ref, 'inLanguage' => 'tr-TR');
        $entry['mainEntity'] = array('@id' => $url . '#app');
    }
    if ($slug === 'led-ekran-sozlugu') {
        $terms = array();
        foreach (rle_glossary() as $t) $terms[] = array('@type' => 'DefinedTerm', '@id' => $url . '#' . sanitize_title($t[0]), 'name' => $t[0], 'description' => $t[1], 'inDefinedTermSet' => array('@id' => $url . '#terms'));
        $nodes[] = array('@type' => 'DefinedTermSet', '@id' => $url . '#terms', 'name' => 'LED ekran sözlüğü', 'description' => $page['description'], 'hasDefinedTerm' => $terms, 'inLanguage' => 'tr-TR');
        $entry['mainEntity'] = array('@id' => $url . '#terms');
    }
    if ($slug === 'urunlerimiz' || $slug === '') {
        $items = array(); foreach (rle_products() as $i => $p) $items[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $p['name'], 'url' => rle_canonical_for($p['slug']));
        $nodes[] = array('@type' => 'ItemList', '@id' => $url . '#products', 'name' => 'LED ekran ürün aileleri', 'itemListElement' => $items);
    }
    $faqs = rle_keyword_faqs($slug);
    if ($product && !empty($product['questions'])) $faqs = array_merge($product['questions'], $faqs);
    if ($slug === 'sik-sorulan-sorular') {
        $faqs = array();
        foreach (rle_faq_groups() as $g) $faqs = array_merge($faqs, rle_keyword_faqs($g[1]));
        foreach (rle_products() as $p) $faqs = array_merge($faqs, $p['questions']);
    }
    if ($faqs) {
        $items = array();
        foreach ($faqs as $qa) $items[] = array('@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $qa[1]));
        if ($slug === 'sik-sorulan-sorular') $entry['mainEntity'] = $items;
        else $nodes[] = array('@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $items, 'isPartOf' => array('@id' => $url . '#webpage'));
    }
    array_splice($nodes, 2, 0, array($entry));
    return array('@context' => 'https://schema.org', '@graph' => $nodes);
}
function rle_json_ld($data) {
    return '<script type="application/ld+json">' . wp_json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
add_action('wp_head', function () {
    if (!rle_enabled()) return;
    $ga = isset(rle_settings()['ga_id']) ? rle_settings()['ga_id'] : '';
    if ($ga && preg_match('/^(G|AW)-[A-Z0-9]+$/', $ga)) {
        echo '<script async src="https://www.googletagmanager.com/gtag/js?id='.esc_attr($ga).'"></script><script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag("js",new Date());gtag("config","'.esc_js($ga).'");</script>'."\n";
    } elseif ($ga && preg_match('/^GTM-[A-Z0-9]+$/', $ga)) {
        echo '<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({"gtm.start":new Date().getTime(),event:"gtm.js"});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!="dataLayer"?"&l="+l:"";j.async=true;j.src="https://www.googletagmanager.com/gtm.js?id="+i+dl;f.parentNode.insertBefore(j,f);})(window,document,"script","dataLayer","'.esc_js($ga).'");</script>'."\n";
    }
    if (rle_has_seo_plugin()) return; // Avoid competing canonical/schema publishers.
    $route = rle_route(); $legacy = rle_legacy_seo(); $desc = $legacy && !empty($legacy['description']) ? $legacy['description'] : rle_description();
    if ($desc) echo '<meta name="description" content="'.esc_attr($desc).'">' . "\n";
    if ($route === null) {
        if (rle_shell_active() && is_singular('post')) {
            $url = get_permalink();
            $title = get_the_title() . ' | Rental Ekran';
            echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
            echo '<link rel="alternate" hreflang="tr-TR" href="' . esc_url($url) . '"><link rel="alternate" hreflang="x-default" href="' . esc_url($url) . '">' . "\n";
            echo '<meta property="og:locale" content="tr_TR"><meta property="og:type" content="article">' . "\n";
            foreach (array('title' => $title, 'description' => $desc, 'url' => $url, 'site_name' => 'Rental Ekran') as $key => $value) {
                echo '<meta property="og:' . esc_attr($key) . '" content="' . esc_attr($value) . '">' . "\n";
            }
            echo '<meta property="article:published_time" content="' . esc_attr(get_the_date('c')) . '"><meta property="article:modified_time" content="' . esc_attr(get_the_modified_date('c')) . '">' . "\n";
            $img = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : RLE_URL . 'assets/img/og-rental-ekran.jpg';
            echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
            echo '<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="' . esc_attr($title) . '"><meta name="twitter:description" content="' . esc_attr($desc) . '"><meta name="twitter:image" content="' . esc_url($img) . '">' . "\n";
        }
        return;
    }
    $page = rle_routes()[$route]; $url = rle_canonical_for(rle_canonical_target($route));
    echo '<link rel="canonical" href="'.esc_url($url).'">' . "\n";
    echo '<link rel="alternate" hreflang="tr-TR" href="' . esc_url($url) . '"><link rel="alternate" hreflang="x-default" href="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:locale" content="tr_TR"><meta property="og:type" content="website">' . "\n";
    foreach (array('title'=>$page['title'],'description'=>$desc,'url'=>$url,'site_name'=>'Rental Ekran') as $key=>$value) echo '<meta property="og:'.esc_attr($key).'" content="'.esc_attr($value).'">' . "\n";
    $image = rle_social_image($route);
    echo '<meta property="og:image" content="'.esc_url($image['url']).'">' . "\n";
    echo '<meta property="og:image:width" content="'.(int)$image['width'].'"><meta property="og:image:height" content="'.(int)$image['height'].'">' . "\n";
    echo '<meta property="og:image:alt" content="'.esc_attr($page['name']).'">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="' . esc_attr($page['title']) . '"><meta name="twitter:description" content="' . esc_attr($desc) . '"><meta name="twitter:image" content="'.esc_url($image['url']).'">' . "\n";
    if ($route === '') {
        $hero = rle_img_manifest()['fuar-led-ekran-stand'];
        $set = array(); foreach ($hero['sizes'] as $w) $set[] = rle_img_url('fuar-led-ekran-stand', $w) . ' ' . $w . 'w';
        echo '<link rel="preload" as="image" href="' . esc_url(rle_img_url('fuar-led-ekran-stand', 960)) . '" imagesrcset="' . esc_attr(implode(', ', $set)) . '" imagesizes="(max-width: 900px) 92vw, 46vw" fetchpriority="high">' . "\n";
    }
    echo rle_json_ld(rle_schema($route));
}, 5);
// Core sitemaps remain responsible for posts and other genuine content.
add_filter('wp_sitemaps_taxonomies', function ($taxonomies) {
    unset($taxonomies['liquid-portfolio-category']);
    // Category archives are thin duplicates of the blog index.
    if (rle_live()) return array();
    return $taxonomies;
});
add_filter('wp_sitemaps_post_types', function ($types) {
    foreach (array_keys((array) $types) as $name) {
        if (strpos($name, 'liquid-') === 0 || $name === 'metform-form') unset($types[$name]);
    }
    return $types;
});
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
    if (!rle_live()) return $args;
    if ($post_type !== 'page') return $args;
    $exclude = rle_demo_ids();
    foreach (array('blog', 'dub-serisi-rental-ekran', 'ali-serisi-rental-ekran', 'meg-serisi-rental-ekran', 'miz-serisi-rental-ekran') as $legacy_slug) {
        $legacy_page = get_page_by_path($legacy_slug);
        if ($legacy_page) $exclude[] = $legacy_page->ID;
    }
    foreach (rle_routes() as $slug=>$page) {
        $post = $slug === '' ? get_post(get_option('page_on_front')) : get_page_by_path($slug === 'transparan-led-ekran' ? 'elementor-3277' : $slug);
        if ($post) $exclude[] = $post->ID;
    }
    $args['post__not_in'] = array_unique(array_merge(isset($args['post__not_in']) ? $args['post__not_in'] : array(), $exclude));
    return $args;
}, 10, 2);
add_filter('wp_sitemaps_add_provider', function ($provider, $name) { return rle_live() && $name === 'users' ? false : $provider; }, 10, 2);
add_action('init', function () {
    if (!rle_live()) return;
    if (!class_exists('WP_Sitemaps_Provider')) return;
    if (!class_exists('RLE_Sitemap_Provider')) {
        class RLE_Sitemap_Provider extends WP_Sitemaps_Provider {
            public function __construct() { $this->name = 'rentalekran'; $this->object_type = 'rentalekran'; }
            public function get_url_list($page_num, $object_subtype = '') {
                if ((int)$page_num !== 1) return array();
                $urls = array(); foreach (rle_routes() as $slug=>$page) {
                    if ($slug === 'ornek-sayfa' || $slug === 'elementor-3277' || rle_canonical_target($slug) !== $slug) continue;
                    $urls[] = array('loc'=>rle_canonical_for($slug), 'lastmod'=>wp_date('c', rle_content_modified()));
                }
                return $urls;
            }
            public function get_max_num_pages($object_subtype = '') { return 1; }
        }
    }
    wp_register_sitemap_provider('rentalekran', new RLE_Sitemap_Provider());
});

/** Attachment permalinks duplicate the parent (often /yazi/air-star/). Send them to the parent. */
add_action('template_redirect', function () {
    if (!rle_enabled() || !is_attachment()) return;
    $id = get_queried_object_id();
    $parent = wp_get_post_parent_id($id);
    $target = $parent ? get_permalink($parent) : wp_get_attachment_url($id);
    if (!$target) return;
    wp_safe_redirect($target, 301);
    exit;
}, 1);

/** Theme-builder query copies of the same URL (?liquid-footer=footer). */
add_action('template_redirect', function () {
    if (!rle_enabled() || is_admin()) return;
    $strip = array();
    foreach (array('liquid-footer', 'liquid-header') as $key) {
        if (isset($_GET[$key])) $strip[] = $key;
    }
    if (!$strip) return;
    wp_safe_redirect(remove_query_arg($strip), 301);
    exit;
}, 0);
