-- EGESER PREFABRIK - DUBLEKS KATEGORI BASLIGINI GERI AL - 20261211
SET NAMES utf8mb4;
UPDATE oc_category_description c JOIN oc_category_description_backup_dubleks_20261211 b ON b.category_id = c.category_id AND b.language_id = c.language_id SET c.meta_title = b.meta_title, c.meta_description = b.meta_description;
DROP TABLE oc_category_description_backup_dubleks_20261211;
