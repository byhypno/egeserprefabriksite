<?php
/**
 * EGESER - Katalog > Proje Detay Sayfalari
 * Referans kartlarinin her biri icin /projelerimiz/{adres} sayfasinin metni, galerisi ve bilgileri.
 */
class ControllerCatalogEgeserProjectPage extends Controller {
    private $error = array();

    public function index() {
        $this->document->setTitle('Proje Detay Sayfaları');

        if (!$this->user->hasPermission('access', 'catalog/product')) {
            $this->response->redirect($this->url->link('error/permission', 'token=' . $this->session->data['token'], true));
            return;
        }

        $this->load->model('catalog/egeser_project_page');
        $this->load->model('tool/image');

        $data['table_missing'] = !$this->model_catalog_egeser_project_page->tableExists();
        $cards = $this->model_catalog_egeser_project_page->getCards();
        $pages = $this->model_catalog_egeser_project_page->getPages();
        $catalog = $this->catalogBase();

        $data['projects'] = array();
        $data['count_live'] = 0;

        foreach ($cards as $uid => $card) {
            if (empty($card['title']) && empty($card['image'])) {
                continue;
            }

            $page = isset($pages[$uid]) ? $pages[$uid] : null;
            $problems = EgeserProject::problems($card, $page);
            $live = !$problems && $page && $page['slug'] !== '';

            if ($live) {
                $data['count_live']++;
            }

            $gallery = $page ? json_decode($page['gallery'], true) : array();

            $data['projects'][] = array(
                'uid' => $uid,
                'position' => $card['position'],
                'thumb' => (!empty($card['image']) && is_file(DIR_IMAGE . $card['image'])) ? $this->model_tool_image->resize($card['image'], 90, 70) : $this->model_tool_image->resize('no_image.png', 90, 70),
                'title' => isset($card['title']) ? $card['title'] : '',
                'location' => isset($card['location']) ? $card['location'] : '',
                'size' => isset($card['size']) ? $card['size'] : '',
                'has_page' => (bool)$page,
                'live' => $live,
                'status' => $page ? (int)$page['status'] : 0,
                'problems' => $problems,
                'content_length' => $page ? EgeserProject::contentLength($page['content']) : 0,
                'photo_count' => (!empty($card['image']) ? 1 : 0) + (is_array($gallery) ? count($gallery) : 0),
                'url' => $live ? $catalog . 'projelerimiz/' . $page['slug'] : '',
                'edit' => $this->url->link('catalog/egeser_project_page/edit', 'token=' . $this->session->data['token'] . '&uid=' . $uid, true)
            );
        }

        $data['min_content'] = EgeserProject::MIN_CONTENT;
        $data['references_url'] = $this->referencesUrl();
        $data['success'] = '';
        if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];
            unset($this->session->data['success']);
        }

        $data['breadcrumbs'] = array(
            array('text' => 'Ana Sayfa', 'href' => $this->url->link('common/dashboard', 'token=' . $this->session->data['token'], true)),
            array('text' => 'Proje Detay Sayfaları', 'href' => $this->url->link('catalog/egeser_project_page', 'token=' . $this->session->data['token'], true))
        );

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('catalog/egeser_project_page_list', $data));
    }

    public function edit() {
        $this->document->setTitle('Proje Detay Sayfası');

        if (!$this->user->hasPermission('access', 'catalog/product')) {
            $this->response->redirect($this->url->link('error/permission', 'token=' . $this->session->data['token'], true));
            return;
        }

        $this->load->model('catalog/egeser_project_page');
        $this->load->model('tool/image');

        $uid = isset($this->request->get['uid']) ? preg_replace('/[^a-f0-9]/', '', (string)$this->request->get['uid']) : '';
        $cards = $this->model_catalog_egeser_project_page->getCards();

        if ($uid === '' || !isset($cards[$uid]) || !$this->model_catalog_egeser_project_page->tableExists()) {
            $this->response->redirect($this->url->link('catalog/egeser_project_page', 'token=' . $this->session->data['token'], true));
            return;
        }

        $card = $cards[$uid];
        $page = $this->model_catalog_egeser_project_page->getPage($uid);

        if ($this->request->server['REQUEST_METHOD'] == 'POST') {
            $clean = $this->cleanPost($this->request->post, $card, $uid);

            if ($this->validate($clean, $uid)) {
                $this->model_catalog_egeser_project_page->savePage($uid, $clean);

                $problems = EgeserProject::problems($card, $clean);
                if (!$problems) {
                    $this->session->data['success'] = 'Kaydedildi. Sayfa yayında: /projelerimiz/' . $clean['slug'];
                } elseif ($clean['status']) {
                    $this->session->data['success'] = 'Kaydedildi, ancak sayfa henüz yayında değil: ' . implode(', ', $problems) . '.';
                } else {
                    $this->session->data['success'] = 'Taslak olarak kaydedildi.';
                }

                $this->response->redirect($this->url->link('catalog/egeser_project_page', 'token=' . $this->session->data['token'], true));
                return;
            }

            $values = $clean;
        } elseif ($page) {
            $values = $page;
            $values['gallery'] = json_decode($page['gallery'], true);
        } else {
            $values = array(
                'status' => 0, 'slug' => '', 'h1' => '', 'meta_title' => '', 'meta_description' => '',
                'content' => '', 'gallery' => array(), 'rooms' => '', 'build_system' => '', 'year' => '',
                'duration' => '', 'usage_type' => '', 'product_link' => ''
            );
        }

        if (!is_array($values['gallery'])) {
            $values['gallery'] = array();
        }

        $data = $values;
        $data['uid'] = $uid;
        $data['error_warning'] = isset($this->error['warning']) ? $this->error['warning'] : '';
        $data['error_slug'] = isset($this->error['slug']) ? $this->error['slug'] : '';
        $data['error_product_link'] = isset($this->error['product_link']) ? $this->error['product_link'] : '';

        $data['card'] = array(
            'title' => isset($card['title']) ? $card['title'] : '',
            'type' => isset($card['type']) ? $card['type'] : '',
            'location' => isset($card['location']) ? $card['location'] : '',
            'size' => isset($card['size']) ? $card['size'] : '',
            'description' => isset($card['description']) ? $card['description'] : '',
            'enabled' => !empty($card['enabled']),
            'thumb' => (!empty($card['image']) && is_file(DIR_IMAGE . $card['image'])) ? $this->model_tool_image->resize($card['image'], 300, 225) : $this->model_tool_image->resize('no_image.png', 300, 225)
        );

        $data['default_slug'] = EgeserProject::defaultSlug($card);
        $data['default_h1'] = EgeserProject::defaultH1($card);
        $data['catalog'] = $this->catalogBase();
        $data['min_content'] = EgeserProject::MIN_CONTENT;
        $data['max_gallery'] = EgeserProject::MAX_GALLERY;
        $data['content_length'] = EgeserProject::contentLength($values['content']);
        $data['placeholder'] = $this->model_tool_image->resize('no_image.png', 120, 90);

        $data['gallery_slots'] = array();
        for ($i = 0; $i < EgeserProject::MAX_GALLERY; $i++) {
            $file = isset($values['gallery'][$i]) ? $values['gallery'][$i] : '';
            $data['gallery_slots'][] = array(
                'image' => $file,
                'thumb' => ($file !== '' && is_file(DIR_IMAGE . $file)) ? $this->model_tool_image->resize($file, 120, 90) : $data['placeholder']
            );
        }

        $data['action'] = $this->url->link('catalog/egeser_project_page/edit', 'token=' . $this->session->data['token'] . '&uid=' . $uid, true);
        $data['cancel'] = $this->url->link('catalog/egeser_project_page', 'token=' . $this->session->data['token'], true);
        $data['references_url'] = $this->referencesUrl();
        $data['token'] = $this->session->data['token'];

        $data['breadcrumbs'] = array(
            array('text' => 'Ana Sayfa', 'href' => $this->url->link('common/dashboard', 'token=' . $this->session->data['token'], true)),
            array('text' => 'Proje Detay Sayfaları', 'href' => $data['cancel']),
            array('text' => $data['card']['title'], 'href' => $data['action'])
        );

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('catalog/egeser_project_page_form', $data));
    }

    private function cleanPost($post, $card, $uid) {
        $text = function ($key, $max) use ($post) {
            $value = isset($post[$key]) ? html_entity_decode((string)$post[$key], ENT_QUOTES, 'UTF-8') : '';
            $value = trim(preg_replace('/\s+/u', ' ', strip_tags($value)));

            return mb_substr($value, 0, $max, 'UTF-8');
        };

        $slug = EgeserProject::slugify($text('slug', 160));
        if ($slug === '') {
            $slug = EgeserProject::defaultSlug($card);
        }

        // Ayni adres baska projede varsa -2, -3 ...
        $base = $slug;
        $n = 2;
        while ($this->model_catalog_egeser_project_page->slugTaken($slug, $uid)) {
            $slug = $base . '-' . $n++;
        }

        $gallery = array();
        if (!empty($post['gallery']) && is_array($post['gallery'])) {
            foreach ($post['gallery'] as $file) {
                $file = trim(html_entity_decode((string)$file, ENT_QUOTES, 'UTF-8'));
                if ($file !== '' && strpos($file, '..') === false && is_file(DIR_IMAGE . $file) && !in_array($file, $gallery, true) && $file !== (isset($card['image']) ? $card['image'] : '')) {
                    $gallery[] = $file;
                }
                if (count($gallery) >= EgeserProject::MAX_GALLERY) {
                    break;
                }
            }
        }

        $year = preg_replace('/\D/', '', $text('year', 8));

        return array(
            'status' => !empty($post['status']) ? 1 : 0,
            'slug' => $slug,
            'h1' => $text('h1', 255),
            'meta_title' => $text('meta_title', 255),
            'meta_description' => $text('meta_description', 320),
            'content' => EgeserProject::cleanHtml(isset($post['content']) ? $post['content'] : ''),
            'gallery' => $gallery,
            'rooms' => $text('rooms', 64),
            'build_system' => $text('build_system', 128),
            'year' => strlen($year) === 4 ? $year : '',
            'duration' => $text('duration', 64),
            'usage_type' => $text('usage_type', 128),
            'product_link' => $text('product_link', 255)
        );
    }

    private function validate($clean, $uid) {
        if (!$this->user->hasPermission('modify', 'catalog/product')) {
            $this->error['warning'] = 'Bu sayfayı değiştirme yetkiniz yok.';
        }

        $link = $clean['product_link'];
        if ($link !== '' && strpos($link, '/') !== 0 && stripos($link, $this->catalogBase()) !== 0) {
            $this->error['product_link'] = 'Yalnızca bu sitedeki bir sayfa girin (ör. /tek-katli-prefabrik-evler/...).';
        }

        if ($this->error && !isset($this->error['warning'])) {
            $this->error['warning'] = 'Lütfen işaretli alanları düzeltin.';
        }

        return !$this->error;
    }

    private function catalogBase() {
        $base = defined('HTTPS_CATALOG') ? HTTPS_CATALOG : (defined('HTTP_CATALOG') ? HTTP_CATALOG : '/');

        return rtrim($base, '/') . '/';
    }

    private function referencesUrl() {
        $module_id = $this->model_catalog_egeser_project_page->getReferencesModuleId();

        return $this->url->link('extension/module/egeser_references', 'token=' . $this->session->data['token'] . ($module_id ? '&module_id=' . $module_id : ''), true);
    }
}
