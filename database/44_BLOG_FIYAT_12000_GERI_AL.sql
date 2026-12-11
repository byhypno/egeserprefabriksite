-- EGESER PREFABRIK - FIYAT YAZISI DEGISIKLIGINI GERI AL - 20261211
SET NAMES utf8mb4;
UPDATE oc_egeser_blog_post p JOIN oc_egeser_blog_post_backup_20261211 b ON b.blog_id = p.blog_id SET p.description = b.description, p.meta_description = b.meta_description, p.date_modified = b.date_modified;
DROP TABLE oc_egeser_blog_post_backup_20261211;
