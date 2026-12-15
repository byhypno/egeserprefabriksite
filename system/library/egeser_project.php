<?php
/**
 * EGESER - Proje detay sayfalari icin ortak yardimcilar.
 *
 * Kartlarin temel bilgisi (gorsel, baslik, tip, konum, alan) "Egeser Referanslari"
 * modulunde kalir. Uzun metin, galeri ve teknik bilgiler oc_egeser_project_page
 * tablosunda, kartin kalici "uid" degeri ile eslesir.
 *
 * Katalog, admin ve home.tpl (mysqli) ayni kurallari kullansin diye burada.
 */
class EgeserProject {
    /** Sayfanin yayinlanmasi icin gereken en az metin (bos/ince sayfa olusmasin). */
    const MIN_CONTENT = 400;

    /** Galeride en fazla gorsel. */
    const MAX_GALLERY = 12;

    /** Hizmet bolgesi illeri: il adi => bolge sayfasi adresi. */
    public static function cities() {
        return array(
            'izmir' => array('name' => 'İzmir', 'slug' => 'izmir-prefabrik-ev'),
            'manisa' => array('name' => 'Manisa', 'slug' => 'manisa-prefabrik-ev'),
            'aydin' => array('name' => 'Aydın', 'slug' => 'aydin-prefabrik-ev'),
            'usak' => array('name' => 'Uşak', 'slug' => 'usak-prefabrik-ev'),
            'balikesir' => array('name' => 'Balıkesir', 'slug' => 'balikesir-prefabrik-ev'),
            'mugla' => array('name' => 'Muğla', 'slug' => 'mugla-prefabrik-ev')
        );
    }

    public static function slugify($text) {
        $map = array(
            'ç' => 'c', 'Ç' => 'c', 'ğ' => 'g', 'Ğ' => 'g', 'ı' => 'i', 'I' => 'i',
            'İ' => 'i', 'ö' => 'o', 'Ö' => 'o', 'ş' => 's', 'Ş' => 's', 'ü' => 'u', 'Ü' => 'u',
            'â' => 'a', 'Â' => 'a', 'î' => 'i', 'û' => 'u', '²' => '2', '³' => '3'
        );

        $text = strtr((string)$text, $map);
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^a-z0-9]+/u', '-', $text);
        $text = trim($text, '-');

        if (strlen($text) > 120) {
            $text = rtrim(substr($text, 0, 120), '-');
        }

        return $text;
    }

    public static function newUid() {
        if (function_exists('random_bytes')) {
            return bin2hex(random_bytes(6));
        }

        return substr(md5(uniqid('', true) . mt_rand()), 0, 12);
    }

    /**
     * "İzmir-Bornova-Çamiçi Köyü" / "Bergama / İzmir" / "Manisa" gibi konum
     * yazimlarindan il, ilce ve ayrinti cikarir.
     */
    public static function parseLocation($location) {
        $location = trim((string)$location);
        $result = array('city' => '', 'city_key' => '', 'district' => '', 'detail' => '', 'raw' => $location);

        if ($location === '') {
            return $result;
        }

        $parts = preg_split('#\s*[-/,]\s*#u', $location);
        $parts = array_values(array_filter(array_map('trim', $parts), 'strlen'));

        $city_index = -1;

        foreach ($parts as $i => $part) {
            $key = self::slugify($part);

            foreach (self::cities() as $city_key => $city) {
                if ($key === $city_key) {
                    $result['city'] = $city['name'];
                    $result['city_key'] = $city_key;
                    $city_index = $i;
                    break 2;
                }
            }
        }

        if ($city_index === -1) {
            // Hizmet bolgesi disi il: ilk parca il kabul edilir.
            $result['city'] = isset($parts[0]) ? $parts[0] : '';
            $city_index = 0;
        }

        $rest = array();
        foreach ($parts as $i => $part) {
            if ($i !== $city_index) {
                $rest[] = $part;
            }
        }

        if ($rest) {
            $result['district'] = array_shift($rest);
            $result['detail'] = implode(', ', $rest);
        }

        return $result;
    }

    /** Konumu okunur bicimde verir: "Çamiçi Köyü, Bornova / İzmir". */
    public static function locationLabel($location) {
        $loc = is_array($location) ? $location : self::parseLocation($location);
        $left = array();

        if ($loc['detail'] !== '') {
            $left[] = $loc['detail'];
        }

        if ($loc['district'] !== '') {
            $left[] = $loc['district'];
        }

        $label = implode(', ', $left);

        if ($loc['city'] !== '') {
            $label = $label !== '' ? $label . ' / ' . $loc['city'] : $loc['city'];
        }

        return $label;
    }

    /** Varsayilan adres parcasi: konum + baslik. */
    public static function defaultSlug($card) {
        $loc = self::parseLocation(isset($card['location']) ? $card['location'] : '');
        $pieces = array();

        // Koy / mahalle varsa adreste de gecsin (ayni ilcede birden fazla proje ayrissin).
        if ($loc['detail'] !== '') {
            $pieces[] = preg_replace('/\s+(Köyü|Köy|Mahallesi|Mah\.?)$/u', '', $loc['detail']);
        }

        if ($loc['district'] !== '') {
            $pieces[] = $loc['district'];
        }

        if ($loc['city'] !== '') {
            $pieces[] = $loc['city'];
        }

        $pieces[] = isset($card['title']) ? $card['title'] : '';

        $slug = self::slugify(implode(' ', $pieces));

        return $slug !== '' ? $slug : 'proje';
    }

    /** Sayfa basligi (H1) varsayilani: "64 m² Prefabrik Ev – Bornova, İzmir". */
    public static function defaultH1($card) {
        $title = isset($card['title']) ? trim($card['title']) : '';
        $loc = self::parseLocation(isset($card['location']) ? $card['location'] : '');
        $title_l = mb_strtolower($title, 'UTF-8');
        $keep = function ($p) use ($title_l) {
            return $p !== '' && mb_strpos($title_l, mb_strtolower($p, 'UTF-8')) === false;
        };

        // "Damlacık, Kemalpaşa / İzmir" ya da "Bornova, İzmir"
        $detail = preg_replace('/\s+(Köyü|Köy|Mahallesi|Mah\.?)$/u', '', $loc['detail']);
        $left = array_values(array_filter(array($detail, $loc['district']), $keep));
        $city = $keep($loc['city']) ? $loc['city'] : '';

        if ($left && $city !== '') {
            $place = implode(', ', $left) . ($detail !== '' && count($left) === 2 ? ' / ' : ', ') . $city;
        } else {
            $place = $left ? implode(', ', $left) : $city;
        }

        return $place !== '' ? $title . ' – ' . $place : $title;
    }

    /** Admin'den gelen HTML'i guvenli etiketlerle sinirlar. */
    public static function cleanHtml($html) {
        $html = html_entity_decode((string)$html, ENT_QUOTES, 'UTF-8');
        $html = preg_replace('#<(script|style|iframe|object|embed)[^>]*>.*?</\1>#is', '', $html);
        $html = strip_tags($html, '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><a><blockquote>');
        // Tum ozellikleri sil, yalnizca <a href> kalsin.
        $html = preg_replace_callback('#<(\w+)(\s[^>]*)?>#u', function ($m) {
            $tag = strtolower($m[1]);

            if ($tag === 'a' && !empty($m[2]) && preg_match('#href\s*=\s*(["\'])(.*?)\1#i', $m[2], $h)) {
                $href = trim($h[2]);

                if (preg_match('#^(https?://|/|mailto:|tel:)#i', $href)) {
                    return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">';
                }

                return '<a>';
            }

            return '<' . $tag . '>';
        }, $html);
        // Bos paragraflari temizle.
        $html = preg_replace('#<p>(\s|&nbsp;|<br>)*</p>#iu', '', $html);

        return trim($html);
    }

    public static function contentLength($html) {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags(html_entity_decode((string)$html, ENT_QUOTES, 'UTF-8'))));

        return mb_strlen($text, 'UTF-8');
    }

    /** Kart + sayfa kaydi yayinlanabilir mi? Degilse nedenini dondurur. */
    public static function problems($card, $page) {
        $problems = array();

        if (empty($page) || empty($page['status'])) {
            $problems[] = 'Yayın kapalı';
        }

        if (empty($card['enabled'])) {
            $problems[] = 'Referans kartı pasif';
        }

        if (empty($card['title'])) {
            $problems[] = 'Kartta başlık yok';
        }

        if (empty($card['image'])) {
            $problems[] = 'Kartta görsel yok';
        }

        $len = !empty($page['content']) ? self::contentLength($page['content']) : 0;

        if ($len < self::MIN_CONTENT) {
            $problems[] = 'Proje metni ' . $len . '/' . self::MIN_CONTENT . ' karakter';
        }

        return $problems;
    }

    public static function isPublishable($card, $page) {
        return !self::problems($card, $page);
    }
}
