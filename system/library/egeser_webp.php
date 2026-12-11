<?php
/**
 * EGESER - WebP kopyasi uretici (tek kaynak).
 * image/cache/...jpg|png yaninda ...jpg.webp olusturur. .htaccess, WebP kabul eden
 * tarayicilara ayni adresle bu kopyayi verir. Kopya kaynaktan kucuk degilse silinir.
 * GD'de WebP destegi yoksa hicbir sey yapmaz.
 */
class EgeserWebp {
	public static function make($file) {
		if (!function_exists('imagewebp') || !is_file($file)) {
			return;
		}

		$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

		if (!in_array($ext, array('jpg', 'jpeg', 'png'), true)) {
			return;
		}

		$webp = $file . '.webp';

		if (is_file($webp) && filemtime($webp) >= filemtime($file)) {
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

		$ok = @imagewebp($img, $webp, 82);
		imagedestroy($img);

		if (!$ok || !is_file($webp) || filesize($webp) === 0 || filesize($webp) >= filesize($file)) {
			@unlink($webp);
		}
	}
}
