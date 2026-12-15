<?php
require_once(DIR_SYSTEM . 'library/egeser_project.php');

/**
 * EGESER - Proje detay sayfalari (katalog).
 * Kart bilgisi: oc_module (egeser_references), sayfa bilgisi: oc_egeser_project_page.
 */
class ModelExtensionModuleEgeserProject extends Model {
    private static $cards = null;
    private static $pages = null;

    /** Referans kartlari, sirasi korunarak. Yalnizca uid'si olanlar sayfa alabilir. */
    public function getCards() {
        if (self::$cards !== null) {
            return self::$cards;
        }

        self::$cards = array();

        $query = $this->db->query("SELECT `setting` FROM `" . DB_PREFIX . "module` WHERE `code` = 'egeser_references' ORDER BY `module_id` ASC LIMIT 1");

        if ($query->num_rows) {
            $setting = json_decode($query->row['setting'], true);

            if (is_array($setting) && !empty($setting['projects']) && is_array($setting['projects'])) {
                foreach ($setting['projects'] as $card) {
                    if (is_array($card) && !empty($card['uid'])) {
                        self::$cards[$card['uid']] = $card;
                    }
                }
            }
        }

        return self::$cards;
    }

    /** Sayfa kayitlari; tablo henuz yoksa bos dizi. */
    public function getPages() {
        if (self::$pages !== null) {
            return self::$pages;
        }

        self::$pages = array();

        try {
            $query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "egeser_project_page`");

            foreach ($query->rows as $row) {
                self::$pages[$row['uid']] = $row;
            }
        } catch (\Exception $e) {
            self::$pages = array();
        }

        return self::$pages;
    }

    /** Yayindaki sayfalar: uid => array(card, page, url). Kart sirasiyla. */
    public function getPublished() {
        $pages = $this->getPages();
        $published = array();

        if (!$pages) {
            return $published;
        }

        $base = rtrim($this->config->get('config_url'), '/');

        foreach ($this->getCards() as $uid => $card) {
            if (!isset($pages[$uid]) || $pages[$uid]['slug'] === '') {
                continue;
            }

            if (!EgeserProject::isPublishable($card, $pages[$uid])) {
                continue;
            }

            $published[$uid] = array(
                'card' => $card,
                'page' => $pages[$uid],
                'url' => $base . '/projelerimiz/' . $pages[$uid]['slug']
            );
        }

        return $published;
    }

    /** uid => url eslemesi (kart ve seritlerde baglanti icin). */
    public function getUrlMap() {
        $map = array();

        foreach ($this->getPublished() as $uid => $item) {
            $map[$uid] = $item['url'];
        }

        return $map;
    }

    public function getBySlug($slug) {
        foreach ($this->getPublished() as $uid => $item) {
            if ($item['page']['slug'] === $slug) {
                return $item + array('uid' => $uid);
            }
        }

        return null;
    }
}
