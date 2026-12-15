<?php
/**
 * EGESER - WebP kopyasi uretici (tek kaynak).
 * image/cache/...jpg|png yaninda ...jpg.webp olusturur. .htaccess, WebP kabul eden
 * tarayicilara ayni adresle bu kopyayi verir. Kopya kaynaktan kucuk degilse silinir.
 * GD'de WebP destegi yoksa hicbir sey yapmaz.
 *
 * Kalite (QUALITY) degisince bu dosyanin tarihi yenilenir; ondan eski kopyalar
 * bir sonraki istekte yeniden uretilir. Kopyasi kaynaktan buyuk cikan gorseller
 * icin .webp.skip isareti birakilir, boylece her istekte yeniden denenmez.
 */
class EgeserWebp {
	const QUALITY = 75;

	public static function make($file) {
		if (!function_exists('imagewebp') || !is_file($file)) {
			return;
		}

		$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

		if (!in_array($ext, array('jpg', 'jpeg', 'png'), true)) {
			return;
		}

		$webp = $file . '.webp';
		$skip = $webp . '.skip';
		$min_time = max(filemtime($file), (int)@filemtime(__FILE__));

		if (is_file($webp) && filemtime($webp) >= $min_time) {
			return;
		}

		if (is_file($skip) && filemtime($skip) >= $min_time) {
			return;
		}

		$img = ($ext === 'png') ? @imagecreatefrompng($file) : @imagecreatefromjpeg($file);

		if (!$img) {
			return;
		}

		if ($ext === 'png') {
			if (function_exists('imagepalettetotruecolor')) {
				@imagepalettetotruecolor($img);
			}
			imagealphablending($img, false);
			imagesavealpha($img, true);
		}

		$ok = @imagewebp($img, $webp, self::QUALITY);
		imagedestroy($img);

		clearstatcache(true, $webp);

		if (!$ok || !is_file($webp) || filesize($webp) === 0 || filesize($webp) >= filesize($file)) {
			@unlink($webp);
			@touch($skip);
		} elseif (is_file($skip)) {
			@unlink($skip);
		}
	}
}
