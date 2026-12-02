<?php
defined('ABSPATH') || exit;
$route = rle_route();
$page = rle_routes()[$route];
$product = rle_product($route);
$settings = rle_settings();
$tel = preg_replace('/[^+0-9]/', '', $settings['phone']);

rle_render_shell_open();
if ($route !== '') rle_breadcrumbs(rle_route_trail($route));

/* ------------------------------------------------------------------ HOME */
if ($route === ''): ?>
<section class="hero">
    <div class="hero-inner wrap">
        <div class="hero-copy">
            <p class="eyebrow"><span class="live-dot" aria-hidden="true"></span> RENTAL EKRAN · İSTANBUL ŞİŞLİ</p>
            <h1>LED ekran</h1>
            <p class="hero-tagline">Satış, kiralama ve kurulum — sahne, fuar, vitrin ve kurumsal alanlar için.</p>
            <p class="hero-intro">LED ekran ile içeriğinizi büyük ölçekte gösterin. Rental Ekran olarak satış ve kiralama taleplerinizi ölçü, izleme mesafesi ve mekân koşullarına göre değerlendiriyor; gerçek ekran ölçüsünü, kabin adedini ve kurulum kapsamını yazılı teklifle netleştiriyoruz.</p>
            <div class="actions">
                <a class="button button--lg" href="<?php echo rle_link('iletisim'); ?>#planlayici">Ücretsiz teklif alın <?php echo rle_icon('arrow'); ?></a>
                <a class="button button--ghost button--lg" href="<?php echo rle_link('led-ekran-hesaplama'); ?>"><?php echo rle_icon('calc'); ?> Ekranınızı hesaplayın</a>
            </div>
            <dl class="hero-facts">
                <div><dt>Ürün ailesi</dt><dd><?php echo esc_html(count(rle_products())); ?></dd></div>
                <div><dt>Piksel aralığı</dt><dd>P0.93–P10</dd></div>
                <div><dt>Hizmet</dt><dd>Satış · Kiralama</dd></div>
                <div><dt>Bölge</dt><dd>Türkiye geneli</dd></div>
            </dl>
        </div>
        <div class="hero-media">
            <figure class="hero-photo hero-photo--main"><?php echo rle_img('fuar-led-ekran-stand', 'Fuar standında LED ekran ve küp LED uygulamaları', '(max-width: 900px) 92vw, 46vw', array('fetchpriority' => 'high')); ?><figcaption>Fuar standı uygulaması</figcaption></figure>
            <figure class="hero-photo hero-photo--side"><?php echo rle_img('sahne-led-ekran-acik-hava', 'Açık hava sahnesinde LED ekran', '(max-width: 900px) 45vw, 22vw'); ?><figcaption>Açık hava sahne</figcaption></figure>
            <a class="hero-product" href="<?php echo rle_link('rental-led-ekran'); ?>">
                <span class="hero-product-img"><?php echo rle_img('rental-led-ekran', 'Rental LED ekran kabini', '160px'); ?></span>
                <span><small>ÖNE ÇIKAN SERİ</small><strong>Rental LED kabin</strong><em>500×500 / 500×1000 mm</em></span>
                <?php echo rle_icon('out'); ?>
            </a>
        </div>
    </div>
</section>
<div class="trust-strip" aria-label="Çalışma ilkeleri"><div class="wrap trust-inner">
    <span><?php echo rle_icon('check'); ?> Kullanım alanına göre ürün seçimi</span>
    <span><?php echo rle_icon('check'); ?> Model bazında teknik tablo</span>
    <span><?php echo rle_icon('check'); ?> Kalemleri ayrı yazılmış teklif</span>
    <span><?php echo rle_icon('check'); ?> Depoda test, flight case ile sevkiyat</span>
</div></div>

<section class="section wrap" aria-labelledby="mode-title">
    <?php rle_section_head('İSTANBUL MERKEZLİ · TÜRKİYE GENELİ', 'Satın alın ya da kiralayın.', 'Kalıcı ekran yatırımını ve etkinlik için geçici ekran ihtiyacını ayrı kapsamlarla planlıyoruz.', 'mode-title'); ?>
    <div class="mode-grid">
        <a class="mode-card" href="<?php echo rle_link('led-ekran-satisi'); ?>">
            <span class="mode-media"><?php echo rle_img('front', 'Kalıcı kurulum için ön bakımlı LED ekran kabini', '(max-width: 760px) 92vw, 45vw'); ?></span>
            <span class="mode-copy"><span class="eyebrow">LED EKRAN SATIŞI</span><h3>İşinize uygun ekran yatırımı.</h3><span>Mağaza, lobi, toplantı salonu ve sabit sahne için ürün ailesi, piksel aralığı, kontrol sistemi ve montaj kapsamına göre satış teklifi.</span><span class="mode-list"><span>Ön / arka bakım seçimi</span><span>Kontrol sistemi ve içerik yönetimi</span><span>Garanti, eğitim ve servis</span></span><span class="text-link">Satış sayfası <?php echo rle_icon('arrow'); ?></span></span>
        </a>
        <a class="mode-card mode-card--dark" href="<?php echo rle_link('led-ekran-kiralama'); ?>">
            <span class="mode-media"><?php echo rle_img('gala-etkinlik-led-ekran', 'Gala etkinliğinde kiralık LED ekran', '(max-width: 760px) 92vw, 45vw'); ?></span>
            <span class="mode-copy"><span class="eyebrow">LED EKRAN KİRALAMA</span><h3>Etkinliğinize uygun görüntü.</h3><span>Fuar, sahne, düğün ve lansman için tarih, kullanım süresi ve mekâna göre kiralama: nakliye, kurulum, operatör ve söküm dahil planlanır.</span><span class="mode-list"><span>Rental kabin, truss ve zemin desteği</span><span>Kamera çekimine uygun yenileme hızı</span><span>Kurulum ve söküm takvimi</span></span><span class="text-link">Kiralama sayfası <?php echo rle_icon('arrow'); ?></span></span>
        </a>
    </div>
    <p class="region-note"><?php echo rle_icon('pin'); ?><span>Şişli, İstanbul’daki iletişim noktamızdan <a href="<?php echo rle_link('istanbul-led-ekran'); ?>">İstanbul projelerinizi</a> ve Türkiye genelindeki taleplerinizi değerlendiriyoruz. Nakliye, kurulum ve teknik destek kapsamı projenin şehrine göre teklifte netleşir.</span></p>
</section>

<section class="section section--tint" aria-labelledby="collection-title"><div class="wrap">
    <?php rle_section_head('ÜRÜN KOLEKSİYONU', 'Her alanın ihtiyacı farklı.', 'Taşınabilir sahne sistemlerinden yakın izleme ekranlarına: projenizin başlangıç noktasını seçin.', 'collection-title'); ?>
    <div class="product-grid"><?php rle_cards(); ?></div>
</div></section>

<?php rle_use_cases_grid(); ?>
<?php rle_process_section(); ?>
<?php rle_field_gallery(); ?>
<?php rle_calc_teaser(); ?>

<section class="section wrap knowledge" aria-label="LED ekran temel bilgiler">
    <div class="knowledge-grid">
        <article class="knowledge-card">
            <p class="eyebrow">TEKNOLOJİYİ TANIYIN</p>
            <h2>LED ekran nedir?</h2>
            <p>LED ekran; ışık yayan diyotların piksel olarak dizildiği modüllerin kabinlere, kabinlerin de hedef ölçüye göre bir araya getirilmesiyle oluşturulan modüler bir görüntü sistemidir. Görüntü kaynağından gelen içerik kontrol sistemi üzerinden ekrana aktarılır. Bu yapı sahne arka planından toplantı salonuna, mağaza vitrininden zemin uygulamasına kadar farklı yerleşimlere uyarlanabilir.</p>
            <p>Doğru seçim yalnızca metrekareye bağlı değildir. En yakın izleyici, küçük yazı kullanımı, ortam ışığı, kamera çekimi ve bakım erişimi birlikte değerlendirilir. <a href="<?php echo rle_link('led-ekran-secim-rehberi'); ?>">Seçim rehberi</a> ve <a href="<?php echo rle_link('led-ekran-sozlugu'); ?>">LED ekran sözlüğü</a> ile başlangıç kriterlerinizi belirleyin.</p>
        </article>
        <article class="knowledge-card">
            <p class="eyebrow">MARKA VE KABİN YAPISI</p>
            <h2>Rental ekran nedir?</h2>
            <p>Rental Ekran, bu sitede satış ve kiralama projeleri için iletişim kurduğunuz markadır. Sektörde “rental” ise tekrar taşınması, kurulması ve sökülmesi hedeflenen modüler kabinleri anlatır. Bir rental kabin satın alınabilir; ürün adında rental geçmesi kiralama hizmetinin kapsamını tek başına belirlemez.</p>
            <p>Sahne ve fuar gibi geçici kurulumlarda kabin kilitleri, taşıma planı, bağlantılar ve askı ya da zemin desteği birlikte ele alınır. <a href="<?php echo rle_link('rental-led-ekran'); ?>">Rental LED ekran kabinlerini</a> ürün yapısı için, <a href="<?php echo rle_link('led-ekran-kiralama'); ?>">kiralama hizmetini</a> tarih ve operasyon kapsamı için inceleyin.</p>
        </article>
    </div>
    <div class="compare">
        <h2>LED ekran satın almak mı, kiralamak mı?</h2>
        <p class="section-lead">Kullanım sıklığı, kurulum yeri ve ekip ihtiyacı kararın temelidir.</p>
        <div class="table-scroll" tabindex="0" role="region" aria-label="Satış ve kiralama karşılaştırması"><table class="compare-table"><caption class="visually-hidden">Satın alma ve kiralama karşılaştırması</caption><thead><tr><th scope="col">Kriter</th><th scope="col">Satın alma</th><th scope="col">Kiralama</th></tr></thead><tbody><tr><th scope="row">Kullanım</th><td>Kalıcı alan veya tekrarlanan düzenli gösterim</td><td>Belirli tarihli sahne, fuar, düğün ya da lansman</td></tr><tr><th scope="row">Planlama</th><td>Montaj, içerik yönetimi ve bakım erişimi</td><td>Tarih, kurulum ve söküm takvimi, ekip uygunluğu</td></tr><tr><th scope="row">Bütçe</th><td>Ürün, kontrol sistemi ve kurulum yatırımı</td><td>Süre, model, nakliye ve teknik destek kapsamı</td></tr><tr><th scope="row">Teklif kontrolü</th><td>Garanti, eğitim ve servis koşulları</td><td>Operatör, taşıyıcı yapı ve teslim kapsamı</td></tr></tbody></table></div>
        <p>Düzenli kullanımda <a href="<?php echo rle_link('led-ekran-satisi'); ?>">satış teklifini</a>, belirli bir etkinlikte <a href="<?php echo rle_link('led-ekran-kiralama'); ?>">kiralama teklifini</a> toplam kapsamıyla karşılaştırın. <a href="<?php echo rle_link('led-ekran-fiyatlari'); ?>">Fiyat rehberi</a> teklif kalemlerini hazırlamanıza yardımcı olur.</p>
    </div>
</section>

<div class="wrap"><?php rle_guides(); ?></div>
<?php rle_latest_posts(3); ?>
<div class="wrap"><?php rle_render_faq(''); rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ CATALOG */
elseif ($route === 'urunlerimiz'): ?>
<section class="page-hero wrap"><p class="eyebrow">ÜRÜN KOLEKSİYONU · <?php echo esc_html(count(rle_products())); ?> SERİ + STADIUM</p><h1>LED ekran modelleri</h1><p class="page-lead">LED ekran satışı veya kiralama için önce kullanım alanını belirleyin. Ardından piksel aralığını, kabin yapısını ve bakım erişimini birlikte değerlendirin.</p><div class="actions"><a class="button" href="<?php echo rle_link('iletisim'); ?>#planlayici">Model önerisi isteyin <?php echo rle_icon('arrow'); ?></a><a class="text-link" href="<?php echo rle_link('led-ekran-hesaplama'); ?>">Piksel aralığını hesaplayın →</a></div></section>
<section class="section wrap compact"><div class="product-grid"><?php rle_cards(); ?></div></section>
<section class="section wrap" aria-labelledby="family-title"><?php rle_section_head('KARŞILAŞTIRMA', 'Hangi aile, hangi ihtiyaç?', 'İlk değerlendirme için ürün ailelerinin öne çıkan kullanım alanı ve teklifte netleştirilecek konu.', 'family-title'); ?><div class="table-scroll" tabindex="0" role="region" aria-label="LED ekran ailesi karşılaştırması"><table class="compare-table"><caption class="visually-hidden">Ürün ailesine göre ilk değerlendirme</caption><thead><tr><th scope="col">Ürün ailesi</th><th scope="col">Öne çıkan özellik</th><th scope="col">Başlangıç ihtiyacı</th><th scope="col">Teklifte sorulacak konu</th></tr></thead><tbody><?php foreach (rle_products() as $p): ?><tr><th scope="row"><a href="<?php echo rle_link($p['slug']); ?>"><?php echo esc_html($p['name']); ?></a></th><td><?php echo esc_html($p['specs'][1][0] . ': ' . $p['specs'][1][1]); ?></td><td><?php echo esc_html($p['uses'][0]); ?></td><td><?php echo esc_html($p['specs'][2][1]); ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php rle_calc_teaser(); ?>
<div class="wrap"><?php rle_guides(); rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ PRODUCT */
elseif ($product):
    $wa = 'https://wa.me/' . $settings['whatsapp'] . '?text=' . rawurlencode('Merhaba, ' . $product['name'] . ' için bilgi ve teklif almak istiyorum.'); ?>
<section class="product-hero wrap">
    <div class="product-hero-copy">
        <p class="eyebrow"><?php echo esc_html($product['tag']); ?></p>
        <h1><?php echo esc_html($product['name']); ?></h1>
        <p class="page-lead"><?php echo esc_html($product['intro']); ?></p>
        <ul class="fact-chips"><?php foreach ($product['specs'] as $spec): ?><li><span><?php echo esc_html($spec[0]); ?></span><strong><?php echo esc_html($spec[1]); ?></strong></li><?php endforeach; ?></ul>
        <div class="actions"><a class="button" href="<?php echo esc_url(add_query_arg('urun', $product['slug'], rle_navigation_url('iletisim'))); ?>#planlayici">Bu ürün için teklif isteyin <?php echo rle_icon('arrow'); ?></a><a class="button button--ghost" href="<?php echo esc_url($wa); ?>" target="_blank" rel="noopener" data-track="whatsapp"><?php echo rle_icon('wa'); ?> WhatsApp</a></div>
    </div>
    <?php rle_product_slider($product, $route); ?>
</section>
<nav class="subnav" aria-label="Sayfa bölümleri"><div class="wrap subnav-inner"><a href="#genel-bakis">Genel bakış</a><?php if (!empty(rle_legacy_content($route)['tables'])): ?><a href="#teknik-tablo">Teknik tablo</a><?php endif; ?><a href="#kullanim">Kullanım alanları</a><a href="#faq-title">SSS</a><a href="#diger-seriler">Diğer seriler</a></div></nav>
<section class="section wrap product-overview" id="genel-bakis">
    <div class="prose">
        <p class="eyebrow">ÜRÜNÜ TANIYIN</p>
        <h2><?php echo esc_html($product['name']); ?> nedir?</h2>
        <p><?php echo esc_html($product['body']); ?></p>
        <p><a href="<?php echo rle_link(''); ?>">Rental Ekran</a> ürün ailesini kullanım amacınıza göre değerlendirir. <?php if ($route === 'rental-led-ekran'): ?><a href="<?php echo rle_link('led-ekran-kiralama'); ?>">Etkinlik için kiralama kapsamını</a> tarih ve mekân bilgisiyle netleştirin.<?php else: ?><a href="<?php echo rle_link('led-ekran-satisi'); ?>">Kalıcı kurulum ve satış kapsamını</a> projenizin ölçüsüyle karşılaştırın.<?php endif; ?> Kesin teknik değerler, seçilen model ve güncel üretici belgesiyle teklif aşamasında doğrulanır.</p>
    </div>
    <aside class="overview-card" id="kullanim">
        <h3>Değerlendirilebilecek kullanım alanları</h3>
        <ul class="check-list"><?php foreach ($product['uses'] as $use): ?><li><?php echo rle_icon('check'); ?><?php echo esc_html($use); ?></li><?php endforeach; ?></ul>
        <dl class="spec-list"><?php foreach ($product['specs'] as $spec): ?><div><dt><?php echo esc_html($spec[0]); ?></dt><dd><?php echo esc_html($spec[1]); ?></dd></div><?php endforeach; ?></dl>
    </aside>
</section>
<?php if ($route === 'rental-led-ekran'): ?>
<section class="section wrap anatomy" aria-labelledby="anatomy-title"><?php rle_section_head('KABİN ANATOMİSİ', 'Bir rental kabinde neler var?', 'Hızlı kurulum için tasarlanmış kabinlerde kilitler, kollar ve bağlantılar arka yüzde toplanır.', 'anatomy-title'); ?><figure class="anatomy-figure" data-lightbox-group><?php echo rle_img('rental-kabin-anatomisi', 'Rental LED ekran kabininin arka yüzü: sol-sağ ve yukarı-aşağı hızlı kilitler, ağ arayüzü, dolap kolları ve modül bağlantı plakası', '(max-width: 1200px) 92vw, 1100px'); ?><figcaption>Sol–sağ ve yukarı–aşağı hızlı kilitler kabinlerin aletsiz birleşmesini sağlar; ağ arayüzü sinyali kabinden kabine taşır; kollar taşıma ve hizalamayı kolaylaştırır.</figcaption></figure></section>
<?php endif; ?>
<?php rle_spec_tables($route, $product['name']); ?>
<?php rle_legacy_sections($route); ?>
<div class="wrap"><?php rle_faq_section(array_merge($product['questions'], rle_keyword_faqs($route)), $product['name'] . ' hakkında sorular', 'SEÇİMDEN ÖNCE'); ?></div>
<section class="section section--tint" id="diger-seriler" aria-labelledby="other-title"><div class="wrap"><?php rle_section_head('DİĞER SERİLER', 'Karşılaştırmak isteyebileceğiniz aileler', '', 'other-title'); ?><div class="product-grid product-grid--compact"><?php rle_cards($route); ?></div></div></section>
<div class="wrap"><?php rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ CONTACT */
elseif ($route === 'led-ekran-teklif' || $route === 'iletisim'): ?>
<section class="page-hero wrap"><p class="eyebrow">PROJENİZ BURADA BAŞLAR</p><h1>LED ekran teklifi alın</h1><p class="page-lead">LED ekran kiralama veya satış için ölçü, şehir ve iletişim bilgilerinizi gönderin. Talep doğrudan teknik ekibimize ulaşır; isterseniz aynı bilgilerle WhatsApp taslağı da hazırlayabilirsiniz.</p></section>
<section class="wrap contact-layout" id="planlayici">
    <div class="planner" data-wa="<?php echo esc_attr($settings['whatsapp']); ?>" data-email="<?php echo esc_attr($settings['email']); ?>">
        <div class="planner-head"><p class="eyebrow">PROJE PLANLAYICI</p><h2>Ekranınızın ilk taslağı</h2><p class="small muted">Yıldızlı alanlar zorunludur. Ortalama doldurma süresi 1 dakika.</p></div>
        <?php rle_contact_notice(); ?>
        <form id="rle-planner-form" method="post" action="<?php echo rle_link($route); ?>#planlayici" novalidate>
            <?php wp_nonce_field('rle_contact'); ?><input type="hidden" name="rle_contact" value="1"><p class="rle-hp" hidden><label>Website<input name="rle_website" tabindex="-1" autocomplete="off"></label></p>
            <fieldset class="form-step"><legend><span>1</span> Proje</legend>
                <div class="segmented" role="radiogroup" aria-label="Talep türü">
                    <label><input type="radio" name="request" value="Kiralama talebi"<?php checked($settings['business_mode'], 'rental'); ?><?php echo $settings['business_mode'] === 'project' ? ' disabled' : ''; ?>><span>Kiralama</span></label>
                    <label><input type="radio" name="request" value="Satın alma / proje teklifi"<?php echo $settings['business_mode'] !== 'rental' ? ' checked' : ''; ?>><span>Satın alma</span></label>
                    <label><input type="radio" name="request" value="Teknik bilgi"><span>Teknik bilgi</span></label>
                </div>
                <div class="form-grid">
                    <label>İlgilendiğiniz ürün<select name="product" id="rle-product"><option value="kararsiz">Seçim için destek istiyorum</option><?php foreach (rle_products() as $p): ?><option value="<?php echo esc_attr($p['slug']); ?>"><?php echo esc_html($p['name']); ?></option><?php endforeach; ?></select></label>
                    <label>Kullanım ortamı<select name="environment"><option>İç mekân</option><option>Dış mekân</option><option>Vitrin / cam yüzey</option><option>Henüz net değil</option></select></label>
                    <label>Hedef genişlik (m) *<input name="width" type="number" min="0.1" max="100" step="0.01" value="4" required inputmode="decimal"></label>
                    <label>Hedef yükseklik (m) *<input name="height" type="number" min="0.1" max="100" step="0.01" value="3" required inputmode="decimal"></label>
                    <label>Örnek kabin ölçüsü<select name="cabinet"><option value="0.5,0.5">500 × 500 mm</option><option value="0.5,1">500 × 1000 mm</option></select></label>
                    <label>En yakın izleme mesafesi<input name="distance" maxlength="50" placeholder="Örn. 3 metre"></label>
                    <label>Şehir / ilçe<input name="city" maxlength="100" placeholder="Örn. İstanbul / Şişli" autocomplete="address-level2"></label>
                    <label>Tarih / süre<input name="date" maxlength="60" placeholder="Örn. 12–14 Mart, 3 gün"></label>
                </div>
                <p class="calc-inline" data-calc-inline aria-live="polite"></p>
            </fieldset>
            <fieldset class="form-step"><legend><span>2</span> İletişim</legend>
                <div class="form-grid">
                    <label>Adınız *<input name="contact_name" required maxlength="80" autocomplete="name"></label>
                    <label>Telefon *<input name="contact_phone" type="tel" required maxlength="30" autocomplete="tel" inputmode="tel" placeholder="05xx xxx xx xx"></label>
                    <label class="full">E-posta *<input name="contact_email" type="email" required maxlength="120" autocomplete="email"></label>
                    <label class="full">Proje notu<textarea name="note" maxlength="1000" rows="3" placeholder="Kullanım amacı, içerik türü, mekân bilgisi…"></textarea></label>
                </div>
            </fieldset>
            <p class="small muted">Kabin hesabı örnek yerleşim içindir; seçilen ürünün ölçüsü ve montaj projesiyle doğrulanır. Bilgileriniz yalnızca teklif hazırlamak için kullanılır.</p>
            <div class="actions"><button class="button button--lg" id="rle-send" type="submit">Talebi gönder <?php echo rle_icon('arrow'); ?></button><button class="button button--ghost" id="rle-generate" type="button"><?php echo rle_icon('wa'); ?> WhatsApp taslağı hazırla</button></div>
        </form>
        <div id="rle-result" class="planner-result" hidden><h3>Örnek kabin yerleşimi</h3><p id="rle-calculation" role="status" aria-live="polite"></p><label for="rle-message">WhatsApp / e-posta taslağı</label><textarea id="rle-message" rows="9" readonly></textarea><div class="actions"><a id="rle-whatsapp" class="button" rel="noopener noreferrer" target="_blank" data-track="whatsapp"><?php echo rle_icon('wa'); ?> WhatsApp’ta aç</a><a id="rle-email" class="text-link">E-postada aç →</a></div></div>
        <noscript><p class="small">Form JavaScript olmadan da gönderilir. WhatsApp taslağı için JavaScript gerekir.</p></noscript>
    </div>
    <aside class="contact-side">
        <div class="contact-card">
            <p class="eyebrow">DOĞRUDAN İLETİŞİM</p>
            <h2>Birlikte netleştirelim</h2>
            <a class="contact-line" href="tel:<?php echo esc_attr($tel); ?>" data-track="phone"><?php echo rle_icon('phone'); ?><span><small>Telefon / WhatsApp</small><?php echo esc_html($settings['phone']); ?></span></a>
            <?php foreach (array_slice(rle_phones(), 1) as $phone): ?><a class="contact-line" href="tel:<?php echo esc_attr(preg_replace('/[^+0-9]/', '', $phone)); ?>"><?php echo rle_icon('phone'); ?><span><small>Telefon</small><?php echo esc_html($phone); ?></span></a><?php endforeach; ?>
            <a class="contact-line" href="mailto:<?php echo esc_attr($settings['email']); ?>"><?php echo rle_icon('mail'); ?><span><small>E-posta</small><?php echo esc_html($settings['email']); ?></span></a>
            <a class="contact-line" href="<?php echo esc_url(rle_map_url()); ?>" target="_blank" rel="noopener"><?php echo rle_icon('pin'); ?><span><small>Adres</small><?php echo esc_html($settings['address']); ?></span></a>
        </div>
        <div class="next-steps"><h3>Gönderdikten sonra</h3><ol><li>Talebiniz teknik ekibe ulaşır.</li><li>Gerekirse ölçü, mekân ve içerik için sizi arayarak eksikleri tamamlarız.</li><li>Gerçek ekran ölçüsü, kabin adedi ve kalemleri ayrı yazılmış teklif iletilir.</li></ol></div>
    </aside>
</section>
<?php rle_map(); ?>
<div class="wrap"><?php rle_render_faq('led-ekran-fiyatlari', 'Teklif öncesi sık sorulanlar'); ?></div>

<?php /* ------------------------------------------------------------ BLOG */
elseif ($route === 'blog-sayfasi'):
    $posts = get_posts(array('post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC'));
    $cats = array();
    foreach ($posts as $p) foreach (get_the_category($p->ID) as $c) $cats[sanitize_title($c->name)] = $c->name; ?>
<section class="page-hero wrap"><p class="eyebrow">RENTAL EKRAN · BİLGİ MERKEZİ</p><h1>LED ekran blogu</h1><p class="page-lead">Kiralama, satış, piksel aralığı, kurulum ve kontrol sistemleri üzerine uygulamadan gelen rehberler. <?php echo esc_html(count($posts)); ?> yazı, düzenli olarak güncellenir.</p><div class="hub-links"><a href="<?php echo rle_link('led-ekran-hesaplama'); ?>"><?php echo rle_icon('calc'); ?> Hesaplama aracı</a><a href="<?php echo rle_link('led-ekran-sozlugu'); ?>"><?php echo rle_icon('book'); ?> Sözlük</a><a href="<?php echo rle_link('sik-sorulan-sorular'); ?>"><?php echo rle_icon('check'); ?> Sık sorulan sorular</a></div></section>
<section class="section wrap compact">
    <?php if (!$posts): ?><p>Yayında blog yazısı yok. Teknik rehberler menüden ulaşılabilir.</p><?php else: ?>
    <?php if (count($cats) > 1): ?><div class="filter-chips" role="toolbar" aria-label="Kategoriye göre filtrele"><button type="button" class="chip is-active" data-filter="*" aria-pressed="true">Tümü</button><?php foreach ($cats as $k => $n): ?><button type="button" class="chip" data-filter="<?php echo esc_attr($k); ?>" aria-pressed="false"><?php echo esc_html($n); ?></button><?php endforeach; ?></div><?php endif; ?>
    <div class="blog-grid blog-grid--index" data-filter-grid><?php foreach ($posts as $i => $post) rle_blog_card($post, 'h2', $i === 0); ?></div>
    <?php endif; ?>
</section>
<div class="wrap"><?php rle_guides(); rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ ABOUT / COMPANY */
elseif ($route === 'hakkimizda'):
    $company = rle_company(); ?>
<section class="page-hero wrap"><p class="eyebrow">RENTAL EKRAN · KURUMSAL</p><h1>Hakkımızda</h1><p class="page-lead">Rental Ekran, <?php echo esc_html($company['legal']); ?> çatısı altında İstanbul Şişli’den LED ekran satış ve kiralama projeleri yürütür. Ürün seçiminden kuruluma kadar her adımı yazılı ve ölçülebilir tutarız.</p></section>
<section class="section wrap about-grid">
    <div class="prose">
        <h2>Kullanım alanından başlayan proje planı</h2>
        <p><a href="<?php echo rle_link(''); ?>">Rental Ekran</a> ile kalıcı ekran yatırımı ve etkinlik ihtiyaçlarını farklı kapsamlarla değerlendirin. <a href="<?php echo rle_link('led-ekran-satisi'); ?>">Satış projelerinde</a> model, montaj, kontrol sistemi ve bakım; <a href="<?php echo rle_link('led-ekran-kiralama'); ?>">kiralama taleplerinde</a> tarih, kurulum, söküm ve teknik ekip planı öne çıkar.</p>
        <p>Sahne ve fuarda <a href="<?php echo rle_link('rental-led-ekran'); ?>">taşınabilir kabinleri</a>, toplantı alanında <a href="<?php echo rle_link('cob'); ?>">COB seçeneklerini</a> içerik ve izleme mesafesiyle karşılaştırabilirsiniz. Görüşme öncesinde ölçü, şehir, mekân fotoğrafı ve kullanım takvimini paylaşmanız teknik değerlendirmenin başlangıcını oluşturur.</p>
        <?php foreach (rle_legacy_content('hakkimizda')['sections'] as $section): if ($section['title'] === 'İletişim') continue; ?><h2><?php echo esc_html($section['title']); ?></h2><?php foreach ($section['text'] as $text): ?><p><?php echo esc_html($text); ?></p><?php endforeach; ?><?php endforeach; ?>
        <h2>Çalışma ilkelerimiz</h2>
        <ul class="check-list"><li><?php echo rle_icon('check'); ?>Ürün adını değil, kullanım senaryosunu esas alırız.</li><li><?php echo rle_icon('check'); ?>Gerçek ekran ölçüsü, kabin adedi ve piksel sayısı teklifte yazılır.</li><li><?php echo rle_icon('check'); ?>Nakliye, kurulum, söküm ve operatör kalemleri ayrı gösterilir.</li><li><?php echo rle_icon('check'); ?>Doğrulanmamış teknik değer veya süre taahhüt etmeyiz.</li></ul>
    </div>
    <aside class="contact-card"><p class="eyebrow">ŞİRKET</p><h2>Rental Ekran</h2><dl class="spec-list"><div><dt>Unvan</dt><dd><?php echo esc_html($company['legal']); ?></dd></div><div><dt>Merkez</dt><dd><?php echo esc_html($settings['address']); ?></dd></div><div><dt>Telefon</dt><dd><a href="tel:<?php echo esc_attr($tel); ?>"><?php echo esc_html($settings['phone']); ?></a></dd></div><div><dt>E-posta</dt><dd><a href="mailto:<?php echo esc_attr($settings['email']); ?>"><?php echo esc_html($settings['email']); ?></a></dd></div></dl><a class="text-link" href="<?php echo rle_link('firma-bilgilerimiz'); ?>">Firma ve banka bilgileri →</a></aside>
</section>
<?php rle_field_gallery('Depodan sahaya: çalışma şeklimiz.', 'SAHADAN'); ?>
<?php rle_process_section(); ?>
<div class="wrap"><?php rle_cta(); ?></div>

<?php elseif ($route === 'firma-bilgilerimiz'):
    $company = rle_company(); $legacy = rle_legacy_content('firma-bilgilerimiz'); ?>
<section class="page-hero wrap"><p class="eyebrow">RENTAL EKRAN · KURUMSAL</p><h1>Firma bilgileri</h1><p class="page-lead">Teklif, sözleşme ve ödeme süreçleri için resmi şirket bilgilerimiz.</p></section>
<section class="section wrap compact company-grid">
    <?php foreach ($legacy['sections'] as $section): ?><article class="company-card"><p class="eyebrow"><?php echo esc_html($section['title']); ?></p><?php foreach ($section['text'] as $text): ?><p class="company-value"><?php echo esc_html($text); ?></p><?php endforeach; ?></article><?php endforeach; ?>
    <article class="company-card"><p class="eyebrow">İletişim</p><p class="company-value"><a href="tel:<?php echo esc_attr($tel); ?>"><?php echo esc_html($settings['phone']); ?></a><br><a href="mailto:<?php echo esc_attr($settings['email']); ?>"><?php echo esc_html($settings['email']); ?></a></p></article>
</section>
<section class="section wrap compact"><p class="small muted">Ödeme öncesinde banka bilgilerini lütfen telefonla teyit edin. Rental Ekran, hesap bilgisi değişikliğini e-posta ile tek taraflı bildirmez.</p></section>
<?php rle_map(); ?>
<div class="wrap"><?php rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ CORPORATE */
elseif (in_array($route, array('case-studies', 'shipment', 'partners', 'services'), true)): ?>
<section class="page-hero wrap"><p class="eyebrow">RENTAL EKRAN · KURUMSAL</p><h1><?php echo esc_html($page['name']); ?></h1><p class="page-lead"><?php echo esc_html($page['description']); ?></p></section>
<?php require RLE_DIR . 'templates/corporate.php'; ?>

<?php /* ------------------------------------------------------------ CALCULATOR */
elseif ($route === 'led-ekran-hesaplama'): ?>
<section class="page-hero wrap"><p class="eyebrow"><?php echo rle_icon('calc'); ?> ÜCRETSİZ ARAÇ</p><h1>LED ekran hesaplama</h1><p class="page-lead">İzleme mesafesine göre piksel aralığı, ekran ölçüsüne göre çözünürlük, kabin adedi, yaklaşık ağırlık ve güç tüketimi. Sonuçları tek tıkla teklif formuna aktarın.</p><?php rle_updated_line(); ?></section>
<div class="wrap"><?php rle_quick_answer('led-ekran-hesaplama'); ?></div>
<?php require RLE_DIR . 'templates/calculator.php'; ?>
<div class="wrap"><?php rle_render_faq('led-ekran-hesaplama', 'Hesaplama hakkında sorular'); rle_guides(); rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ GLOSSARY */
elseif ($route === 'led-ekran-sozlugu'):
    $terms = rle_glossary(); ?>
<section class="page-hero wrap"><p class="eyebrow"><?php echo rle_icon('book'); ?> BİLGİ MERKEZİ</p><h1>LED ekran sözlüğü</h1><p class="page-lead">Teklif ve teknik tablolarda karşınıza çıkan <?php echo esc_html(count($terms)); ?> terimin sade Türkçe açıklaması. Her terim, konuyu derinleştiren sayfaya bağlanır.</p><?php rle_updated_line(); ?></section>
<div class="wrap"><?php rle_quick_answer('led-ekran-sozlugu'); ?></div>
<section class="section wrap compact glossary-layout">
    <nav class="glossary-index" aria-label="Terimler"><p class="eyebrow">TERİMLER</p><ol><?php foreach ($terms as $t): ?><li><a href="#<?php echo esc_attr(sanitize_title($t[0])); ?>"><?php echo esc_html($t[0]); ?></a></li><?php endforeach; ?></ol></nav>
    <dl class="glossary"><?php foreach ($terms as $t): $url = rle_smart_url($t[2]); ?><div class="glossary-item" id="<?php echo esc_attr(sanitize_title($t[0])); ?>"><dt><?php echo esc_html($t[0]); ?></dt><dd><p><?php echo esc_html($t[1]); ?></p><?php if ($url): ?><a class="text-link" href="<?php echo esc_url($url); ?>">İlgili sayfa <?php echo rle_icon('arrow'); ?></a><?php endif; ?></dd></div><?php endforeach; ?></dl>
</section>
<div class="wrap"><?php rle_guides(); rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ FAQ HUB */
elseif ($route === 'sik-sorulan-sorular'): ?>
<section class="page-hero wrap"><p class="eyebrow">BİLGİ MERKEZİ</p><h1>LED ekran sık sorulan sorular</h1><p class="page-lead">Kiralama, satış, fiyat, kurulum ve teknik seçim üzerine en sık gelen soruların kısa yanıtları. Ayrıntı için her grubun kaynak sayfasına geçebilirsiniz.</p><div class="hub-links"><?php foreach (rle_faq_groups() as $g): if (!rle_keyword_faqs($g[1])) continue; ?><a href="#sss-<?php echo esc_attr($g[1] === '' ? 'genel' : $g[1]); ?>"><?php echo esc_html($g[0]); ?></a><?php endforeach; ?></div></section>
<section class="section wrap compact faq-hub">
    <?php foreach (rle_faq_groups() as $g): $faqs = rle_keyword_faqs($g[1]); if (!$faqs) continue; ?>
    <div class="faq-group" id="sss-<?php echo esc_attr($g[1] === '' ? 'genel' : $g[1]); ?>"><div class="faq-group-head"><h2><?php echo esc_html($g[0]); ?></h2><a class="text-link" href="<?php echo rle_link($g[1]); ?>">Kaynak sayfa <?php echo rle_icon('arrow'); ?></a></div><div class="faq-list"><?php rle_faq_list($faqs); ?></div></div>
    <?php endforeach; ?>
    <div class="faq-group"><div class="faq-group-head"><h2>Ürün aileleri</h2><a class="text-link" href="<?php echo rle_link('urunlerimiz'); ?>">Tüm modeller <?php echo rle_icon('arrow'); ?></a></div><div class="faq-list"><?php foreach (rle_products() as $p) rle_faq_list($p['questions']); ?></div></div>
</section>
<div class="wrap"><?php rle_cta(); ?></div>

<?php /* ------------------------------------------------------------ GUIDES */
else:
    ob_start();
    require RLE_DIR . 'templates/guides.php';
    $html = ob_get_clean();
    $toc = array();
    $html = preg_replace_callback('/<h2>(.*?)<\/h2>/s', function ($m) use (&$toc) {
        $text = trim(wp_strip_all_tags($m[1]));
        $id = sanitize_title($text);
        $toc[] = array($id, rtrim($text, '.'));
        return '<h2 id="' . esc_attr($id) . '">' . $m[1] . '</h2>';
    }, $html); ?>
<section class="page-hero wrap"><p class="eyebrow">RENTAL EKRAN · KARAR REHBERİ</p><h1><?php echo esc_html($page['name']); ?></h1><p class="page-lead"><?php echo esc_html($page['description']); ?></p><?php rle_updated_line(); ?></section>
<div class="wrap article-layout">
    <article class="guide-article prose"><?php rle_quick_answer($route); echo $html; ?></article>
    <aside class="article-aside">
        <?php if (count($toc) > 2): ?><nav class="toc" aria-label="Bu sayfada"><p class="eyebrow">BU SAYFADA</p><ol><?php foreach ($toc as $t): ?><li><a href="#<?php echo esc_attr($t[0]); ?>"><?php echo esc_html($t[1]); ?></a></li><?php endforeach; ?></ol></nav><?php endif; ?>
        <div class="aside-cta"><p class="aside-cta-title">Projeniz için teklif</p><p>Ölçü, şehir ve tarih yeterli. Yanıtı yazılı alırsınız.</p><a class="button button--sm" href="<?php echo rle_link('iletisim'); ?>#planlayici">Teklif alın <?php echo rle_icon('arrow'); ?></a><a class="aside-phone" href="tel:<?php echo esc_attr($tel); ?>"><?php echo rle_icon('phone'); ?> <?php echo esc_html($settings['phone']); ?></a></div>
    </aside>
</div>
<?php if ($route === 'istanbul-led-ekran') rle_map(); ?>
<div class="wrap"><?php rle_render_faq($route); rle_guides(); rle_cta(); ?></div>
<?php endif;
rle_render_shell_close();
