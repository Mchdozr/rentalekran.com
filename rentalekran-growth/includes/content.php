<?php
defined('ABSPATH') || exit;

/**
 * Editorial data shared by templates, schema and llms.txt.
 * Only facts that exist elsewhere on the site (product tables, company page,
 * settings) are stated as facts; everything else is framed as guidance.
 */

function rle_company() {
    return array(
        'brand' => 'Rental Ekran',
        'legal' => 'TAHA LED Dış Ticaret A.Ş.',
        'tax_office' => 'Şişli Vergi Dairesi',
        'tax_id' => '8160606453',
        'trade_registry' => '79014-5',
        'district' => 'Şişli',
        'city' => 'İstanbul',
        'postal' => '34382',
        'street' => 'Halide Edip Adıvar Mah. Gül 2 Sk. No:10a',
    );
}

/** Use cases on the home page, each pointing to the deepest existing page. */
function rle_use_cases() {
    return array(
        array('title' => 'Sahne ve konser', 'text' => 'Sahne arka planı, yan ekranlar ve kamera çekimine uygun yenileme hızı.', 'img' => 'sahne-led-ekran-acik-hava', 'alt' => 'Açık hava sahnesinde LED ekran kurulumu', 'link' => 'sahne-led-ekran-kiralama', 'post' => true, 'tag' => 'Kiralama'),
        array('title' => 'Fuar standı', 'text' => 'Stand yüksekliği, ziyaretçi mesafesi ve kısa kurulum süresine göre kabin planı.', 'img' => 'fuar-led-ekran-stand', 'alt' => 'Fuar standında LED ekran uygulamaları', 'link' => 'fuar-standinda-led-ekran-secimi', 'post' => true, 'tag' => 'Kiralama · Satış'),
        array('title' => 'Düğün, gala ve lansman', 'text' => 'Salon yerleşimi, sahneye bakış açısı ve fotoğraf/video çekimi birlikte planlanır.', 'img' => 'gala-etkinlik-led-ekran', 'alt' => 'Gala etkinliğinde sahne arkası LED ekran', 'link' => 'dugun-led-ekran-kiralama', 'post' => true, 'tag' => 'Kiralama'),
        array('title' => 'Mağaza vitrini', 'text' => 'Cam yüzeyde içerik gösterirken mağazanın içini görünür bırakan transparan çözümler.', 'img' => 'transparan', 'alt' => 'Vitrin için transparan LED ekran', 'link' => 'transparan-led-ekran', 'post' => false, 'tag' => 'Satış'),
        array('title' => 'Toplantı ve konferans', 'text' => 'Küçük yazı ve tabloların yakından okunduğu salonlar için ince piksel COB seçenekleri.', 'img' => 'cob', 'alt' => 'Toplantı salonu için COB LED ekran', 'link' => 'konferans-toplanti-led-ekran', 'post' => true, 'tag' => 'Satış'),
        array('title' => 'Zemin ve deneyim alanı', 'text' => 'Üzerinde yürünebilen floor LED ile sahne ve fuar zemininde etkileşimli görüntü.', 'img' => 'floor', 'alt' => 'Floor zemin LED ekran', 'link' => 'floor', 'post' => false, 'tag' => 'Kiralama · Satış'),
    );
}

function rle_process_steps() {
    return array(
        array('n' => '01', 'title' => 'İhtiyacı anlatın', 'text' => 'Kullanım amacı, hedef ölçü, şehir ve tarih. Mekân fotoğrafı varsa ekleyin.'),
        array('n' => '02', 'title' => 'Teknik değerlendirme', 'text' => 'İzleme mesafesi, içerik ve ortam koşullarına göre ürün ailesi ve piksel aralığı belirlenir.'),
        array('n' => '03', 'title' => 'Yazılı teklif', 'text' => 'Gerçek ekran ölçüsü, kabin adedi, kontrol sistemi, nakliye ve kurulum kalemleri ayrı yazılır.'),
        array('n' => '04', 'title' => 'Kurulum ve destek', 'text' => 'Onaylanan takvimle kurulum, test ve teslim. Kiralamada söküm; satışta eğitim ve servis kapsamı.'),
    );
}

/** Real photographs from the Rental Ekran media library. */
function rle_field_photos() {
    return array(
        array('img' => 'fuar-led-ekran-stand', 'alt' => 'Fuar alanında LED ekran ve küp LED uygulamaları', 'caption' => 'Fuar standı — farklı LED ekran tiplerinin bir arada kullanımı'),
        array('img' => 'sahne-led-ekran-acik-hava', 'alt' => 'Açık hava sahnesinde truss sistemine kurulmuş LED ekran', 'caption' => 'Açık hava sahnesi — truss üzerinde LED ekran'),
        array('img' => 'gala-etkinlik-led-ekran', 'alt' => 'Gece düzenlenen gala etkinliğinde LED ekran', 'caption' => 'Gala ve davet — sahne arkası görüntü'),
        array('img' => 'rental-led-ekran-stok', 'alt' => 'Depoda test edilen rental LED ekran kabinleri', 'caption' => 'Depo — sevkiyat öncesi kabin hazırlığı'),
        array('img' => 'led-ekran-flight-case', 'alt' => 'LED ekran kabinleri için flight case taşıma kutuları', 'caption' => 'Lojistik — flight case ile güvenli taşıma'),
        array('img' => 'rental-kabin-arka-yuz', 'alt' => 'Rental LED ekran kabininin arka yüzü ve taşıma kolu', 'caption' => 'Kabin — arka yüz, kilitler ve taşıma kolu'),
    );
}

/** Extra gallery images per product (manifest keys). */
function rle_product_gallery($slug) {
    $map = array(
        'rental-led-ekran' => array(
            array('rental-led-ekran', 'Rental LED ekran kabini ön ve arka görünüm'),
            array('rental-kabin-anatomisi', 'Rental LED ekran kabin anatomisi: hızlı kilitler, ağ arayüzü, kollar ve modül bağlantı plakası'),
            array('rental-kabin-cicek', 'Rental LED ekran kabini — ön yüz görüntüsü ve arka kasa'),
            array('rental-kabin-elma', 'Rental LED ekran kabini — ön yüz ve arka bağlantı kutusu'),
            array('rental-kabin-manzara', 'Rental LED ekran kabini — yan yana ön ve arka görünüm'),
            array('rental-kabin-arka-yuz', 'Rental LED ekran kabininin arka yüzü'),
            array('rental-led-ekran-stok', 'Sevkiyat öncesi test edilen rental LED ekran kabinleri'),
        ),
        'air-star' => array(
            array('air-star', 'AIR / STAR modüler LED ekran kabini'),
            array('rental-kabin-dub', 'Modüler LED ekran kabini ön ve arka görünüm'),
            array('rental-kabin-ali', 'Hafif modüler LED ekran kabini'),
        ),
        'front' => array(array('front', 'Front ön bakımlı LED ekran kabini')),
        'cob' => array(array('cob', 'COB LED ekran modül ve kabin yapısı')),
        'gob' => array(array('gob', 'GOB kaplamalı LED ekran modülü')),
        'floor' => array(array('floor', 'Floor zemin LED ekran')),
        'transparan-led-ekran' => array(array('transparan', 'Transparan LED ekran vitrin uygulaması')),
    );
    return isset($map[$slug]) ? $map[$slug] : array();
}

/** Short answers shown above the fold of guides and used by llms.txt. */
function rle_quick_answers() {
    return array(
        '' => 'LED ekran, ışık yayan diyotlardan oluşan modüllerin kabinlerde birleşmesiyle istenen ölçüde kurulan dijital görüntü yüzeyidir. Rental Ekran, İstanbul Şişli merkezli olarak sahne, fuar, vitrin ve kurumsal alanlar için LED ekran satışı ve kiralaması yapar; teklifler ölçü, izleme mesafesi ve mekâna göre hazırlanır.',
        'led-ekran-kiralama' => 'LED ekran kiralama; sahne, fuar, düğün ve lansman gibi belirli tarihli etkinliklerde taşınabilir rental kabinlerle kurulan geçici ekran hizmetidir. Fiyatı ekran ölçüsü, piksel aralığı, gün sayısı, şehir, nakliye, kurulum ve operatör kapsamı belirler.',
        'led-ekran-satisi' => 'LED ekran satışı; mağaza, lobi, toplantı salonu ve sabit sahne gibi kalıcı kullanım alanları için ekranın satın alınıp monte edilmesidir. Teklif piksel aralığı, kabin, kontrol sistemi, montaj, garanti ve servis kapsamıyla yazılır.',
        'istanbul-led-ekran' => 'Rental Ekran’ın iletişim noktası İstanbul Şişli’dedir. İstanbul’daki LED ekran kiralama ve satış projelerinde yerinde keşif planlanabilir; diğer şehirlerde fotoğraf ve plan üzerinden değerlendirme yapılır.',
        'led-ekran-fiyatlari' => 'LED ekran fiyatı tek bir metrekare değeriyle belirlenmez. Piksel aralığı, kabin tipi, iç/dış mekân koruması, kontrol sistemi, montaj ve servis kapsamı fiyatı birlikte oluşturur; kiralamada gün sayısı, nakliye ve ekip de eklenir.',
        'led-ekran-secim-rehberi' => 'Doğru LED ekran; gösterilecek içerik, en yakın izleyici mesafesi, ekranın sabit mi taşınabilir mi olacağı ve ortam ışığına göre seçilir. Kaba kural olarak piksel aralığı (mm) değeri, metre cinsinden en yakın rahat izleme mesafesine yakındır.',
        'ic-mekan-dis-mekan-led-ekran' => 'İç mekân LED ekranlar daha düşük parlaklık ve daha ince piksel aralığıyla yakın izleme için; dış mekân ekranlar güneş altında görünür olacak yüksek parlaklık ve belgelenmiş su/toz korumasıyla (IP sınıfı) tasarlanır. Seçim model belgesiyle doğrulanır.',
        'led-ekran-hesaplama' => 'LED ekran hesabında çözünürlük ≈ ekran genişliği (mm) ÷ piksel aralığı (mm) formülüyle bulunur. En yakın rahat izleme mesafesi kabaca piksel aralığı kadar metredir (P2.6 için ≈ 2,6 m); kabin adedi hedef ölçünün kabin ölçüsüne bölünüp yukarı yuvarlanmasıyla çıkar.',
        'led-ekran-sozlugu' => 'LED ekran sözlüğü; piksel aralığı, nit, yenileme hızı, kabin, SMD, COB, GOB, IP koruma sınıfı ve kontrol sistemi gibi teklif ve teknik tablolarda geçen terimleri sade Türkçeyle açıklar.',
    );
}

/** Glossary terms (DefinedTermSet on /led-ekran-sozlugu/). */
function rle_glossary() {
    return array(
        array('LED ekran', 'Kırmızı, yeşil ve mavi ışık yayan diyotların (LED) piksel olarak dizildiği modüllerin kabinlerde birleştirilmesiyle oluşturulan dijital görüntü yüzeyi. Projeksiyondan farklı olarak ışığı kendisi üretir; bu yüzden aydınlık ortamda da görünür.', 'led-ekran-secim-rehberi'),
        array('Piksel aralığı (pitch)', 'İki komşu pikselin merkezleri arasındaki mesafe; milimetreyle ifade edilir ve ürün adlarında P harfiyle yazılır (P2.6 = 2,6 mm). Değer küçüldükçe aynı alanda daha fazla piksel olur ve ekran daha yakından izlenebilir.', 'led-ekran-hesaplama'),
        array('Çözünürlük', 'Ekranın yatay ve dikey toplam piksel sayısı. Yaklaşık olarak genişlik (mm) ÷ piksel aralığı (mm) ile hesaplanır; kesin değer kabin çözünürlüğü × kabin adedidir.', 'led-ekran-hesaplama'),
        array('Piksel yoğunluğu', 'Bir metrekaredeki piksel sayısı (piksel/m²). P2.6 bir ekranda yaklaşık 147.456 piksel/m² bulunur; teknik tablolarda karşılaştırma için kullanılır.', null),
        array('İzleme mesafesi', 'İzleyicinin ekrana olan uzaklığı. Pratik başlangıç kuralı: en yakın rahat izleme mesafesi (m) ≈ piksel aralığı (mm). İdeal izleme mesafesi genellikle bunun 2–3 katıdır.', 'led-ekran-hesaplama'),
        array('Modül', 'LED’lerin ve sürücü devrelerin bulunduğu, kabinin ön yüzünü oluşturan küçük panel (ör. 250 × 250 mm). Arızada tek modül değiştirilebilir.', null),
        array('Kabin', 'Modülleri, güç kaynağını ve alıcı kartı taşıyan metal gövde. Ekran, kabinlerin yan yana ve üst üste kilitlenmesiyle istenen ölçüye getirilir (ör. 500 × 500 mm, 500 × 1000 mm).', 'rental-led-ekran'),
        array('Rental kabin', 'Sık kurulup sökülecek şekilde hafif, hızlı kilitli ve taşıma kollu tasarlanmış kabin. “Rental” ürün tipini anlatır; satın alınabilir de kiralanabilir de.', 'rental-led-ekran'),
        array('Ön bakım (front service)', 'Modüllerin ve parçaların ekranın önünden sökülebildiği yapı. Duvara yakın montajda arkada servis boşluğu bırakmayı gereksiz kılar.', 'front'),
        array('Arka bakım (rear service)', 'Bakımın kabinin arkasından yapıldığı yapı. Sahne ve fuar gibi arkası erişilebilir kurulumlarda yaygındır.', 'rental-led-ekran'),
        array('SMD', 'Surface Mounted Device: kırmızı, yeşil ve mavi çiplerin tek bir küçük pakette bulunduğu LED tipi (ör. SMD 1515, SMD 2020). En yaygın LED paketleme teknolojisidir.', null),
        array('COB', 'Chip on Board: LED çiplerinin doğrudan devre kartına yerleştirilip tek parça kaplandığı teknoloji. Darbeye dayanıklı, ince piksel aralığına uygun ve yakın izlemede pürüzsüz görüntü verir.', 'cob'),
        array('GOB', 'Glue on Board: standart SMD modül yüzeyinin şeffaf koruyucu reçineyle kaplanması. Darbe, toz ve neme karşı yüzeyi korur; IP sınıfını tek başına garanti etmez.', 'gob'),
        array('IP koruma sınıfı', 'Toz ve suya karşı korumayı gösteren standart kod (ör. IP65). İlk rakam katı cisim, ikinci rakam su korumasıdır. Ön ve arka yüz için farklı olabilir; model belgesinden kontrol edilir.', 'ic-mekan-dis-mekan-led-ekran'),
        array('Parlaklık (nit, cd/m²)', 'Ekranın birim alandan yaydığı ışık miktarı. İç mekânda yaklaşık 600–1.200 nit çoğu zaman yeterlidir; güneş alan dış mekânda çok daha yüksek değerler gerekir.', 'ic-mekan-dis-mekan-led-ekran'),
        array('Kontrast oranı', 'En parlak beyaz ile en koyu siyah arasındaki oran (ör. 8000:1). Siyah LED yüzeyler ve koyu maskeler kontrastı artırır.', null),
        array('Yenileme hızı (refresh rate)', 'LED’lerin saniyede kaç kez tazelendiği (Hz). Kamera ile çekilen sahnelerde titreme çizgilerini önlemek için yüksek yenileme hızı (ör. ≥3840 Hz, tercihen 7680 Hz) önemlidir.', 'led-ekran-kiralama'),
        array('Kare hızı', 'Saniyede gösterilen görüntü karesi sayısı (ör. 60 Hz). Yenileme hızıyla karıştırılmamalıdır.', null),
        array('Gri seviye (grayscale)', 'Her renk kanalının kaç ton kademeyle gösterilebildiği (ör. 14–16 bit). Düşük parlaklıkta yumuşak geçişler için belirleyicidir.', null),
        array('Tarama (scan) oranı', 'Bir modüldeki LED satırlarının sırayla sürülme oranı (ör. 1/16, 1/32 tarama). Güç, parlaklık ve yenileme davranışını etkiler.', null),
        array('Görüş açısı', 'Görüntünün renk ve parlaklığını koruyarak izlenebildiği yatay/dikey açı (ör. 160° / 140°). Geniş salonlarda yan koltuklar için önemlidir.', null),
        array('Gönderici kart (sending card)', 'Bilgisayar veya video işlemciden gelen görüntüyü LED ekranın anlayacağı veriye çeviren kart. Ekranın kaç piksel sürebileceğini sınırlar.', 'led-ekran-kontrol-sistemi-secimi'),
        array('Alıcı kart (receiving card)', 'Her kabinde bulunan ve gönderici karttan gelen veriyi modüllere dağıtan kart.', 'led-ekran-kontrol-sistemi-secimi'),
        array('Video işlemci', 'Birden fazla kaynağı (kamera, bilgisayar, medya oynatıcı) ölçekleyip ekran çözünürlüğüne uyduran ve kaynaklar arasında geçiş yapan cihaz.', 'led-ekran-kontrol-sistemi-secimi'),
        array('Kalibrasyon', 'Farklı modül ve kabinlerin renk ve parlaklıklarının eşitlenmesi. Sonradan eklenen yedek modüllerde renk farkını giderir.', 'led-ekran-yedek-modul-bakim'),
        array('Moiré', 'Ekranı kamera ile çekerken piksel ızgarası ile kamera sensörünün çakışmasından oluşan dalgalı desen. Piksel aralığı, kamera mesafesi ve odak ile azaltılır.', 'sahne-led-ekran-kiralama'),
        array('Truss / askı sistemi', 'Ekranın sahnede havada asılması veya yerden yükseltilmesi için kullanılan alüminyum taşıyıcı yapı. Yük hesabı ve sabitleme mekâna göre planlanır.', 'sahne-led-ekran-kiralama'),
        array('Flight case', 'Kabinleri taşıma sırasında darbeye karşı koruyan tekerlekli taşıma kutusu. Rental sistemlerde nakliye hacmini ve kurulum hızını belirler.', 'led-ekran-kurulum-ve-nakliye'),
        array('Transparan (şeffaf) LED', 'LED şeritlerin arasında boşluk bırakılarak arkasının görünmesine izin veren ekran tipi. Vitrin ve cam cephelerde kullanılır; şeffaflık oranı yüzde olarak belirtilir.', 'transparan-led-ekran'),
        array('Fine pitch', 'Genellikle P2.0 ve altı ince piksel aralığına sahip ekranlar için kullanılan sınıf adı. Toplantı odası ve kontrol merkezi gibi yakın izleme alanlarına yöneliktir.', 'cob'),
    );
}

/** Aggregated FAQ hub groups: [title, source slug]. */
function rle_faq_groups() {
    return array(
        array('Genel', ''),
        array('LED ekran kiralama', 'led-ekran-kiralama'),
        array('LED ekran satışı', 'led-ekran-satisi'),
        array('Fiyat ve teklif', 'led-ekran-fiyatlari'),
        array('İstanbul ve keşif', 'istanbul-led-ekran'),
        array('Seçim ve teknik', 'led-ekran-secim-rehberi'),
        array('İç / dış mekân', 'ic-mekan-dis-mekan-led-ekran'),
        array('Hesaplama', 'led-ekran-hesaplama'),
    );
}
