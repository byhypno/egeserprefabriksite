<?php
class ModelToolImage extends Model {
	// EGESER - $cover = true: gorsel kutuyu doldurur, tasan kisim kirpilir (beyaz kenar yok).
	public function resize($filename, $width, $height, $cover = false) {
		if (!is_file(DIR_IMAGE . $filename) || substr(str_replace('\\', '/', realpath(DIR_IMAGE . $filename)), 0, strlen(DIR_IMAGE)) != DIR_IMAGE) {
			return;
		}

		$extension = pathinfo($filename, PATHINFO_EXTENSION);

		$image_old = $filename;
		$image_new = 'cache/' . utf8_substr($filename, 0, utf8_strrpos($filename, '.')) . '-' . (int)$width . 'x' . (int)$height . ($cover ? '-c' : '') . '.' . $extension;

		if (!is_file(DIR_IMAGE . $image_new) || (filectime(DIR_IMAGE . $image_old) > filectime(DIR_IMAGE . $image_new))) {
			list($width_orig, $height_orig, $image_type) = getimagesize(DIR_IMAGE . $image_old);
				 
			if (!in_array($image_type, array(IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_GIF))) { 
				return DIR_IMAGE . $image_old;
			}
						
			$path = '';

			$directories = explode('/', dirname($image_new));

			foreach ($directories as $directory) {
				$path = $path . '/' . $directory;

				if (!is_dir(DIR_IMAGE . $path)) {
					@mkdir(DIR_IMAGE . $path, 0777);
				}
			}

			if ($width_orig != $width || $height_orig != $height) {
				$image = new Image(DIR_IMAGE . $image_old);

				if ($cover) {
					$image->cropResize($width, $height);
				} else {
					$image->resize($width, $height);
				}
				$image->save(DIR_IMAGE . $image_new);
			} else {
				copy(DIR_IMAGE . $image_old, DIR_IMAGE . $image_new);
			}
		}
		
		// EGESER - WebP kopyasi: .htaccess, WebP destekleyen tarayicilara ayni adresle bu kopyayi verir.
		$this->egeserWebp(DIR_IMAGE . $image_new);

		$image_new = str_replace(' ', '%20', $image_new);  // fix bug when attach image on email (gmail.com). it is automatic changing space " " to +
		
		if ($this->request->server['HTTPS']) {
			return $this->config->get('config_ssl') . 'image/' . $image_new;
		} else {
			return $this->config->get('config_url') . 'image/' . $image_new;
		}
	}

	// EGESER - image/cache/...jpg|png yaninda ...jpg.webp uretir. Yalnizca kaynak dosyadan kucukse
	// tutulur; aksi halde silinir ve tarayici JPG/PNG almaya devam eder. GD'de WebP yoksa hicbir sey yapmaz.
	private function egeserWebp($file) {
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
