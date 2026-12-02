<?php
defined('ABSPATH') || exit;
$phone = esc_html($settings['phone']);
$tel = esc_attr(preg_replace('/[^+0-9]/', '', $settings['phone']));
?>
<?php if ($route === 'services'): ?>
<section class="section wrap compact">
    <div class="service-grid">
        <article class="service-card"><span class="service-num">01</span><h2>LED ekran satışı</h2><p><a href="<?php echo rle_link(''); ?>">Rental Ekran</a> ile <a href="<?php echo rle_link('led-ekran-satisi'); ?>">satış kapsamını</a> kullanım sıklığına göre oluşturun. Ürün ailesi, piksel aralığı, kontrol sistemi ve montaj kapsamına göre kalıcı ekran yatırımı planlarız. Teklif, seçilen modelin güncel belgesi ve projenizin ölçüsüyle hazırlanır.</p><ul class="check-list"><li><?php echo rle_icon('check'); ?>Model ve piksel aralığı önerisi</li><li><?php echo rle_icon('check'); ?>Kontrol sistemi ve içerik oynatıcı</li><li><?php echo rle_icon('check'); ?>Garanti, eğitim ve servis kapsamı</li></ul></article>
        <article class="service-card"><span class="service-num">02</span><h2>LED ekran kiralama</h2><p>Fuar, sahne, lansman ve toplantılar için tarih, süre, şehir ve mekân bilgisiyle <a href="<?php echo rle_link('led-ekran-kiralama'); ?>">kiralama kapsamını</a> netleştiririz. Stok ve ekip uygunluğu teklif aşamasında teyit edilir.</p><ul class="check-list"><li><?php echo rle_icon('check'); ?>Rental kabin, truss ve zemin desteği</li><li><?php echo rle_icon('check'); ?>Video işlemci ve kaynak geçişleri</li><li><?php echo rle_icon('check'); ?>Operatör, kurulum ve söküm</li></ul></article>
        <article class="service-card"><span class="service-num">03</span><h2>Keşif ve ölçü</h2><p>İzleme mesafesi, montaj yüzeyi, elektrik hazırlığı ve bakım erişimi teklifi belirler. İstanbul projelerinde yerinde değerlendirme; diğer şehirlerde fotoğraf ve plan üzerinden ilerler. Duvara yakın yerleşimde <a href="<?php echo rle_link('front'); ?>">ön bakım seçeneklerini</a>, yakın sunum alanında <a href="<?php echo rle_link('cob'); ?>">COB serisini</a> kullanım koşullarıyla karşılaştırın.</p></article>
        <article class="service-card"><span class="service-num">04</span><h2>Kurulum ve teknik destek</h2><p>Nakliye, kurulum, söküm ve operatör ihtiyacı proje koşullarına göre ayrı kalemlerle yazılır. Garanti ve servis kapsamı model bazında teklifte belirtilir. Ayrıntılar için <a href="<?php echo rle_link('shipment'); ?>">sevkiyat ve kurulum</a> sayfasına bakın.</p></article>
    </div>
</section>
<?php rle_process_section(); ?>
<?php rle_field_gallery('Hizmetin arkasındaki hazırlık.', 'SAHADAN'); ?>
<?php elseif ($route === 'case-studies'): ?>
<section class="section wrap compact" aria-label="Uygulama alanları"><div class="use-grid">
<?php foreach (rle_use_cases() as $u): $url = rle_smart_url($u['link']); if (!$url) $url = rle_navigation_url('led-ekran-kiralama'); ?>
<a class="use-card" href="<?php echo esc_url($url); ?>"><span class="use-media"><?php echo rle_img($u['img'], $u['alt'], '(max-width: 640px) 92vw, (max-width: 1100px) 46vw, 400px'); ?></span><span class="use-copy"><span class="use-tag"><?php echo esc_html($u['tag']); ?></span><h2 class="use-title"><?php echo esc_html($u['title']); ?></h2><span class="use-text"><?php echo esc_html($u['text']); ?></span><span class="text-link">Rehbere geçin <?php echo rle_icon('arrow'); ?></span></span></a>
<?php endforeach; ?>
</div></section>
<?php rle_field_gallery(); ?>
<section class="section wrap prose narrow"><h2>Proje tipinden ürün seçimine</h2><p><a href="<?php echo rle_link(''); ?>">Rental Ekran</a> ürünlerini mekân, izleme mesafesi ve kullanım süresine göre karşılaştırın. Etkinlikte <a href="<?php echo rle_link('rental-led-ekran'); ?>">rental kabinler</a>, kalıcı duvar yerleşiminde <a href="<?php echo rle_link('front'); ?>">ön bakım çözümleri</a> değerlendirmeye başlangıç sağlayabilir. Kesin model için içerik örneğini ve hedef ölçüyü paylaşın.</p><p>Fuar standında ekran oranı ve ziyaretçi mesafesi; sahnede taşıyıcı sistem, kamera çekimi ve kaynak geçişleri birlikte planlanır. Vitrinde güneş yönü ve içerik kontrastı, toplantı salonunda en uzak koltuktan okunabilirlik, zemin uygulamasında yük dağılımı ve kablo güzergâhı belirleyicidir.</p></section>
<?php elseif ($route === 'shipment'): ?>
<section class="section wrap compact ship-layout">
    <div class="prose">
        <h2>Sevkiyat öncesi hazırlık</h2><p><a href="<?php echo rle_link(''); ?>">Rental Ekran</a> projeniz için teslim adresini, saha sorumlusunu, yükleme girişini ve kurulum aralığını birlikte netleştirir. <a href="<?php echo rle_link('rental-led-ekran'); ?>">Rental kabinlerde</a> taşıma kutuları ve kurulum sırası; sabit ekranlarda montaj alanının hazırlığı lojistiği etkiler.</p><p>Mekân fotoğraflarıyla kapı, merdiven ve asansör erişimini paylaşın. Zeminin veya askı noktalarının uygunluğu teknik değerlendirmeyle belirlenmeli; güç ve veri hatlarının nereden geleceği saha çalışmasından önce işaretlenmelidir.</p>
        <h2>Nakliye</h2><p>Kabin sayısı, paketleme ve varış şehri nakliye kapsamını belirler. Kabinler darbeye karşı flight case’lerde taşınır. İstanbul dışı taleplerde süre ve teslim şekli teklifte yazılır; aynı gün teslimat taahhüdü verilmez.</p>
        <h2>Kurulum</h2><p>Askı, zemin, duvar veya taşınabilir taşıyıcı yapı ayrı planlanır. Mekânın yükleme kapısı, asansör ve çalışma saatleri kurulumu etkiler. Kurulum sonrası tüm kabinler test görüntüsüyle kontrol edilir.</p>
        <h2>Söküm ve iade</h2><p>Etkinliğin bitişi ile mekânın boşaltılma saati aynı olmayabilir; söküm ekibinin girişini ve araç erişimini takvime ekleyin. Kiralama işlerinde söküm tarihi, stok dönüşü ve hasar kontrolü teslim tutanağıyla netleşir.</p>
        <h2>Saha kontrol listesi</h2><ul class="check-list"><li><?php echo rle_icon('check'); ?>Teslim adresi, saha sorumlusu ve telefon</li><li><?php echo rle_icon('check'); ?>Yükleme kapısı ölçüsü, asansör ve araç bekleme alanı</li><li><?php echo rle_icon('check'); ?>Kurulum ve söküm için ayrılan saat aralığı</li><li><?php echo rle_icon('check'); ?>Elektrik noktası, sigorta kapasitesi ve veri hattı güzergâhı</li><li><?php echo rle_icon('check'); ?>Askı noktası veya zemin taşıma kapasitesi bilgisi</li></ul>
        <p>Sevkiyat için ölçü, tarih ve adresi <a href="tel:<?php echo $tel; ?>"><?php echo $phone; ?></a> veya <a href="<?php echo rle_link('iletisim'); ?>">teklif formu</a> üzerinden paylaşın.</p>
    </div>
    <div class="ship-media" data-lightbox-group>
        <figure><?php echo rle_img('led-ekran-flight-case', 'LED ekran kabinleri için flight case taşıma kutuları', '(max-width: 900px) 92vw, 40vw'); ?><figcaption>Flight case ile korumalı taşıma</figcaption></figure>
        <figure><?php echo rle_img('rental-led-ekran-stok-2', 'Sevkiyat öncesi test edilen LED ekran kabinleri', '(max-width: 900px) 92vw, 40vw'); ?><figcaption>Sevkiyat öncesi depo testi</figcaption></figure>
    </div>
</section>
<?php else: ?>
<section class="section wrap compact">
    <div class="service-grid">
        <article class="service-card"><span class="service-num">01</span><h2>Proje ortaklığı</h2><p><a href="<?php echo rle_link(''); ?>">Rental Ekran</a> ile çalışırken nihai kullanım alanını ve ekiplerin sorumluluklarını ilk aşamada paylaşın. Ajans, organizasyon ve uygulama ekipleriyle satış veya kiralama işlerini ürün ve teknik kapsam üzerinden yürütürüz. Stok ve model uygunluğu her işte ayrıca teyit edilir.</p></article>
        <article class="service-card"><span class="service-num">02</span><h2>Ürün ve hizmet kapsamı</h2><p>Geçici organizasyonlarda <a href="<?php echo rle_link('led-ekran-kiralama'); ?>">kiralama hizmeti</a> ile <a href="<?php echo rle_link('rental-led-ekran'); ?>">taşınabilir kabin seçimini</a> ayrı değerlendirin. Kalıcı mağaza veya kurumsal projelerde kontrol sistemi, içerik yönetimi ve bakım erişimini teklif öncesinde belirleyin.</p></article>
        <article class="service-card"><span class="service-num">03</span><h2>Nasıl ilerleriz</h2><p>İhtiyaç özeti, ölçü, şehir ve tarih ile başlayın. Uygun ürün ailesi, kontrol sistemi ve kurulum yöntemi yazılı teklifte toplanır. Kurulumu hangi ekibin yapacağı, taşıyıcı yapının kim tarafından hazırlanacağı ve saha iletişimi yazılı kapsamda yer alır.</p></article>
        <article class="service-card"><span class="service-num">04</span><h2>Başvuru</h2><p>Ortaklık ve bayi talepleriniz için <a href="mailto:<?php echo esc_attr($settings['email']); ?>"><?php echo esc_html($settings['email']); ?></a> veya <a href="tel:<?php echo $tel; ?>"><?php echo $phone; ?></a> üzerinden firma bilgilerinizle yazın.</p></article>
    </div>
</section>
<?php endif; ?>
<div class="wrap"><?php rle_cta(); ?></div>
