-- EGESER PREFABRIK - FIYAT YAZISINDA 12.000 TL/m2 IFADELERI - 20261211
-- /blog/prefabrik-ev-fiyatlari-2026: kaynaksiz "sektor geneli 12.000 TL/m2" ifadeleri sitedeki gercek fiyatlarla degistirilir
-- (tek katli 14.000-17.000 TL/m2, dubleks 22.000 TL/m2, KDV haric). Aciklama (meta_description) da guncellenir.
-- Baslik, adres ve diger metin degismez. Tekrar calistirmak zararsizdir.
-- Geri almak icin: 44_BLOG_FIYAT_12000_GERI_AL.sql
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS oc_egeser_blog_post_backup_20261211 AS SELECT * FROM oc_egeser_blog_post WHERE slug = 'prefabrik-ev-fiyatlari-2026';

UPDATE oc_egeser_blog_post
SET description = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(description, 'döneminde sektör genelinde metrekare başına yaklaşık ', 'için Egeser Prefabrik''in tek katlı modellerinde metrekare fiyatı '), '12.000 TL başlangıç fiyatı', '14.000 TL'), ' bandında şekilleniyor. Fakat bu rakamın', ' seviyesinden başlıyor (KDV hariç; KDV dahil 16.800 TL). Küçük modellerde m² fiyatı 17.000 TL''ye, dubleks modellerde 22.000 TL''ye çıkar (KDV hariç, Kasım 2026 itibarıyla). Fakat bu rakamın'), '12.000 TL/m² Başlangıç Fiyatı Neyi İfade Eder?', 'm² Başlangıç Fiyatı Neyi İfade Eder?'), 'Piyasada gördüğünüz 12.000 TL/m² civarındaki taban rakamlar', 'İlanlarda gördüğünüz en düşük m² rakamları'), '12.000 TL/m² bandındaki temel paketler', 'm² fiyatı en düşük temel paketler'), 'prefabrik ev fiyatları 2026 yılında 12.000 TL/m² seviyesinden başlasa da', 'Egeser Prefabrik''te tek katlı modellerin m² fiyatı 14.000 TL''den (KDV hariç) başlasa da'),
    meta_description = '2026 prefabrik ev fiyatları: Egeser''de tek katlı modellerde m² fiyatı 14.000 TL''den (KDV hariç). Malzeme farkları, dahil olan işler ve gizli maliyetler.',
    date_modified = NOW()
WHERE slug = 'prefabrik-ev-fiyatlari-2026' AND description LIKE '%12.000%';

-- KONTROL: kalan_12000 = 0 olmali, yeni_fiyat = 1 olmali
SELECT (SELECT COUNT(*) FROM oc_egeser_blog_post WHERE slug = 'prefabrik-ev-fiyatlari-2026' AND (description LIKE '%12.000%' OR meta_description LIKE '%12.000%')) AS kalan_12000,
       (SELECT COUNT(*) FROM oc_egeser_blog_post WHERE slug = 'prefabrik-ev-fiyatlari-2026' AND description LIKE '%14.000 TL%') AS yeni_fiyat;
