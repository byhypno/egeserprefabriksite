<?php
class ControllerInformationEgeserCity extends Controller {
    public function index() {
        $cities = $this->getCities();
        $key = isset($this->request->get['city']) ? strtolower(trim((string)$this->request->get['city'])) : '';

        if (!isset($cities[$key])) {
            return $this->notFound();
        }

        $city = $cities[$key];
        $base = rtrim($this->config->get('config_url'), '/');
        $canonical = $base . '/' . $city['slug'];

        $this->document->setTitle($city['meta_title']);
        $this->document->setDescription($city['meta_description']);
        $this->document->addLink($canonical, 'canonical');

        // EGESER - Ilce sayfalari ust sehir sayfasinin altinda konumlanir.
        $parent = (!empty($city['parent']) && isset($cities[$city['parent']])) ? $cities[$city['parent']] : null;
        if ($parent) {
            $data['breadcrumbs'] = array(
                array('text' => 'Ana Sayfa', 'href' => $base . '/'),
                array('text' => $parent['name'] . ' Prefabrik Ev', 'href' => $base . '/' . $parent['slug']),
                array('text' => $city['name'] . ' Prefabrik Ev', 'href' => $canonical)
            );
        } else {
            $data['breadcrumbs'] = array(
                array('text' => 'Ana Sayfa', 'href' => $base . '/'),
                array('text' => 'Hizmet Bölgeleri', 'href' => $base . '/#hizmet-bolgeleri'),
                array('text' => $city['name'] . ' Prefabrik Ev', 'href' => $canonical)
            );
        }

        $data['city'] = $city;
        $data['canonical'] = $canonical;
        $data['base'] = $base;
        $data['contact_url'] = $base . '/iletisim';
        $data['models_url'] = $base . '/prefabrik-yapilar';
        $data['telephone'] = trim((string)$this->config->get('config_telephone'));
        if ($data['telephone'] === '') {
            $data['telephone'] = '0531 886 60 90';
        }
        $phone_digits = preg_replace('/\D+/', '', (string)$data['telephone']);
        $data['phone_href'] = 'tel:+' . (substr($phone_digits, 0, 2) === '90' ? $phone_digits : '90' . ltrim($phone_digits, '0'));
        $data['whatsapp_url'] = 'https://wa.me/905318866090?text=' . rawurlencode('Merhaba, ' . $city['name'] . ' bölgesindeki prefabrik yapı projem için bilgi ve teklif almak istiyorum.');

        $data['other_cities'] = array();
        foreach ($cities as $other_key => $other) {
            if ($other_key !== $key) {
                $data['other_cities'][] = array(
                    'name' => $other['name'],
                    'href' => $base . '/' . $other['slug']
                );
            }
        }

        // Sehir sayfasindaki ilce adlari, o ilcenin sayfasi varsa linke donusur.
        $data['district_links'] = array();
        foreach ($cities as $other) {
            if (!empty($other['parent'])) {
                $data['district_links'][$other['name']] = $base . '/' . $other['slug'];
            }
        }

        $data['schema'] = $this->schema($city, $canonical, $base, $parent);
        $data['breadcrumb_schema'] = $this->breadcrumbSchema($data['breadcrumbs']);

        $data['city_references_html'] = $this->cityReferencesHtml($city);

        $this->common($data);
        $this->response->setOutput($this->load->view('information/egeser_city', $data));
    }

    private function cityReferencesHtml($city) {
        $query = $this->db->query("SELECT `setting` FROM `" . DB_PREFIX . "module` WHERE `code` = 'egeser_references' ORDER BY `module_id` ASC LIMIT 1");

        if (!$query->num_rows) {
            return '';
        }

        $setting = json_decode($query->row['setting'], true);

        if (!is_array($setting) || empty($setting['projects']) || !is_array($setting['projects'])) {
            return '';
        }

        $needles = array($city['name']);
        if (!empty($city['districts']) && is_array($city['districts'])) {
            $needles = array_merge($needles, $city['districts']);
        }
        $needles = array_map(function ($n) { return mb_strtolower($n, 'UTF-8'); }, $needles);

        $matched = array();
        foreach ($setting['projects'] as $project) {
            if (empty($project['enabled']) || empty($project['location'])) {
                continue;
            }

            $location = mb_strtolower($project['location'], 'UTF-8');

            foreach ($needles as $needle) {
                if ($needle !== '' && mb_strpos($location, $needle) !== false) {
                    $matched[] = $project;
                    break;
                }
            }
        }

        if (!$matched) {
            return '';
        }

        $filtered_setting = $setting;
        $filtered_setting['projects'] = $matched;
        $filtered_setting['partners'] = array();
        // EGESER - Bulunma eki ile adin uyumu (Manisa'da, Usak'ta, Izmir'de).
        $locative = array(
            'İzmir' => 'İzmir’de', 'Manisa' => 'Manisa’da', 'Aydın' => 'Aydın’da',
            'Uşak' => 'Uşak’ta', 'Balıkesir' => 'Balıkesir’de', 'Muğla' => 'Muğla’da',
            'Kemalpaşa' => 'Kemalpaşa’da', 'Salihli' => 'Salihli’de', 'Saruhanlı' => 'Saruhanlı’da',
            'Menderes' => 'Menderes’te', 'Çiğli' => 'Çiğli’de'
        );
        $city_loc = isset($locative[$city['name']]) ? $locative[$city['name']] : $city['name'] . ' bölgesinde';
        $filtered_setting['title'] = $city_loc . ' tamamladığımız projeler.';
        $filtered_setting['subtitle'] = $city['name'] . ' ve çevresinde daha önce uyguladığımız bireysel ve kurumsal prefabrik yapı projelerinden seçmeler.';

        return $this->load->controller('extension/module/egeser_references', $filtered_setting);
    }

    private function getCities() {
        return array_merge($this->getProvinceCities(), $this->getDistrictPages());
    }

    private function getProvinceCities() {
        return array(
            'izmir' => array(
                'name' => 'İzmir',
                'slug' => 'izmir-prefabrik-ev',
                'region' => 'MERKEZ HİZMET BÖLGESİ',
                'meta_title' => 'İzmir\'de Prefabrik Ev Kurulumu ve Projeler | Egeser Prefabrik',
                'h1' => 'İzmir\'de Prefabrik Ev Kurulumu ve Teslim Edilen Projeler',
                'meta_description' => 'İzmir\'in ilçelerinde teslim ettiğimiz prefabrik ev projeleri; Kemalpaşa\'dan sevkiyat, saha erişimi ve montaj. Bornova, Menderes, Urla, Çiğli ve diğerleri.',
                'headline' => 'İzmir prefabrik ev projelerini sahaya göre planlıyoruz.',
                'lead' => 'Kemalpaşa’daki üretim merkezimizden İzmir’in farklı ilçelerine yönelik bireysel ve kurumsal prefabrik yapı ihtiyaçlarını; kullanım amacı, arazi erişimi ve teknik kapsamla birlikte değerlendiriyoruz.',
                'local_text' => 'İzmir’de kıyı ve iç kesimler arasında rüzgâr, nem, yaz sıcaklığı ve saha koşulları değişebilir. Bu nedenle tek bir standart çözüm yerine, projenin bulunduğu parsel ve kullanım biçimi üzerinden teknik kapsam oluşturulur.',
                'districts' => array('Kemalpaşa', 'Bornova', 'Torbalı', 'Menderes', 'Menemen', 'Seferihisar', 'Urla', 'Bergama', 'Çiğli', 'Foça', 'Aliağa', 'Güzelbahçe', 'Tire'),
                'factors' => array(
                    array('title' => 'Yakın üretim merkezi', 'text' => 'Kemalpaşa merkezli planlama; proje görüşmesi, sevkiyat güzergâhı ve saha koordinasyonunun birlikte ele alınmasını sağlar.'),
                    array('title' => 'Kıyı ve iç kesim farkı', 'text' => 'Nem, rüzgâr ve sıcaklık etkileri ilçeye göre değiştiği için yalıtım ve dış kabuk tercihleri proje özelinde değerlendirilir.'),
                    array('title' => 'Saha erişimi', 'text' => 'Dar yol, eğim, vinç yaklaşımı ve montaj alanı gibi uygulama ayrıntıları teklif öncesinde netleştirilir.')
                ),
                'uses' => array('Tek katlı ve çift katlı prefabrik ev', 'Yazlık veya sürekli kullanım yapısı', 'Ofis, yemekhane ve sosyal tesis', 'Şantiye ve geçici kullanım birimleri'),
                'logistics' => 'Üretim merkezi ile proje sahası arasındaki rota, araç yaklaşımı, indirme alanı ve montaj ekibinin çalışma koşulları birlikte planlanır.',
                'faqs' => array(
                    array('q' => 'İzmir’in tüm ilçelerine hizmet veriyor musunuz?', 'a' => 'Projenin konumu, yol ve saha erişimi değerlendirildikten sonra İzmir genelindeki uygun projeler için sevkiyat ve montaj kapsamı oluşturulur.'),
                    array('q' => 'İzmir prefabrik ev fiyatı nasıl belirlenir?', 'a' => 'm², kat ve oda planı, yalıtım sistemi, iç donanım, sevkiyat mesafesi, saha erişimi ve montaj kapsamı toplam teklifi belirler.'),
                    array('q' => 'Arsa için izin ve ruhsat gerekiyor mu?', 'a' => 'İmar, ruhsat ve yerel uygulamalar parsel ile belediyeye göre değişebilir. Projeye başlamadan önce ilgili belediyeden güncel koşulların doğrulanması gerekir.'),
                    array('q' => 'Kemalpaşa’daki tesisi ziyaret edebilir miyim?', 'a' => 'Showroom ve üretim görüşmeleri için iletişim ekibimizden randevu oluşturabilirsiniz.')
                )
            ),
            'manisa' => array(
                'name' => 'Manisa', 'slug' => 'manisa-prefabrik-ev', 'region' => 'EGE BÖLGESİ',
                'meta_title' => 'Manisa Prefabrik Ev ve Yapı Projeleri | Egeser Prefabrik',
                'meta_description' => 'Manisa prefabrik ev, ofis ve kurumsal yapı projelerinde saha, iklim, sevkiyat ve montaj koşullarını proje bazında değerlendirin.',
                'headline' => 'Manisa prefabrik yapı projelerinde erişim ve iklimi birlikte değerlendiriyoruz.',
                'lead' => 'Kemalpaşa üretim merkezine yakınlığıyla Manisa projelerinde saha keşfi, güzergâh ve montaj organizasyonu verimli biçimde planlanabilir. Yapı çözümü yine kullanım amacı ve proje kapsamına göre belirlenir.',
                'local_text' => 'Manisa merkez ile ilçeler arasında mesafe, yaz sıcaklığı, kış koşulları ve arazi yapısı farklılaşır. Özellikle kırsal sahalarda yol genişliği, eğim ve çalışma alanı teklif öncesi kontrol edilmelidir.',
                'districts' => array('Yunusemre', 'Şehzadeler', 'Turgutlu', 'Salihli', 'Akhisar', 'Saruhanlı', 'Gördes', 'Demirci'),
                'factors' => array(
                    array('title' => 'Güzergâh planı', 'text' => 'İlçe ve saha konumuna göre sevkiyat rotası, araç yaklaşımı ve indirme noktası değerlendirilir.'),
                    array('title' => 'Karasal iklim etkisi', 'text' => 'Sıcak yazlar ve ilçeye göre değişen kış koşulları yalıtım ve kullanım senaryosuyla birlikte ele alınır.'),
                    array('title' => 'Kırsal saha koşulları', 'text' => 'Eğim, zemin hazırlığı, enerji-su bağlantıları ve montaj alanı proje başlangıcında netleştirilir.')
                ),
                'uses' => array('Aile yaşamına uygun prefabrik ev', 'Bağ evi ve dönemsel kullanım yapısı', 'Tarımsal işletme ofisi ve sosyal alan', 'Şantiye, yatakhane ve yemekhane'),
                'logistics' => 'Kemalpaşa’dan Manisa’ya sevkiyat; yapının ölçüsü, saha konumu ve uygun araç güzergâhına göre ayrı olarak fiyatlandırılır ve programlanır.',
                'faqs' => array(
                    array('q' => 'Manisa’ya prefabrik ev sevkiyatı yapıyor musunuz?', 'a' => 'Evet. İlçe, yol ve saha erişimi uygunluğu incelenerek sevkiyat ve montaj kapsamı proje bazında planlanır.'),
                    array('q' => 'Manisa için hangi yalıtım tercih edilmeli?', 'a' => 'Kullanım süresi, ilçe, rakım ve saha koşulları bilinmeden tek bir sistem önermek doğru olmaz. Teknik kapsam bu verilerle belirlenir.'),
                    array('q' => 'Fiyat almak için hangi bilgiler gerekli?', 'a' => 'Yaklaşık m², oda ihtiyacı, kullanım amacı, ilçe ve mümkünse arsa fotoğrafları ilk değerlendirme için yeterlidir.'),
                    array('q' => 'Ruhsat işlemlerini kim doğrulamalı?', 'a' => 'Parselin bağlı olduğu belediyeden imar ve ruhsat koşulları güncel olarak doğrulanmalıdır.')
                )
            ),
            'aydin' => array(
                'name' => 'Aydın', 'slug' => 'aydin-prefabrik-ev', 'region' => 'EGE BÖLGESİ',
                'meta_title' => 'Aydın Prefabrik Ev ve Yapı Çözümleri | Egeser Prefabrik',
                'meta_description' => 'Aydın prefabrik ev ve kurumsal yapı projelerinde sıcak iklim, kıyı nemi, saha erişimi, sevkiyat ve montaj koşullarını birlikte değerlendirin.',
                'headline' => 'Aydın prefabrik ev projelerini sıcak iklim ve kullanım biçimine göre ele alıyoruz.',
                'lead' => 'Aydın’ın kıyı ilçeleri ile iç kesimleri farklı saha ve iklim koşulları sunar. Prefabrik yapı kapsamı; sürekli veya dönemsel kullanım, ilçe konumu ve uygulama alanına göre planlanır.',
                'local_text' => 'Yüksek yaz sıcaklığı, kıyı kesimlerde nem ve yoğun sezon trafiği; malzeme seçimi kadar sevkiyat zamanlamasını da etkileyebilir. Montaj alanına araç ve ekip erişimi önceden değerlendirilir.',
                'districts' => array('Efeler', 'Nazilli', 'Söke', 'Kuşadası', 'Didim', 'İncirliova', 'Germencik', 'Çine'),
                'factors' => array(
                    array('title' => 'Yaz konforu', 'text' => 'Sıcak dönemde kullanım yoğunluğu dikkate alınarak yalıtım, doğrama ve havalandırma ihtiyaçları değerlendirilir.'),
                    array('title' => 'Kıyı nemi', 'text' => 'Kuşadası ve Didim gibi kıyı bölgelerinde dış kabuk ve bakım koşulları yerel çevre etkileriyle birlikte ele alınır.'),
                    array('title' => 'Sezon ve erişim', 'text' => 'Yoğun sezon, dar site yolları ve saha çalışma alanı sevkiyat-montaj programına dahil edilir.')
                ),
                'uses' => array('Yazlık prefabrik ev', 'Sürekli yaşam için tek katlı ev', 'Turizm ve işletme destek birimi', 'Ofis, güvenlik ve personel yapıları'),
                'logistics' => 'Aydın ve ilçeleri için mesafe, araç güzergâhı, sezon yoğunluğu ve saha erişimi incelenerek sevkiyat takvimi oluşturulur.',
                'faqs' => array(
                    array('q' => 'Aydın’da yazlık prefabrik ev yapılabilir mi?', 'a' => 'Uygun parsel ve yasal koşullar sağlandığında, dönemsel kullanım ihtiyacına göre model ve teknik kapsam değerlendirilebilir.'),
                    array('q' => 'Kıyı bölgelerinde farklı malzeme gerekir mi?', 'a' => 'Nem, rüzgâr ve kullanım yoğunluğu malzeme ve bakım tercihlerini etkileyebilir; kesin sistem saha ve proje bilgisiyle belirlenir.'),
                    array('q' => 'Aydın sevkiyat ücreti sabit mi?', 'a' => 'Hayır. İlçe, rota, yapı ölçüsü, araç erişimi ve montaj kapsamına göre hesaplanır.'),
                    array('q' => 'Teklif için arsa keşfi zorunlu mu?', 'a' => 'İlk teklif için temel bilgiler ve görseller yeterli olabilir; kesin uygulama planında saha doğrulaması gerekebilir.')
                )
            ),
            'usak' => array(
                'name' => 'Uşak', 'slug' => 'usak-prefabrik-ev', 'region' => 'İÇ EGE',
                'meta_title' => 'Uşak Prefabrik Ev ve Proje Çözümleri | Egeser Prefabrik',
                'meta_description' => 'Uşak prefabrik ev ve kurumsal yapı projelerinde karasal iklim, yalıtım, saha erişimi, sevkiyat ve montaj kapsamını değerlendirin.',
                'headline' => 'Uşak prefabrik yapı projelerinde yalıtım ve lojistiği baştan planlıyoruz.',
                'lead' => 'Uşak’ın iç Ege koşullarında kış sıcaklıkları, rüzgâr, rakım ve ilçe mesafeleri proje kararlarını etkiler. Yapı sistemi, kullanım süresi ve saha bilgileri üzerinden değerlendirilir.',
                'local_text' => 'Sürekli yaşam hedeflenen projelerde ısı konforu ve enerji kullanımı; dönemsel yapılarda ise kullanım takvimi öne çıkar. Yol ve montaj erişimi kırsal bölgelerde ayrıca incelenir.',
                'districts' => array('Merkez', 'Banaz', 'Eşme', 'Sivaslı', 'Ulubey', 'Karahallı'),
                'factors' => array(
                    array('title' => 'Isı yalıtımı', 'text' => 'Kış koşulları ve kullanım süresi, duvar-çatı sistemi ile doğrama tercihleri değerlendirilirken dikkate alınır.'),
                    array('title' => 'Rüzgâr ve rakım', 'text' => 'Saha konumu, açık arazi etkisi ve yerel koşullar teknik proje öncesinde paylaşılmalıdır.'),
                    array('title' => 'Uzun mesafe lojistiği', 'text' => 'Sevkiyat güzergâhı, araç yaklaşımı ve montaj programı üretim planıyla birlikte oluşturulur.')
                ),
                'uses' => array('Sürekli yaşam için prefabrik ev', 'Kırsal yaşam ve bağ evi', 'Üretim tesisi destek yapısı', 'Şantiye ofisi, yatakhane ve yemekhane'),
                'logistics' => 'Uşak sevkiyatlarında rota, yapı ölçüsü, saha yaklaşımı ve montaj ekibinin çalışma programı teklif kapsamına açıkça dahil edilir.',
                'faqs' => array(
                    array('q' => 'Uşak ikliminde prefabrik ev kullanılabilir mi?', 'a' => 'Uygun teknik kapsam ve doğru kullanım planıyla değerlendirilebilir. Yalıtım seçimi ilçe, rakım ve kullanım süresine göre yapılmalıdır.'),
                    array('q' => 'Kış şartları fiyatı etkiler mi?', 'a' => 'Yalıtım, doğrama ve çatı kapsamındaki tercihler toplam maliyeti etkileyebilir.'),
                    array('q' => 'Uşak’a montaj ekibi geliyor mu?', 'a' => 'Saha ve proje uygunluğu onaylandığında sevkiyat ve montaj organizasyonu teklif kapsamında planlanır.'),
                    array('q' => 'Arsa hazırlığını kim yapar?', 'a' => 'Zemin ve altyapı sorumlulukları proje sözleşmesinde netleştirilir; saha koşulları teklif öncesinde paylaşılmalıdır.')
                )
            ),
            'balikesir' => array(
                'name' => 'Balıkesir', 'slug' => 'balikesir-prefabrik-ev', 'region' => 'EGE / MARMARA GEÇİŞİ',
                'meta_title' => 'Balıkesir Prefabrik Ev ve Yapı Projeleri | Egeser Prefabrik',
                'meta_description' => 'Balıkesir prefabrik ev projelerinde kıyı ve iç kesim farklarını, uzun mesafe lojistiğini, saha erişimini ve montaj kapsamını değerlendirin.',
                'headline' => 'Balıkesir prefabrik ev projelerini bölgenin değişken koşullarına göre planlıyoruz.',
                'lead' => 'Geniş yüzölçümü ve kıyıdan iç kesimlere değişen iklimi nedeniyle Balıkesir projelerinde konum bilgisi kritik önemdedir. Model ve teknik kapsam, ilçe ile kullanım senaryosuna göre ele alınır.',
                'local_text' => 'Edremit Körfezi ve Ayvalık çevresindeki nem-rüzgâr etkileri ile iç ilçelerin karasal koşulları aynı değildir. Uzun mesafe, rota ve çalışma alanı da teslim kapsamını doğrudan etkiler.',
                'districts' => array('Karesi', 'Altıeylül', 'Edremit', 'Ayvalık', 'Burhaniye', 'Bandırma', 'Gönen', 'Susurluk'),
                'factors' => array(
                    array('title' => 'Kıyı–iç kesim farkı', 'text' => 'Nem, rüzgâr, sıcaklık ve kullanım yoğunluğu ilçe bazında değerlendirilir.'),
                    array('title' => 'Mesafe ve rota', 'text' => 'Balıkesir’in geniş coğrafyasında ilçe mesafesi, ana yol bağlantısı ve saha yaklaşımı lojistik planını belirler.'),
                    array('title' => 'Dönemsel kullanım', 'text' => 'Yazlık veya sürekli yaşam seçimi, yalıtım ve iç donanım kararlarının temel girdilerinden biridir.')
                ),
                'uses' => array('Kıyı bölgesinde yazlık prefabrik ev', 'İç kesimde sürekli yaşam evi', 'Tarım ve sanayi işletme yapıları', 'Ofis, yatakhane ve sosyal tesis'),
                'logistics' => 'Balıkesir projelerinde yalnız il adı değil, kesin ilçe ve saha konumu üzerinden mesafe, güzergâh, araç erişimi ve montaj süresi hesaplanır.',
                'faqs' => array(
                    array('q' => 'Balıkesir’in hangi ilçelerine hizmet veriyorsunuz?', 'a' => 'İlçe ve saha erişimi uygunluğuna göre Balıkesir genelindeki bireysel ve kurumsal projeler değerlendirilir.'),
                    array('q' => 'Ayvalık ve Edremit için özel değerlendirme gerekir mi?', 'a' => 'Kıyı nemi, rüzgâr, sezon yoğunluğu ve saha erişimi proje planında ayrıca dikkate alınır.'),
                    array('q' => 'Balıkesir sevkiyatı neye göre fiyatlanır?', 'a' => 'İlçe mesafesi, yapı ölçüsü, araç ve vinç erişimi ile montaj kapsamına göre fiyatlanır.'),
                    array('q' => 'Modeli görmeden teklif alabilir miyim?', 'a' => 'Yaklaşık m², oda planı ve saha bilgileriyle ön değerlendirme yapılabilir; model sayfaları seçim için yol gösterir.')
                )
            ),
            'mugla' => array(
                'name' => 'Muğla', 'slug' => 'mugla-prefabrik-ev', 'region' => 'GÜNEY EGE',
                'meta_title' => 'Muğla Prefabrik Ev ve Yapı Çözümleri | Egeser Prefabrik',
                'meta_description' => 'Muğla prefabrik ev projelerinde kıyı iklimi, eğimli ve dar saha erişimi, sevkiyat rotası ve montaj koşullarını birlikte değerlendirin.',
                'headline' => 'Muğla prefabrik ev projelerinde saha erişimini projenin merkezine alıyoruz.',
                'lead' => 'Muğla’da kıyı iklimi, eğimli araziler, dar yollar ve sezon yoğunluğu proje organizasyonunu etkileyebilir. Yapı kapsamı; kullanım amacı, ilçe ve gerçek saha koşullarına göre belirlenir.',
                'local_text' => 'Bodrum, Fethiye ve Marmaris gibi ilçelerde parsel erişimi ile araç çalışma alanı özellikle önemlidir. Menteşe ve iç kesimlerde ise rakım ve kış koşulları ayrıca değerlendirilmelidir.',
                'districts' => array('Menteşe', 'Bodrum', 'Milas', 'Fethiye', 'Marmaris', 'Dalaman', 'Ortaca', 'Ula'),
                'factors' => array(
                    array('title' => 'Dar ve eğimli erişim', 'text' => 'Yol genişliği, dönüş noktaları, eğim, vinç konumu ve indirme alanı saha görselleriyle önceden kontrol edilir.'),
                    array('title' => 'Kıyı koşulları', 'text' => 'Nem, rüzgâr ve yoğun güneş etkisi dış kabuk, doğrama ve bakım beklentileriyle birlikte değerlendirilir.'),
                    array('title' => 'Sezon planlaması', 'text' => 'Trafik ve çalışma kısıtları sevkiyat-montaj takvimini etkileyebileceği için proje programı erken netleştirilir.')
                ),
                'uses' => array('Yazlık veya sürekli yaşam evi', 'Turizm işletmesi destek yapısı', 'Bahçe, çiftlik ve kırsal yaşam yapısı', 'Ofis, personel ve sosyal alan'),
                'logistics' => 'Muğla projelerinde mesafeye ek olarak yol geometrisi, site veya parsel girişi, indirme alanı ve sezon takvimi teklif öncesinde değerlendirilir.',
                'faqs' => array(
                    array('q' => 'Muğla’nın kıyı ilçelerine sevkiyat yapıyor musunuz?', 'a' => 'Saha ve yol erişimi uygun olduğunda kıyı ilçelerindeki projeler için sevkiyat ve montaj planı hazırlanabilir.'),
                    array('q' => 'Dar yol varsa proje yapılamaz mı?', 'a' => 'Kesin karar ölçü ve saha incelemesiyle verilir. Yol genişliği, dönüşler, araç ve ekipman yaklaşımı önceden kontrol edilmelidir.'),
                    array('q' => 'Muğla’da nem için ne yapılır?', 'a' => 'Kıyı koşulları; dış kaplama, doğrama, havalandırma ve bakım beklentileriyle birlikte teknik kapsamda ele alınır.'),
                    array('q' => 'Yazlık kullanım ile sürekli kullanım arasında fark var mı?', 'a' => 'Kullanım süresi; yalıtım, iç donanım, iklimlendirme ve bütçe önceliklerini değiştirir.')
                )
            )
        );
    }

    // EGESER - Ilce sayfalari: yalnizca gercek proje teslim ettigimiz ilceler.
    // Metinlerdeki proje sayilari ve olculer Projelerimiz kartlarindan alinmistir;
    // yeni proje eklendikce metinler de guncellenmelidir.
    private function getDistrictPages() {
        return array(
            'kemalpasa' => array(
                'name' => 'Kemalpaşa', 'slug' => 'kemalpasa-prefabrik-ev', 'parent' => 'izmir', 'region' => 'İZMİR / KEMALPAŞA',
                'meta_title' => 'Kemalpaşa Prefabrik Ev – Üretim ve Showroom | Egeser Prefabrik',
                'h1' => 'Kemalpaşa Prefabrik Ev ve Tamamlanan Projeler',
                'meta_description' => 'Üretim tesisimiz ve showroom’umuz Kemalpaşa Çambel’de. Armutlu, Çambel, Damlacık, Kuyucak ve Ulucak’ta teslim ettiğimiz 40–74 m² prefabrik evleri inceleyin.',
                'headline' => 'Üretim tesisimiz Kemalpaşa’da; projenizi yerinde konuşuyoruz.',
                'lead' => 'Egeser Prefabrik’in üretim tesisi ve showroom’u Kemalpaşa Çambel’de. İlçedeki projelerde modelleri ve malzemeleri tesiste görüp ölçüleri yüz yüze konuşabilir, arsanızı birlikte değerlendirebiliriz.',
                'local_text' => 'Kemalpaşa’da şimdiye kadar Armutlu, Çambel, Damlacık, Kuyucak ve Ulucak’ta on prefabrik ev teslim ettik. Bu evlerin yedisi 50–64 m² aralığında. İlçede ovaya yakın düz parseller ile Nif Dağı eteklerindeki eğimli araziler bir arada olduğu için kaide ve zemin kararını her parselde ayrı veriyoruz.',
                'factors' => array(
                    array('title' => 'Showroom ziyareti', 'text' => 'Panel, doğrama ve iç kaplama seçeneklerini tesisimizde yerinde görebilir, kararınızı fotoğrafa bakarak değil malzemeye dokunarak verebilirsiniz.'),
                    array('title' => 'Eğimli parsel', 'text' => 'Kemalpaşa’da 64 m²’lik bir evi platform üzerine kurduk. Eğimli ya da engebeli arsalarda platform ve kaide ihtiyacı keşifte belirlenir.'),
                    array('title' => 'Aynı ilçede üretim', 'text' => 'Üretim ve kurulum aynı ilçede olduğu için keşif, sevkiyat günü ve montaj programı daha esnek planlanabilir.')
                ),
                'uses' => array('Bağ ve bahçe evi', 'Köy yerleşiminde sürekli yaşam evi', 'Platform üzerinde eğimli arazi evi', 'İşletme ofisi ve personel yapısı'),
                'districts_title' => 'Kemalpaşa’da proje teslim ettiğimiz mahalleler',
                'districts_text' => 'Aşağıdaki mahallelerde tamamladığımız evlerin fotoğraflarını ve ölçülerini sayfanın altındaki proje listesinde bulabilirsiniz.',
                'districts' => array('Armutlu', 'Çambel', 'Damlacık', 'Kuyucak', 'Ulucak'),
                'logistics' => 'Kemalpaşa içindeki projelerde yapı tesisimizden doğrudan sahaya çıkar. Yol genişliği, vinç konumu ve indirme alanı keşifte birlikte kontrol edilir.',
                'faqs' => array(
                    array('q' => 'Showroom’u nasıl ziyaret edebilirim?', 'a' => 'Çambel’deki tesisimize gelmeden önce telefon ya da WhatsApp üzerinden randevu almanızı öneririz; böylece sizi projenizle ilgilenecek ekip arkadaşımız karşılar.'),
                    array('q' => 'Kemalpaşa’da en çok hangi ölçüler tercih ediliyor?', 'a' => 'İlçede teslim ettiğimiz on evin yedisi 50–64 m² aralığında. 40 m²’den 74 m²’ye kadar tüm projeleri aşağıdaki listede fotoğraflarıyla görebilirsiniz.'),
                    array('q' => 'Eğimli bahçeye prefabrik ev kurulur mu?', 'a' => 'Kurulabilir. Eğimli arsalarda ev platform ya da yükseltilmiş kaide üzerine oturtulur; Kemalpaşa’da platformlu bir projemiz de var. Karar, zemin ve eğime bakılarak keşifte verilir.'),
                    array('q' => 'Ruhsat ve imar durumunu kim kontrol eder?', 'a' => 'Parselinizin imar durumu ve ruhsat koşulları için Kemalpaşa Belediyesi’nden güncel bilgi alınmalı. Proje çizimine bu bilgiye göre başlarız.')
                )
            ),
            'salihli' => array(
                'name' => 'Salihli', 'slug' => 'salihli-prefabrik-ev', 'parent' => 'manisa', 'region' => 'MANİSA / SALİHLİ',
                'meta_title' => 'Salihli Prefabrik Ev ve Ofis Projeleri | Egeser Prefabrik',
                'h1' => 'Salihli Prefabrik Ev ve Ofis Projeleri',
                'meta_description' => 'Salihli’de teslim ettiğimiz 64–74 m² prefabrik evler ve 52 m² prefabrik ofis. Veranda, kaide ve plan seçeneklerini gerçek projeler üzerinden inceleyin.',
                'headline' => 'Salihli’de veranda ve kaide detayını projeye göre çözüyoruz.',
                'lead' => 'Salihli’de dört prefabrik ev ve bir prefabrik ofis teslim ettik. Evlerin hepsi 64–74 m² aralığında; aralarındaki farkı veranda biçimi, kaide yüksekliği ve oda planı yaratıyor.',
                'local_text' => 'Gediz Ovası’ndaki düz parsellerde evin zeminden ne kadar yükseltileceği önemli bir karar. Salihli projelerimizin birinde yüksek kaide, bir diğerinde girintili veranda uyguladık. Yazın uzun süren sıcakta veranda gölgesi ve pencerelerin yönü de plan aşamasında konuşulur.',
                'factors' => array(
                    array('title' => 'Kaide yüksekliği', 'text' => 'Parsel çevresinden alçaksa ya da yağmur suyu toplanıyorsa evi yükseltmek gerekir. Kaide yüksekliğini keşifte zemine bakarak belirleriz.'),
                    array('title' => 'Veranda planı', 'text' => 'Girintili veranda evin içine doğru gölge alanı açar; önde açık veranda ise bahçeyle bağlantıyı güçlendirir. Seçim kullanım alışkanlığınıza göre yapılır.'),
                    array('title' => 'Ev ve işyeri', 'text' => 'Salihli’de konutların yanında 52 m² bir prefabrik ofis de kurduk. İşletme yapılarında bölmeler ve ıslak hacimler kullanıcı sayısına göre planlanır.')
                ),
                'uses' => array('Tek katlı aile evi', 'Verandalı bağ evi', 'İşletme ve tarım ofisi', 'Personel ve sosyal alan yapısı'),
                'districts_title' => 'Salihli projelerinde neler öne çıktı?',
                'districts_text' => 'İlçede teslim ettiğimiz evler benzer ölçülerde olsa da her birinde parselin konumuna göre farklı bir kaide ve veranda çözümü kullandık.',
                'districts' => array(),
                'logistics' => 'Salihli projeleri Kemalpaşa’daki tesisimizden karayoluyla sevk edilir. Sevkiyat günü, araç girişi ve montaj alanı keşifte birlikte planlanır.',
                'faqs' => array(
                    array('q' => 'Salihli’de hangi ölçülerde ev yaptınız?', 'a' => '64 m², 65 m² ve iki farklı planda 74 m² olmak üzere dört ev teslim ettik. Hepsini sayfanın altındaki proje listesinde fotoğraflarıyla görebilirsiniz.'),
                    array('q' => 'Yüksek kaide ne zaman gerekir?', 'a' => 'Parsel yoldan veya çevresinden alçaksa, yağmur suyunun eve yaklaşmaması için kaide yükseltilir. Kararı keşifte zemine bakarak veririz.'),
                    array('q' => 'Salihli’de prefabrik ofis de yapıyor musunuz?', 'a' => 'Evet. Salihli’de 52 m² bir prefabrik ofis teslim ettik. Ofis yapılarında bölme ve ıslak hacim planı işletmenin ihtiyacına göre çizilir.'),
                    array('q' => 'Teklif için hangi bilgiler gerekli?', 'a' => 'Yaklaşık m², oda sayısı, parselin konumu ve birkaç arsa fotoğrafı ilk teklif için yeterli olur.')
                )
            ),
            'saruhanli' => array(
                'name' => 'Saruhanlı', 'slug' => 'saruhanli-prefabrik-ev', 'parent' => 'manisa', 'region' => 'MANİSA / SARUHANLI',
                'meta_title' => 'Saruhanlı Prefabrik Ev Projeleri | Egeser Prefabrik',
                'h1' => 'Saruhanlı Prefabrik Ev Projeleri',
                'meta_description' => 'Saruhanlı’da teslim ettiğimiz 40, 50 ve 74 m² prefabrik evler. Küçük bağ evinden taş kaideli aile evine kadar gerçek projeleri inceleyin, teklif alın.',
                'headline' => 'Saruhanlı’da küçük evden aile evine dört farklı proje.',
                'lead' => 'Saruhanlı’da 40 m²’den 74 m²’ye dört prefabrik ev kurduk. Aynı ilçede hem küçük ve pratik bir yapı hem de taş kaideli, korkuluklu verandalı aile evleri teslim ettik.',
                'local_text' => 'Saruhanlı’nın tarım arazileri arasındaki parsellerde yol, elektrik ve su bağlantısının eve kadar nasıl ulaşacağı baştan planlanmalı. Projelerimizden birinde kaideyi taş kaplamayla bitirdik; bu küçük detay evin zemine oturuşunu ve dışarıdan görünümünü belirgin biçimde değiştiriyor.',
                'factors' => array(
                    array('title' => 'Doğru ölçü', 'text' => 'Saruhanlı’da 40 m²’lik bir yapı ile 74 m²’lik aile evlerini yan yana teslim ettik. Ölçüyü, evde kaç kişinin ve ne kadar süre yaşayacağına göre birlikte belirliyoruz.'),
                    array('title' => 'Kaide kaplaması', 'text' => 'Taş kaplı kaide ya da sade sıva bitişi, bütçeyi ve görünümü birlikte etkiler. Seçenekleri tamamlanmış projeler üzerinden karşılaştırabilirsiniz.'),
                    array('title' => 'Altyapı bağlantıları', 'text' => 'Tarla ya da bağ içindeki parsellerde enerji ve su hattının eve ulaşması kurulumdan önce netleşmeli; bu, takvimi doğrudan etkiler.')
                ),
                'uses' => array('Küçük bağ evi', 'Tek katlı aile evi', 'Verandalı yazlık kullanım', 'Tarım işletmesi ofisi'),
                'districts_title' => 'Saruhanlı projelerinden notlar',
                'districts_text' => 'Dört projenin ikisi 74 m²; biri korkuluklu verandalı, diğeri taş kaideli. Aynı ölçüde iki ev, detay seçimleriyle bambaşka görünebiliyor.',
                'districts' => array(),
                'logistics' => 'Saruhanlı’ya sevkiyat Kemalpaşa’dan yapılır. Arsaya giden yolun durumu ve aracın yaklaşabileceği nokta keşifte kontrol edilir.',
                'faqs' => array(
                    array('q' => 'Saruhanlı’da hangi ölçülerde ev yaptınız?', 'a' => '40 m², 50 m² ve 74 m² ölçülerinde toplam dört ev teslim ettik. 74 m²’lik iki ev farklı veranda ve kaide detaylarıyla kuruldu.'),
                    array('q' => 'Küçük bir prefabrik ev için de teklif veriyor musunuz?', 'a' => 'Evet. Saruhanlı’da 40 m²’lik bir ev de teslim ettik. Küçük yapılarda da plan, yalıtım ve kurulum kapsamı aynı özenle hazırlanır.'),
                    array('q' => 'Taş kaide fiyatı etkiler mi?', 'a' => 'Kaide kaplaması işçilik ve malzeme kalemi olarak teklife eklenir. Sade bitişle karşılaştırmalı fiyatı teklif aşamasında görebilirsiniz.'),
                    array('q' => 'Ruhsat durumunu nereden öğrenirim?', 'a' => 'Parselinizin imar durumu ve yapı koşulları için Saruhanlı Belediyesi’nden güncel bilgi almanız gerekir.')
                )
            ),
            'menderes' => array(
                'name' => 'Menderes', 'slug' => 'menderes-prefabrik-ev', 'parent' => 'izmir', 'region' => 'İZMİR / MENDERES',
                'meta_title' => 'Menderes Prefabrik Ev ve Dubleks Projeler | Egeser Prefabrik',
                'h1' => 'Menderes Prefabrik Ev Projeleri',
                'meta_description' => 'Menderes ve Gümüldür’de teslim ettiğimiz 64, 74 ve 115 m² prefabrik evler ile 180 m² dubleks proje. Gerçek projeleri inceleyin, teklif alın.',
                'headline' => 'Menderes’te tek katlıdan dubleks eve geniş bir yelpaze.',
                'lead' => 'Menderes’te 64 ve 74 m² tek katlı evler, aynı projede iki adet 115 m² ev ve Gümüldür’de 180 m² dubleks bir prefabrik ev teslim ettik.',
                'local_text' => 'Gümüldür gibi kıyı mahallelerinde nem ve rüzgâr, dış cephe ve doğrama seçiminde dikkate alınır. Aynı parsele birden fazla ev kurulan projelerde ise evlerin yerleşimi, giriş yönleri ve montaj sırası en baştan planlanır.',
                'factors' => array(
                    array('title' => 'Kıyı koşulları', 'text' => 'Denize yakın parsellerde dış kabuk, doğrama ve bakım beklentisi nem ve rüzgâra göre değerlendirilir.'),
                    array('title' => 'Birden fazla ev', 'text' => 'Menderes’te aynı projede iki adet 115 m² ev kurduk. Birden fazla yapının kurulduğu sahalarda vinç konumu ve kurulum sırası en baştan planlanır.'),
                    array('title' => 'Dubleks plan', 'text' => 'Gümüldür’de 180 m² dubleks bir ev teslim ettik. Dubleks projelerde merdiven yeri ve kat planı, yaşam alanını bölmeyecek şekilde birlikte çizilir.')
                ),
                'uses' => array('Yazlık prefabrik ev', 'Dubleks aile evi', 'Aynı parselde birden fazla ev', 'Sürekli yaşam için tek katlı ev'),
                'districts_title' => 'Menderes’te proje teslim ettiğimiz yerler',
                'districts_text' => 'İlçe merkezine yakın parsellerin yanında kıyıdaki Gümüldür’de de dubleks bir proje tamamladık.',
                'districts' => array('Gümüldür'),
                'logistics' => 'Menderes projelerinde kıyı mahallelerine giden yollar, yaz sezonundaki yoğunluk da düşünülerek sevkiyat takvimine alınır.',
                'faqs' => array(
                    array('q' => 'Aynı arsaya iki prefabrik ev kurulabilir mi?', 'a' => 'Menderes’te aynı projede iki adet 115 m² ev teslim ettik. Bir parsele kaç yapı kurulabileceği parselin imar durumuna bağlıdır; bunu belediyeden doğrulamak gerekir.'),
                    array('q' => 'Dubleks prefabrik ev yapıyor musunuz?', 'a' => 'Evet. Gümüldür’de 180 m² dubleks bir prefabrik ev teslim ettik. Dubleks modellerimizi Çift Katlı Prefabrik Evler sayfasında inceleyebilirsiniz.'),
                    array('q' => 'Kıyıya yakın arsada farklı malzeme gerekir mi?', 'a' => 'Nem ve rüzgâr dış cephe ve doğrama tercihlerini etkileyebilir. Kesin seçim parselin konumu ve kullanım süresiyle birlikte yapılır.'),
                    array('q' => 'Yazlık olarak kullanacağım ev için yalıtım şart mı?', 'a' => 'Yazın serin, kışın kapalı kalacak bir ev için de yalıtım konforu ve nem kontrolünü etkiler. Kullanım takviminize göre kapsamı birlikte belirleriz.')
                )
            ),
            'cigli' => array(
                'name' => 'Çiğli', 'slug' => 'cigli-prefabrik-ev', 'parent' => 'izmir', 'region' => 'İZMİR / ÇİĞLİ',
                'meta_title' => 'Çiğli Prefabrik Ev ve Ofis Projeleri | Egeser Prefabrik',
                'h1' => 'Çiğli Prefabrik Ev ve Ofis Projeleri',
                'meta_description' => 'Çiğli’de teslim ettiğimiz 125 m² prefabrik ofis, 74 m² prefabrik ev ve Kaklıç’taki 35 m² küçük ev. Kurumsal ve bireysel projeleri inceleyin.',
                'headline' => 'Çiğli’de kurumsal ve bireysel projeleri birlikte yürütüyoruz.',
                'lead' => 'Çiğli’de 125 m² bir prefabrik ofis, 74 m² bir prefabrik ev ve Kaklıç’ta 35 m² küçük bir ev teslim ettik.',
                'local_text' => 'Çiğli’de sanayi bölgesi ile kırsal mahalleler bir arada. İşletmeler için kurulan ofislerde oda bölmeleri, ıslak hacimler ve kullanıcı sayısı belirleyici olurken; Kaklıç gibi mahallelerde küçük ve pratik yaşam alanları öne çıkıyor.',
                'factors' => array(
                    array('title' => 'Ofis planı', 'text' => 'Çiğli’de 125 m² bir prefabrik ofis teslim ettik. Ofis projelerinde çalışma odaları ve ıslak hacimler kullanıcı sayısına göre planlanır.'),
                    array('title' => 'Küçük yaşam alanı', 'text' => 'Kaklıç’ta 35 m² küçük bir ev kurduk. Küçük evlerde mutfak, banyo ve yatak alanının yerleşimi her metrekareyi kullanacak şekilde planlanır.'),
                    array('title' => 'Saha erişimi', 'text' => 'Sanayi ve yerleşim alanlarında araç girişi, çalışma saatleri ve indirme alanı kurulum gününden önce netleştirilir.')
                ),
                'uses' => array('Prefabrik ofis ve yönetim binası', 'Küçük prefabrik ev', 'Tek katlı aile evi', 'Yemekhane ve personel alanı'),
                'districts_title' => 'Çiğli’de proje teslim ettiğimiz yerler',
                'districts_text' => 'İlçe genelindeki ofis ve konut projelerimizin yanı sıra Kaklıç’ta da küçük bir ev tamamladık.',
                'districts' => array('Kaklıç'),
                'logistics' => 'Çiğli projeleri Kemalpaşa’dan sevk edilir. İşletme sahalarında kurulum, işin akışını en az etkileyecek saatlere göre planlanır.',
                'faqs' => array(
                    array('q' => 'Çiğli’de prefabrik ofis yaptınız mı?', 'a' => 'Evet, Çiğli’de 125 m² bir prefabrik ofis teslim ettik. Diğer ofis modellerimizi Prefabrik Ofis ve Yönetim Binaları sayfasında inceleyebilirsiniz.'),
                    array('q' => '35 m² prefabrik ev yaşamak için yeterli mi?', 'a' => 'Tek kişi veya çift için iyi planlanmış 35 m² yeterli olabilir. Kaklıç’ta bu ölçüde bir ev teslim ettik; planı kullanım alışkanlığınıza göre birlikte çizeriz.'),
                    array('q' => 'İşletmemizin çalışmasını durdurmadan kurulum yapılabilir mi?', 'a' => 'Kurulum günü ve saatleri, sahadaki iş akışı dikkate alınarak birlikte belirlenir. Erişim ve indirme alanı önceden netleştirilir.'),
                    array('q' => 'Ruhsat gerekiyor mu?', 'a' => 'Yapının kullanım amacı ve parselin imar durumuna göre değişir. Çiğli Belediyesi’nden güncel bilgi alınmalıdır.')
                )
            )
        );
    }

    private function schema($city, $canonical, $base, $parent = null) {
        $faq = array();
        foreach ($city['faqs'] as $item) {
            $faq[] = array(
                '@type' => 'Question',
                'name' => $item['q'],
                'acceptedAnswer' => array('@type' => 'Answer', 'text' => $item['a'])
            );
        }

        return array(
            '@context' => 'https://schema.org',
            '@graph' => array(
                array(
                    '@type' => 'Service',
                    '@id' => $canonical . '#service',
                    'name' => $city['name'] . ' Prefabrik Ev ve Yapı Çözümleri',
                    'url' => $canonical,
                    'description' => $city['meta_description'],
                    'serviceType' => 'Prefabrik ev ve prefabrik yapı projelendirme, üretim, sevkiyat ve montaj hizmeti',
                    'provider' => array('@type' => 'Organization', 'name' => 'Egeser Prefabrik', 'url' => $base . '/'),
                    'areaServed' => $parent
                        ? array('@type' => 'City', 'name' => $city['name'], 'containedInPlace' => array('@type' => 'AdministrativeArea', 'name' => $parent['name']))
                        : array('@type' => 'City', 'name' => $city['name'])
                ),
                array('@type' => 'FAQPage', 'mainEntity' => $faq)
            )
        );
    }

    private function breadcrumbSchema($breadcrumbs) {
        $items = array();
        foreach ($breadcrumbs as $position => $item) {
            $items[] = array(
                '@type' => 'ListItem',
                'position' => $position + 1,
                'name' => trim(strip_tags($item['text'])),
                'item' => html_entity_decode($item['href'], ENT_QUOTES, 'UTF-8')
            );
        }
        return array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items);
    }

    private function notFound() {
        $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
        $this->document->setTitle('Sayfa Bulunamadı');
        $data['breadcrumbs'] = array(
            array('text' => 'Ana Sayfa', 'href' => rtrim($this->config->get('config_url'), '/') . '/')
        );
        $data['heading_title'] = 'Sayfa Bulunamadı';
        $data['text_error'] = 'Aradığınız hizmet bölgesi sayfası bulunamadı.';
        $data['button_continue'] = 'Ana Sayfaya Dön';
        $data['continue'] = rtrim($this->config->get('config_url'), '/') . '/';
        $this->common($data);
        $this->response->setOutput($this->load->view('error/not_found', $data));
    }

    private function common(&$data) {
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['column_right'] = $this->load->controller('common/column_right');
        $data['content_top'] = $this->load->controller('common/content_top');
        $data['content_bottom'] = $this->load->controller('common/content_bottom');
        $data['footer'] = $this->load->controller('common/footer');
        $data['header'] = $this->load->controller('common/header');
    }
}
