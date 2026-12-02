<?php
defined('ABSPATH') || exit;
require_once RLE_DIR . 'includes/layout.php';
the_post();
$settings = rle_settings();
$post_obj = get_post();
$cats = get_the_category();
$cat = $cats ? $cats[0]->name : 'LED Ekran';
$content = apply_filters('the_content', get_the_content());
$toc = array();
$content = preg_replace_callback('/<h2([^>]*)>(.*?)<\/h2>/s', function ($m) use (&$toc) {
    $text = trim(wp_strip_all_tags($m[2]));
    if ($text === '') return $m[0];
    $id = sanitize_title($text);
    $toc[] = array($id, $text);
    $attrs = preg_match('/\bid=/', $m[1]) ? $m[1] : $m[1] . ' id="' . esc_attr($id) . '"';
    return '<h2' . $attrs . '>' . $m[2] . '</h2>';
}, $content);
$share_url = rawurlencode(get_permalink());
$share_title = rawurlencode(get_the_title());
rle_render_shell_open();
?>
<div class="read-progress" aria-hidden="true"><span data-progress></span></div>
<?php rle_breadcrumbs(array(array('Ana sayfa', rle_navigation_url('')), array('Blog', rle_navigation_url('blog-sayfasi')), array(get_the_title(), get_permalink()))); ?>
<article <?php post_class('blog-article'); ?>>
    <header class="page-hero wrap blog-header">
        <p class="blog-card-meta"><span class="blog-cat"><?php echo esc_html($cat); ?></span><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('j F Y')); ?></time><span><?php echo rle_icon('clock'); ?> <?php echo esc_html(rle_reading_minutes($post_obj)); ?> dk okuma</span></p>
        <h1><?php the_title(); ?></h1>
        <?php if (has_excerpt()): ?><p class="page-lead"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
        <p class="meta-line">Hazırlayan: <a href="<?php echo rle_link('hakkimizda'); ?>">Rental Ekran teknik ekibi</a><?php if (get_the_modified_date('Y-m-d') !== get_the_date('Y-m-d')): ?> · Güncellendi: <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date('j F Y')); ?></time><?php endif; ?></p>
    </header>
    <?php if (has_post_thumbnail()): ?>
    <figure class="blog-hero-media wrap"><?php the_post_thumbnail('large', array('class' => 'blog-hero-image', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width: 1100px) 92vw, 1040px')); ?></figure>
    <?php endif; ?>
    <div class="wrap article-layout">
        <div class="blog-content prose rle-prose"><?php echo $content; // phpcs:ignore -- filtered post content ?>
            <aside class="author-box"><span class="author-mark" aria-hidden="true">RE</span><div><p class="author-name">Rental Ekran teknik ekibi</p><p>İstanbul Şişli merkezli ekibimiz LED ekran satış, kiralama ve kurulum projelerinde edindiği saha deneyimini bu yazılarda paylaşır. Sorularınız için <a href="<?php echo rle_link('iletisim'); ?>">bize yazın</a>.</p></div></aside>
            <div class="share-row"><span>Paylaş:</span><a href="https://wa.me/?text=<?php echo $share_title . '%20' . $share_url; ?>" target="_blank" rel="noopener"><?php echo rle_icon('wa'); ?> WhatsApp</a><a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $share_url; ?>" target="_blank" rel="noopener">LinkedIn</a><a href="https://x.com/intent/post?url=<?php echo $share_url; ?>&amp;text=<?php echo $share_title; ?>" target="_blank" rel="noopener">X</a><button type="button" data-copy-link="<?php echo esc_url(get_permalink()); ?>">Bağlantıyı kopyala</button></div>
        </div>
        <aside class="article-aside">
            <?php if (count($toc) > 2): ?><nav class="toc" aria-label="Bu yazıda"><p class="eyebrow">BU YAZIDA</p><ol><?php foreach ($toc as $t): ?><li><a href="#<?php echo esc_attr($t[0]); ?>"><?php echo esc_html($t[1]); ?></a></li><?php endforeach; ?></ol></nav><?php endif; ?>
            <div class="aside-cta"><p class="aside-cta-title">Projeniz için teklif</p><p>Ölçü, şehir ve tarih yeterli. Yanıtı yazılı alırsınız.</p><a class="button button--sm" href="<?php echo rle_link('led-ekran-teklif'); ?>#planlayici">Teklif alın <?php echo rle_icon('arrow'); ?></a><a class="aside-phone" href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $settings['phone'])); ?>"><?php echo rle_icon('phone'); ?> <?php echo esc_html($settings['phone']); ?></a></div>
        </aside>
    </div>
</article>
<?php $related = rle_blog_related_posts(3); if ($related): ?>
<section class="section wrap blog-related" aria-labelledby="related-title"><?php rle_section_head('DEVAM EDİN', 'İlgili yazılar', '', 'related-title'); ?><div class="blog-grid"><?php foreach ($related as $rp) rle_blog_card($rp, 'h3'); ?></div></section>
<?php endif; ?>
<div class="wrap"><?php rle_cta(); ?></div>
<?php
rle_render_shell_close();
