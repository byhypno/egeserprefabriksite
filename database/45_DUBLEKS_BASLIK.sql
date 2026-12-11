-- EGESER PREFABRIK - DUBLEKS KATEGORI BASLIGI - 20261211
-- Kategori 61 (/cift-katli-prefabrik-evler): Google'da gorunen baslik ve aciklama. URL, H1 ve icerik degismez.
-- Geri almak icin: 46_DUBLEKS_BASLIK_GERI_AL.sql
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS oc_category_description_backup_dubleks_20261211 AS SELECT * FROM oc_category_description WHERE category_id = 61;

UPDATE oc_category_description SET meta_title = 'Dubleks Prefabrik Ev Modelleri ve Fiyatları (2026)', meta_description = '80–155 m² dubleks (çift katlı) prefabrik ev modelleri. Kat planları ve KDV dahil başlangıç fiyatları; Kemalpaşa''da üretim, İzmir ve Ege''de kurulum.' WHERE category_id = 61;
UPDATE oc_category SET date_modified = NOW() WHERE category_id = 61;

-- KONTROL: guncellenen >= 1
SELECT COUNT(*) AS guncellenen FROM oc_category_description WHERE category_id = 61 AND meta_title LIKE 'Dubleks Prefabrik Ev Modelleri%';
