<?php
/**
 * EGESER - Cloudflare arkasinda gercek ziyaretci IP'si.
 * Istek gercekten Cloudflare'den geliyorsa (REMOTE_ADDR Cloudflare IP araliginda) ve
 * CF-Connecting-IP gecerli bir IP ise REMOTE_ADDR bu IP ile degistirilir.
 * Cloudflare yokken hicbir sey yapmaz; baslik sahteciligine karsi yalnizca Cloudflare
 * araligindan gelen isteklere guvenilir.
 * Kaynak: https://www.cloudflare.com/ips/ (11.12.2026)
 */
class EgeserRealIp {
	private static $ranges = array(
		'173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22', '141.101.64.0/18',
		'108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20', '197.234.240.0/22', '198.41.128.0/17',
		'162.158.0.0/15', '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
		'2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32', '2405:8100::/32',
		'2a06:98c0::/29', '2c0f:f248::/32'
	);

	public static function apply() {
		$remote = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
		$client = isset($_SERVER['HTTP_CF_CONNECTING_IP']) ? trim((string)$_SERVER['HTTP_CF_CONNECTING_IP']) : '';

		if ($remote === '' || $client === '' || !filter_var($client, FILTER_VALIDATE_IP) || !self::fromCloudflare($remote)) {
			return;
		}

		$_SERVER['EGESER_PROXY_ADDR'] = $remote;
		$_SERVER['REMOTE_ADDR'] = $client;
	}

	public static function fromCloudflare($ip) {
		$bin = @inet_pton($ip);

		if ($bin === false) {
			return false;
		}

		foreach (self::$ranges as $range) {
			list($net, $bits) = explode('/', $range);
			$netbin = @inet_pton($net);

			if ($netbin === false || strlen($netbin) !== strlen($bin)) {
				continue;
			}

			$bits = (int)$bits;
			$bytes = intdiv($bits, 8);

			if ($bytes && substr($bin, 0, $bytes) !== substr($netbin, 0, $bytes)) {
				continue;
			}

			$rest = $bits % 8;

			if ($rest) {
				$mask = chr((0xff << (8 - $rest)) & 0xff);

				if ((ord($bin[$bytes]) & ord($mask)) !== (ord($netbin[$bytes]) & ord($mask))) {
					continue;
				}
			}

			return true;
		}

		return false;
	}
}
