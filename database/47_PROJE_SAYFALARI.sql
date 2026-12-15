-- EGESER PREFABRIK - PROJE DETAY SAYFALARI - 20261215
-- Her tamamlanan proje icin /projelerimiz/{adres} sayfasinin uzun metni, galerisi ve teknik bilgileri.
-- Kartin temel bilgisi (gorsel, baslik, konum, alan) "Egeser Referanslari" modulunde kalir; eslesme kartin uid degeriyle.
-- Bu dosya yalnizca YENI bir tablo olusturur; mevcut hicbir tabloyu degistirmez.
-- Hicbir sayfa kendiliginden yayina girmez: admin'de "Yayında" secilip en az 400 karakter metin girilmesi gerekir.
-- Geri almak icin: 48_PROJE_SAYFALARI_GERI_AL.sql
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS oc_egeser_project_page (
  uid VARCHAR(16) NOT NULL,
  status TINYINT(1) NOT NULL DEFAULT 0,
  slug VARCHAR(160) NOT NULL DEFAULT '',
  h1 VARCHAR(255) NOT NULL DEFAULT '',
  meta_title VARCHAR(255) NOT NULL DEFAULT '',
  meta_description VARCHAR(320) NOT NULL DEFAULT '',
  content MEDIUMTEXT NOT NULL,
  gallery TEXT NOT NULL,
  rooms VARCHAR(64) NOT NULL DEFAULT '',
  build_system VARCHAR(128) NOT NULL DEFAULT '',
  year VARCHAR(8) NOT NULL DEFAULT '',
  duration VARCHAR(64) NOT NULL DEFAULT '',
  usage_type VARCHAR(128) NOT NULL DEFAULT '',
  product_link VARCHAR(255) NOT NULL DEFAULT '',
  date_added DATETIME NOT NULL,
  date_modified DATETIME NOT NULL,
  PRIMARY KEY (uid),
  KEY slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- KONTROL: tablo var, satir sayisi 0
SELECT COUNT(*) AS proje_sayfasi FROM oc_egeser_project_page;
