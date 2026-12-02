<?php
defined('ABSPATH') || exit;
$pitches = array('0.93' => 'P0.93 (COB)', '1.25' => 'P1.25 (COB)', '1.56' => 'P1.56 (COB)', '1.953' => 'P1.953', '2.604' => 'P2.604', '2.976' => 'P2.976', '3.91' => 'P3.91', '4.81' => 'P4.81', '5.95' => 'P5.95', '7.8' => 'P7.8', '10' => 'P10');
$cabinets = array('500x500' => '500 × 500 mm (rental / AIR)', '500x1000' => '500 × 1000 mm (rental / AIR)', '600x337.5' => '600 × 337,5 mm (COB)', '960x960' => '960 × 960 mm (dış mekân)', '1000x500' => '1000 × 500 mm');
?>
<section class="section wrap compact" id="hesaplayici">
    <form class="calc" data-calc novalidate>
        <div class="calc-inputs">
            <fieldset><legend>Ekran ölçüsü</legend>
                <div class="form-grid">
                    <label>Hedef genişlik (m)<input name="w" type="number" min="0.5" max="100" step="0.1" value="4" inputmode="decimal"></label>
                    <label>Hedef yükseklik (m)<input name="h" type="number" min="0.3" max="60" step="0.1" value="2.25" inputmode="decimal"></label>
                    <label class="full">Kabin ölçüsü<select name="cab"><?php foreach ($cabinets as $k => $v): ?><option value="<?php echo esc_attr($k); ?>"><?php echo esc_html($v); ?></option><?php endforeach; ?></select></label>
                </div>
                <div class="ratio-presets" role="group" aria-label="Hazır oranlar"><span>Oran:</span><button type="button" data-ratio="16:9">16:9</button><button type="button" data-ratio="4:3">4:3</button><button type="button" data-ratio="21:9">21:9</button><button type="button" data-ratio="1:1">1:1</button></div>
            </fieldset>
            <fieldset><legend>Görüntü</legend>
                <div class="form-grid">
                    <label>Piksel aralığı<select name="pitch"><?php foreach ($pitches as $k => $v): ?><option value="<?php echo esc_attr($k); ?>"<?php selected($k, '2.604'); ?>><?php echo esc_html($v); ?></option><?php endforeach; ?></select></label>
                    <label>En yakın izleyici (m)<input name="d" type="number" min="0.5" max="200" step="0.5" value="3" inputmode="decimal"></label>
                </div>
            </fieldset>
            <details class="calc-advanced"><summary>Gelişmiş: ağırlık ve güç varsayımları</summary>
                <div class="form-grid">
                    <label>Ağırlık (kg/m²)<input name="kg" type="number" min="5" max="80" step="1" value="30" inputmode="decimal"></label>
                    <label>Ortalama güç (W/m²)<input name="wavg" type="number" min="50" max="1500" step="10" value="300" inputmode="decimal"></label>
                </div>
                <p class="small muted">Varsayılanlar Rental LED teknik tablosundan alınmıştır: 500 × 500 mm kabin 7,5 ± 1 kg (≈ 30 kg/m²), ortalama güç 260–320 W/m², maksimum 520–640 W/m². Dış mekân ve farklı modellerde değerler değişir.</p>
            </details>
        </div>
        <div class="calc-output" aria-live="polite">
            <div class="calc-preview" aria-hidden="true"><div class="calc-screen" data-out="preview"><span data-out="gridlabel">8 × 5 kabin</span></div></div>
            <dl class="calc-results">
                <div class="is-key"><dt>Gerçek ekran ölçüsü</dt><dd data-out="size">4,00 × 2,50 m</dd></div>
                <div class="is-key"><dt>Çözünürlük</dt><dd data-out="res">1536 × 960 px</dd></div>
                <div><dt>Kabin adedi</dt><dd data-out="count">40 kabin (8 × 5)</dd></div>
                <div><dt>Ekran alanı</dt><dd data-out="area">10,00 m²</dd></div>
                <div><dt>Toplam piksel</dt><dd data-out="px">1.474.560</dd></div>
                <div><dt>En-boy oranı</dt><dd data-out="ratio">1,60 : 1 (16:10’a yakın)</dd></div>
                <div><dt>Yaklaşık ağırlık</dt><dd data-out="kg">≈ 300 kg</dd></div>
                <div><dt>Güç (ort. / maks.)</dt><dd data-out="power">≈ 3,0 / 6,0 kW</dd></div>
                <div><dt>İdeal izleme aralığı</dt><dd data-out="view">≈ 5–8 m</dd></div>
            </dl>
            <p class="calc-advice" data-out="advice">En yakın izleyici 3 m: P2.5–P3.9 aralığı başlangıç için uygundur. Seçtiğiniz P2.604 bu mesafe için uygun.</p>
            <div class="actions"><a class="button" data-out="quote" href="<?php echo esc_url(rle_navigation_url('led-ekran-teklif')); ?>#planlayici">Bu ölçüyle teklif isteyin <?php echo rle_icon('arrow'); ?></a><button class="button button--ghost" type="button" data-copy><?php echo rle_icon('check'); ?> Sonucu kopyala</button></div>
            <p class="small muted">Sonuçlar yaklaşık değerdir. Kesin çözünürlük, ağırlık ve güç; seçilen modelin teknik belgesi ve montaj projesiyle teklif aşamasında doğrulanır.</p>
        </div>
    </form>
</section>
<section class="section wrap prose narrow" aria-labelledby="formula-title">
    <h2 id="formula-title">Hesaplamalar nasıl yapılıyor?</h2>
    <h3>1. Kabin adedi ve gerçek ölçü</h3>
    <p>Hedef genişlik kabin genişliğine, hedef yükseklik kabin yüksekliğine bölünür ve her ikisi yukarı yuvarlanır. Gerçek ekran ölçüsü bu tam sayıların kabin ölçüsüyle çarpımıdır. Örnek: 500 × 500 mm kabinle 4 × 3 m hedef için 8 × 6 = 48 kabin gerekir ve ekran tam 4,00 × 3,00 m olur.</p>
    <h3>2. Çözünürlük</h3>
    <p>Bir kabinin piksel sayısı, kabin kenarı (mm) ÷ piksel aralığı (mm) ile bulunur: 500 mm ÷ 2,604 mm ≈ 192 piksel. Ekran çözünürlüğü = yatay kabin adedi × 192 ve dikey kabin adedi × 192’dir. Rental Ekran teknik tablosundaki 500 × 500 mm kabin çözünürlükleri: P1.953 için 256 × 256, P2.604 için 192 × 192, P2.976 için 168 × 168, P3.91 için 128 × 128.</p>
    <h3>3. Piksel aralığı ve izleme mesafesi</h3>
    <p>Başlangıç kuralı: en yakın rahat izleme mesafesi (metre) ≈ piksel aralığı (milimetre). İdeal izleme mesafesi bunun yaklaşık 2–3 katıdır. Küçük yazı gösterilecekse daha ince aralık, yalnızca video gösterilecekse daha geniş aralık değerlendirilebilir. Ayrıntılı tablo için <a href="<?php echo rle_link('led-ekran-secim-rehberi'); ?>">seçim rehberine</a> bakın.</p>
    <h3>4. Ağırlık ve güç</h3>
    <p>Ağırlık, ekran alanı × metrekare başına kabin ağırlığıdır; taşıyıcı sistem, truss ve kablolar ayrıca eklenir. Güç tüketimi ortalama ve maksimum W/m² değerleriyle hesaplanır; elektrik altyapısı maksimum değere göre planlanmalıdır. Terimlerin açıklamaları için <a href="<?php echo rle_link('led-ekran-sozlugu'); ?>">LED ekran sözlüğüne</a> göz atın.</p>
</section>
