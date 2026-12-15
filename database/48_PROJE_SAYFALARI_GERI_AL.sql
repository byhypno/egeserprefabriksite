-- EGESER PREFABRIK - PROJE DETAY SAYFALARI GERI AL - 20261215
-- DIKKAT: Admin'den girilen tum proje metinleri ve galeriler silinir.
-- Once yedek alinir (oc_egeser_project_page_yedek_20261215), sonra tablo kaldirilir.
-- Kod dosyalari tablo yokken sorunsuz calisir: proje sayfalari 404 verir, kartlar eskisi gibi gorunur.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS oc_egeser_project_page_yedek_20261215 AS SELECT * FROM oc_egeser_project_page;
DROP TABLE IF EXISTS oc_egeser_project_page;

-- KONTROL: yedekteki satir sayisi
SELECT COUNT(*) AS yedeklenen FROM oc_egeser_project_page_yedek_20261215;
