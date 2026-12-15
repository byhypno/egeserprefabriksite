<?php
/**
 * EGESER - Tamamlanan proje detay sayfasi: /projelerimiz/{adres}
 * Yalnizca admin'de yayina alinmis ve yeterli metni olan projeler acilir; digerleri 404.
 */
class ControllerInformationEgeserProject extends Controller {
    public function index() {
        $this->load->model('extension/module/egeser_project');

        $slug = isset($this->request->get['project_slug']) ? (string)$this->request->get['project_slug'] : '';
        $item = $slug !== '' ? $this->model_extension_module_egeser_project->getBySlug($slug) : null;

        if (!$item) {
            return $this->notFound();
        }

        $this->load->model('tool/image');

        $card = $item['card'];
        $page = $item['page'];
        $base = rtrim($this->config->get('config_url'), '/');
        $canonical = $item['url'];
        $loc = EgeserProject::parseLocation(isset($card['location']) ? $card['location'] : '');
        $cities = EgeserProject::cities();

        $h1 = trim($page['h1']) !== '' ? trim($page['h1']) : EgeserProject::defaultH1($card);
        $meta_title = trim($page['meta_title']) !== '' ? trim($page['meta_title']) : $h1 . ' | Egeser Prefabrik';
        $meta_description = trim($page['meta_description']);

        if ($meta_description === '') {
            $plain = trim(preg_replace('/\s+/u', ' ', strip_tags($page['content'])));
            $meta_description = mb_strlen($plain, 'UTF-8') > 155 ? rtrim(mb_substr($plain, 0, 152, 'UTF-8')) . '…' : $plain;
        }

        $this->document->setTitle($meta_title);
        $this->document->setDescription($meta_description);
        $this->document->addLink($canonical, 'canonical');

        // Gorseller: kapak + galeri (tekrarsiz, dosyasi olanlar).
        $files = array();
        if (!empty($card['image'])) {
            $files[] = $card['image'];
        }
        $gallery = json_decode($page['gallery'], true);
        if (is_array($gallery)) {
            foreach ($gallery as $file) {
                $file = trim((string)$file);
                if ($file !== '' && !in_array($file, $files, true)) {
                    $files[] = $file;
                }
            }
        }

        $images = array();
        foreach ($files as $i => $file) {
            if (!is_file(DIR_IMAGE . $file)) {
                continue;
            }
            $images[] = array(
                'main' => $this->model_tool_image->resize($file, 1200, 900, true),
                'main_720' => $this->model_tool_image->resize($file, 720, 540, true),
                'thumb' => $this->model_tool_image->resize($file, 240, 180, true),
                'large' => $this->model_tool_image->resize($file, 1600, 1600),
                'alt' => $h1 . ' – fotoğraf ' . (count($images) + 1)
            );
        }

        if (!$images) {
            return $this->notFound();
        }

        // Paylasim onizlemesi (og:image / twitter:image) proje kapak fotografi olsun.
        $this->document->setImage($images[0]['main']);

        // Bilgi seridi: yalnizca dolu olanlar.
        $facts = array();
        $location_label = EgeserProject::locationLabel($loc);
        if ($location_label !== '') {
            $facts[] = array('label' => 'Konum', 'value' => $location_label);
        }
        if (!empty($card['size'])) {
            $facts[] = array('label' => 'Alan', 'value' => $card['size']);
        }
        if (trim($page['rooms']) !== '') {
            $facts[] = array('label' => 'Oda planı', 'value' => $page['rooms']);
        }
        if (!empty($card['type'])) {
            $facts[] = array('label' => 'Yapı tipi', 'value' => $this->titleCase($card['type']));
        }
        if (trim($page['usage_type']) !== '') {
            $facts[] = array('label' => 'Kullanım', 'value' => $page['usage_type']);
        }
        if (trim($page['build_system']) !== '') {
            $facts[] = array('label' => 'Yapı sistemi', 'value' => $page['build_system']);
        }
        if (trim($page['duration']) !== '') {
            $facts[] = array('label' => 'Montaj süresi', 'value' => $page['duration']);
        }
        if (trim($page['year']) !== '') {
            $facts[] = array('label' => 'Teslim yılı', 'value' => $page['year']);
        }

        // Konum tam satir; geri kalanlar ikili, tek kalan son kutu tam satir.
        $paired = 0;
        foreach ($facts as $k => $fact) {
            if ($fact['label'] === 'Konum') {
                $facts[$k]['wide'] = true;
            } else {
                $paired++;
                $facts[$k]['wide'] = false;
            }
        }
        if ($paired % 2 === 1) {
            $facts[count($facts) - 1]['wide'] = true;
        }

        // Bolge sayfasi baglantisi.
        $city_link = null;
        if ($loc['city_key'] !== '' && isset($cities[$loc['city_key']])) {
            $city_link = array(
                'href' => $base . '/' . $cities[$loc['city_key']]['slug'],
                'text' => $cities[$loc['city_key']]['name'] . ' prefabrik ev projeleri'
            );
        }

        // Model baglantisi (yalnizca site ici).
        $product_link = trim($page['product_link']);
        if ($product_link !== '' && strpos($product_link, '/') !== 0 && stripos($product_link, $base) !== 0) {
            $product_link = '';
        }

        // Benzer projeler: once ayni il, sonra digerleri; en fazla 3.
        $related = array();
        $others = array();
        foreach ($this->model_extension_module_egeser_project->getPublished() as $uid => $other) {
            if ($uid === $item['uid']) {
                continue;
            }
            $other_loc = EgeserProject::parseLocation(isset($other['card']['location']) ? $other['card']['location'] : '');
            $entry = array(
                'href' => $other['url'],
                'title' => trim($other['page']['h1']) !== '' ? trim($other['page']['h1']) : EgeserProject::defaultH1($other['card']),
                'location' => EgeserProject::locationLabel($other_loc),
                'size' => isset($other['card']['size']) ? $other['card']['size'] : '',
                'image' => (!empty($other['card']['image']) && is_file(DIR_IMAGE . $other['card']['image'])) ? $this->model_tool_image->resize($other['card']['image'], 480, 360, true) : ''
            );
            if ($loc['city'] !== '' && $other_loc['city'] === $loc['city']) {
                $related[] = $entry;
            } else {
                $others[] = $entry;
            }
        }
        $related = array_slice(array_merge($related, $others), 0, 3);

        $data['breadcrumbs'] = array(
            array('text' => 'Ana Sayfa', 'href' => $base . '/'),
            array('text' => 'Projelerimiz', 'href' => $base . '/projelerimiz'),
            array('text' => $h1, 'href' => $canonical)
        );

        $data['h1'] = $h1;
        $data['type'] = !empty($card['type']) ? $this->titleCase($card['type']) : '';
        $data['eyebrow'] = $loc['city'] !== '' ? $loc['city'] . ' · Teslim edilen proje' : 'Teslim edilen proje';
        $data['summary'] = isset($card['description']) ? trim($card['description']) : '';
        $data['content'] = $page['content'];
        $data['images'] = $images;
        $data['facts'] = $facts;
        $data['city_link'] = $city_link;
        $data['product_link'] = $product_link;
        $data['related'] = $related;
        $data['projects_url'] = $base . '/projelerimiz';
        $data['contact_url'] = $base . '/iletisim';
        $data['telephone'] = trim((string)$this->config->get('config_telephone'));
        if ($data['telephone'] === '') {
            $data['telephone'] = '0531 886 60 90';
        }
        $phone_digits = preg_replace('/\D+/', '', (string)$data['telephone']);
        $data['phone_href'] = 'tel:+' . (substr($phone_digits, 0, 2) === '90' ? $phone_digits : '90' . ltrim($phone_digits, '0'));
        $data['whatsapp_url'] = 'https://wa.me/905318866090?text=' . rawurlencode('Merhaba, sitenizdeki "' . $h1 . '" projesine benzer bir prefabrik yapı için bilgi almak istiyorum.');

        $image_urls = array();
        foreach ($images as $image) {
            $image_urls[] = $image['large'];
        }

        $data['schema'] = array(
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $canonical . '#webpage',
            'url' => $canonical,
            'name' => $h1,
            'description' => $meta_description,
            'inLanguage' => 'tr-TR',
            'primaryImageOfPage' => array('@type' => 'ImageObject', 'url' => $image_urls[0]),
            'image' => $image_urls,
            'isPartOf' => array('@type' => 'WebSite', 'url' => $base . '/'),
            'publisher' => array('@type' => 'Organization', 'name' => 'Egeser Prefabrik', 'url' => $base . '/')
        );
        $data['breadcrumb_schema'] = $this->breadcrumbSchema($data['breadcrumbs']);

        $this->common($data);
        $this->response->setOutput($this->load->view('information/egeser_project', $data));
    }

    /** "PREFABRİK OFİS" -> "Prefabrik Ofis" (Turkce i/İ dogru). */
    private function titleCase($text) {
        $text = trim((string)$text);

        if ($text === '' || $text !== mb_strtoupper($text, 'UTF-8')) {
            return $text;
        }

        $lower = mb_strtolower(str_replace(array('I', 'İ'), array('ı', 'i'), $text), 'UTF-8');
        $words = explode(' ', $lower);

        foreach ($words as &$word) {
            if ($word === '') {
                continue;
            }
            $first = mb_substr($word, 0, 1, 'UTF-8');
            $first = $first === 'i' ? 'İ' : ($first === 'ı' ? 'I' : mb_strtoupper($first, 'UTF-8'));
            $word = $first . mb_substr($word, 1, null, 'UTF-8');
        }
        unset($word);

        return implode(' ', $words);
    }

    private function breadcrumbSchema($breadcrumbs) {
        $items = array();
        foreach ($breadcrumbs as $position => $crumb) {
            $items[] = array(
                '@type' => 'ListItem',
                'position' => $position + 1,
                'name' => trim(strip_tags($crumb['text'])),
                'item' => html_entity_decode($crumb['href'], ENT_QUOTES, 'UTF-8')
            );
        }
        return array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items);
    }

    private function notFound() {
        $base = rtrim($this->config->get('config_url'), '/');
        $this->response->addHeader($this->request->server['SERVER_PROTOCOL'] . ' 404 Not Found');
        $this->document->setTitle('Sayfa Bulunamadı');
        $data['breadcrumbs'] = array(
            array('text' => 'Ana Sayfa', 'href' => $base . '/'),
            array('text' => 'Projelerimiz', 'href' => $base . '/projelerimiz')
        );
        $data['heading_title'] = 'Proje sayfası bulunamadı';
        $data['text_error'] = 'Bu proje sayfası yayında değil. Tamamladığımız tüm projeleri Projelerimiz sayfasında görebilirsiniz.';
        $data['button_continue'] = 'Projelerimize Git';
        $data['continue'] = $base . '/projelerimiz';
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
