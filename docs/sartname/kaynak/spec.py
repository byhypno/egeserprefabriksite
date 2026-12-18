SPEC=[
('Teknik veriler',[
 ('Deprem','TBDY 2018 esas alınarak, yapının kurulacağı parselin deprem parametrelerine göre hesaplanır.'),
 ('İklim','Isı yalıtımı TS 825 esas alınarak değerlendirilir; ilin iklim bölgesine göre ilave yalıtım seçenekleri teklifte sunulur.'),
 ('Kar yükü','50 kg/m² (0,50 kN/m²). Kurulum yerinin kar bölgesi ve rakımına göre TS 498 ile yeniden değerlendirilir.'),
 ('Rüzgâr','102 km/saat (0,50 kN/m²)'),
 ('Dış duvar ısı geçirgenliği','U ≈ 0,43 W/m²K · 8 mm Betopan + 82 mm EPS + 8 mm Betopan'),
 ('Çatı / tavan ısı geçirgenliği','U ≈ 0,24 W/m²K · Çatıda 8 cm cam yünü + tavanda 8 cm taş yünü'),
 ('Şase yük kapasitesi','200 kg/m² (iki katlı binalar için TS 498’e göre hesaplanır)')],
 'Isı değerleri EPS λ 0,040 W/mK kabulüyle hesaplanmıştır; çelik karkastaki ısı köprüleri dahil değildir.'),
('Ana malzemeler',[
 ('Hafif çelik','Erdemir 1311 (S235, eski adıyla St37) çinko kaplı, galvanizli yapı çeliği.'),
 ('Betopan (çimentolu yonga levha)','Yoğunluk 1300 kg/m³.'),
 ('Polistiren (EPS)','10–12 kg/m³ yoğunlukta EPS ısı yalıtım levhası.')],None),
('Yapı sistemi',[
 ('Paneller','Dış ve iç duvarlar 98 × 1250 × 2500 mm ölçülerinde, iki yüzü 8 mm çimentolu yonga levha (Betopan) olan pres panelden imal edilir. İki Betopan levha arasında 82 mm, 10–12 kg/m³ yoğunlukta EPS bulunur.'),
 ('Birleşim','Paneller, rollformda galvanizli çelikten şekillendirilmiş özel kesitli U ve H profillerle, vidalı kenet sistemiyle birleştirilir.'),
 ('Taşıyıcı','Çatı makasları, kirişler ve kolonlar galvanizli çelik profilden imal edilir. Bina boyunca her 125 cm’de bir özel şekillendirilmiş profil makas konur; makasların üst yüzeyine yine profilden aşıklar monte edilir. Birleşimlerde vidalı ve kaynaklı yöntemler kullanılır.'),
 ('Ara kat','Tek katlı binalarda ara kat bulunmaz. İki veya daha çok katlı binalarda ara kat detayı mesnet açıklığına göre belirlenir; hesaplar 200 kg/m² yük üzerinden SAP2000 ile yapılır.'),
 ('Çatı','%15 eğimli beşik çatı. Profil aşıklar üzerine standart olarak trapez sac uygulanır; opsiyonel olarak çatı paneli, metal kiremit, Onduline, sandviç panel veya shingle kullanılabilir. Çatı yalıtımı 8 cm cam yünü şilteyle yapılır.'),
 ('Tavan','12 mm alçıpan levha üzerine 80 mm taş yünü serilir. Tavan birleşimi, çatı makaslarının altına kaynatılan galvanizli sacdan bükülerek yapılır; sac kenarları radyüslü büküldüğü için paslanmaya karşı korunur. Tavan omegalarına PVC kapak konur, alçıpan birleşim elemanları elektrostatik boyalı alüminyumdur. Islak mekân tavanlarına Betopan levha veya yeşil alçıpan uygulanır.')],None),
('Kapılar ve pencereler',[
 ('Dış kapı','Projeye uygun çelik kapı.'),('İç kapı','80 × 200 cm Amerikan kapı.'),
 ('Pencere doğraması','Beyaz PVC doğrama; ölçü ve adetler projeye göredir.'),
 ('Cam','Camların tamamı 4+12+4 mm ısıcamdır; vasistaslar buzlu tek cam olarak imal edilir.')],None),
('Boya',[
 ('Dış cephe','Dış metal yüzeyler çift kat astar ve çift kat sentetik yağlı boyayla, dış Betopan yüzeyler akrilik dış cephe boyasıyla boyanır. Dış duvar birleşimlerine mastik çekilir.'),
 ('İç cephe','İç Betopan yüzeyler ve tavan alçıpanları plastik boyayla boyanır.'),
 ('Çatı makas ve aşıkları','Antipas uygulanır.')],None),
('Elektrik tesisatı',[
 ('Kablolar','TSE belgeli kablolarla sıva altı döşenir. Priz linyelerinde 3×2,5 NYM, ışık linyeleri ve sortilerinde 2×1,5 NYM kablo kullanılır.'),
 ('Sigorta, priz ve anahtar','TSE belgeli ürünler kullanılır.'),
 ('Aydınlatma','Kuru mekânlarda askı duy ve tasarruflu ampul, ıslak mekânlarda nem korumalı glob armatür.'),
 ('Mevzuat','Tesisat Elektrik İç Tesisleri Yönetmeliği’ne uygun yapılır.')],None),
('Su tesisatı ve vitrifiye',[
 ('Temiz su','20’lik PPRC boru ve bağlantı parçalarıyla kaynak makinesiyle yapılır. Zeminden geçen borular zemin betonunun üzerinden, duvardan geçen borular duvar içinden döşenir.'),
 ('Pis su','Banyo, WC ve mutfak atık suları bina dışındaki bağlantı noktasına kadar taşınır.'),
 ('Vitrifiye','Standart olarak klozet, duşakabin ve hilton lavabo dolabı. Ürün özellikleri projede belirtilir.'),
 ('Dış bağlantılar','Elektrik ve su abonelikleri, sayaçlar, bina dışı kanalizasyon / fosseptik ve şebeke bağlantıları alıcı tarafından yaptırılır.')],None),
('Zemin ve kaplamalar',[
 ('Subasmanlı platform','Yaklaşık 50 cm yükseltilmiş, çevre duvarlı ve üstü betonla kapatılmış beton platform.'),
 ('Profil platform','Galvanizli profil karkastan yükseltilmiş platform.'),
 ('Zemin betonu','Alan düzeltilir, bina ölçülerinden 10–15 cm taşacak şekilde kalıp çakılır. Dolgu üzerine çelik hasır serilir ve C25–C30 beton dökülür.'),
 ('Şap','Beton üzerine, kot ölçülerine göre 3–6 cm kalınlığında kum-çimento şap.'),
 ('Zemin kaplama','Kuru mekânlarda standart olarak parke; müşteri isterse fark ücretiyle seramik. Banyo ve WC zeminlerinde 30×30 veya 30×60 cm seramik. Seramik seçimi müşteriye aittir.'),
 ('Fayans','Banyo ve WC duvarlarına fayans uygulanır, derzler silikonla doldurulur.')],
 'Yapının oturacağı zemin, arsanın durumuna göre subasmanlı ya da profil platformla hazırlanır; seçilen çözüm teklifte belirtilir. Su yalıtım membranı ve beton yan yüzey kaplamaları fiyata dahil değildir.'),
('Mutfak dolabı',[
 ('Standart','2,50 m mutfak dolabı, plandaki ölçülere göre uygulanır.'),
 ('Malzeme','Gövde MDF, kapaklar akrilik kaplı mat veya parlaktır. Tezgâh tek parça dökme mermerittir.'),
 ('Ölçü','Ölçüler müşteri isteğine göre fark ücretiyle değiştirilebilir.')],None)]
