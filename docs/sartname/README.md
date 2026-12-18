# Teknik şartname — Egeser Prefabrik

Prefabrik ev modelleri için standart teknik şartname ve sözleşme eki.

| Dosya | Ne için |
|---|---|
| `Egeser_Prefabrik_Teknik_Sartname_2026.pdf` | Müşteriye gönderilen 6 sayfalık tanıtım şartnamesi (kapak, kesit ve temel değerler, 9 bölüm teknik şartname, teklif kapsamı, garanti, iletişim). Model kataloğundan ayrı dağıtılır. |
| `Prefabrik_Konut_Sartnamesi.docx` | Sözleşmeye eklenen düzenlenebilir şartname (Word). Garanti: bireysel müşteri 2 yıl, ticari müşteri 1 yıl. Son sayfada sonradan doldurulacak "Ek maddeler" bölümü var. |
| `Prefabrik_Konut_Sartnamesi.pdf` | Word dosyasının PDF çıktısı. |
| `kaynak/` | Tanıtım PDF'inin kaynağı: `spec.py` (9 bölümün metni), `sartname.html` (sayfa düzeni ve stil), `img2/` (görseller), `sartname-metni.txt` (düzeltilmiş düz metin). |

## PDF'i yeniden üretmek

`kaynak/` klasöründe Playwright kuruluyken:

    node pdf.js

Çıktı bir üst klasördeki `Egeser_Prefabrik_Teknik_Sartname_2026.pdf` dosyasının üzerine yazılır.

## Notlar

- Henüz netleşmeyen değerler (Betopan yangın sınıfı ve λ, EPS yangın sınıfı, pis su borusu, beton kalınlığı, şap dozu) Word dosyasında boş bırakıldı, tanıtım PDF'inde hiç gösterilmiyor. Değerler netleşince `spec.py` ve Word dosyası birlikte güncellenmeli.
- Kurumsal yapılarda (ofis, yatakhane, yemekhane) teknik kapsam projeye göre belirlenir; bu şartname prefabrik evler içindir.
- Bu dosyalar siteye yüklenmez; canlı sitede bir değişiklik yapmaz.
