<?php
require_once(DIR_SYSTEM . 'library/egeser_project.php');

/**
 * EGESER - Proje detay sayfalari (admin).
 * Kartlar oc_module (egeser_references) icinde; sayfalar oc_egeser_project_page.
 */
class ModelCatalogEgeserProjectPage extends Model {
    public function tableExists() {
        $query = $this->db->query("SHOW TABLES LIKE '" . $this->db->escape(DB_PREFIX . 'egeser_project_page') . "'");

        return (bool)$query->num_rows;
    }

    private function getModuleRow() {
        $query = $this->db->query("SELECT `module_id`, `setting` FROM `" . DB_PREFIX . "module` WHERE `code` = 'egeser_references' ORDER BY `module_id` ASC LIMIT 1");

        return $query->num_rows ? $query->row : null;
    }

    public function getReferencesModuleId() {
        $row = $this->getModuleRow();

        return $row ? (int)$row['module_id'] : 0;
    }

    /**
     * Kartlari dondurur; uid'si olmayan dolu kartlara kalici uid atar ve kaydeder.
     * Yalnizca "projects[n][uid]" eklenir, baska hicbir alan degismez.
     */
    public function getCards() {
        $row = $this->getModuleRow();

        if (!$row) {
            return array();
        }

        $setting = json_decode($row['setting'], true);

        if (!is_array($setting) || empty($setting['projects']) || !is_array($setting['projects'])) {
            return array();
        }

        $changed = false;
        $used = array();

        foreach ($setting['projects'] as $i => $card) {
            if (!is_array($card)) {
                continue;
            }

            $has_content = !empty($card['title']) || !empty($card['image']);

            if (!empty($card['uid']) && !isset($used[$card['uid']])) {
                $used[$card['uid']] = true;
                continue;
            }

            if ($has_content) {
                do {
                    $uid = EgeserProject::newUid();
                } while (isset($used[$uid]));

                $setting['projects'][$i]['uid'] = $uid;
                $used[$uid] = true;
                $changed = true;
            }
        }

        if ($changed) {
            $this->db->query("UPDATE `" . DB_PREFIX . "module` SET `setting` = '" . $this->db->escape(json_encode($setting)) . "' WHERE `module_id` = '" . (int)$row['module_id'] . "'");
        }

        $cards = array();

        foreach ($setting['projects'] as $i => $card) {
            if (is_array($card) && !empty($card['uid'])) {
                $card['position'] = $i + 1;
                $cards[$card['uid']] = $card;
            }
        }

        return $cards;
    }

    public function getPages() {
        $pages = array();

        if (!$this->tableExists()) {
            return $pages;
        }

        $query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "egeser_project_page`");

        foreach ($query->rows as $row) {
            $pages[$row['uid']] = $row;
        }

        return $pages;
    }

    public function getPage($uid) {
        if (!$this->tableExists()) {
            return null;
        }

        $query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "egeser_project_page` WHERE `uid` = '" . $this->db->escape($uid) . "' LIMIT 1");

        return $query->num_rows ? $query->row : null;
    }

    public function slugTaken($slug, $uid) {
        $query = $this->db->query("SELECT `uid` FROM `" . DB_PREFIX . "egeser_project_page` WHERE `slug` = '" . $this->db->escape($slug) . "' AND `uid` <> '" . $this->db->escape($uid) . "' LIMIT 1");

        return (bool)$query->num_rows;
    }

    public function savePage($uid, $data) {
        $fields = "
            `status` = '" . (int)$data['status'] . "',
            `slug` = '" . $this->db->escape($data['slug']) . "',
            `h1` = '" . $this->db->escape($data['h1']) . "',
            `meta_title` = '" . $this->db->escape($data['meta_title']) . "',
            `meta_description` = '" . $this->db->escape($data['meta_description']) . "',
            `content` = '" . $this->db->escape($data['content']) . "',
            `gallery` = '" . $this->db->escape(json_encode(array_values($data['gallery']))) . "',
            `rooms` = '" . $this->db->escape($data['rooms']) . "',
            `build_system` = '" . $this->db->escape($data['build_system']) . "',
            `year` = '" . $this->db->escape($data['year']) . "',
            `duration` = '" . $this->db->escape($data['duration']) . "',
            `usage_type` = '" . $this->db->escape($data['usage_type']) . "',
            `product_link` = '" . $this->db->escape($data['product_link']) . "',
            `date_modified` = NOW()";

        if ($this->getPage($uid)) {
            $this->db->query("UPDATE `" . DB_PREFIX . "egeser_project_page` SET " . $fields . " WHERE `uid` = '" . $this->db->escape($uid) . "'");
        } else {
            $this->db->query("INSERT INTO `" . DB_PREFIX . "egeser_project_page` SET `uid` = '" . $this->db->escape($uid) . "', " . $fields . ", `date_added` = NOW()");
        }
    }
}
