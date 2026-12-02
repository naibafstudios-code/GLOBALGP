<?php
/**
 * Router estándar para servidor embebido de PHP (`php -S 127.0.0.1:<PUERTO> router.php`).
 * Sirve archivos estáticos (incluyendo rutas enmascaradas de POWERCode Admin) directamente
 * y enruta permalinks de WordPress, /wp-json/ (REST + MCP) y /sitemap_index.xml hacia index.php.
 */
$root = __DIR__;
$uri  = rawurldecode( (string) parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) );

$masked_prefixes = array(
	'/assets/themes/'  => '/wp-content/themes/',
	'/assets/modules/' => '/wp-content/plugins/',
	'/assets/media/'   => '/wp-content/uploads/',
	'/core/'           => '/wp-includes/',
);

$mapped_uri = $uri;
foreach ( $masked_prefixes as $masked => $physical ) {
	if ( strpos( $uri, $masked ) === 0 ) {
		$mapped_uri = $physical . substr( $uri, strlen( $masked ) );
		break;
	}
}

$file = $root . $mapped_uri;
if ( '/' !== $uri && file_exists( $file ) && ! is_dir( $file ) ) {
	$real_root = str_replace( '\\', '/', (string) realpath( $root ) );
	$real_file = str_replace( '\\', '/', (string) realpath( $file ) );
	if ( $real_root && $real_file && strpos( $real_file, $real_root ) === 0 ) {
		if ( $mapped_uri !== $uri ) {
			$ext   = strtolower( pathinfo( $real_file, PATHINFO_EXTENSION ) );
			$mimes = array(
				'css'   => 'text/css; charset=UTF-8',
				'js'    => 'application/javascript; charset=UTF-8',
				'png'   => 'image/png',
				'jpg'   => 'image/jpeg',
				'jpeg'  => 'image/jpeg',
				'gif'   => 'image/gif',
				'svg'   => 'image/svg+xml',
				'webp'  => 'image/webp',
				'avif'  => 'image/avif',
				'woff'  => 'font/woff',
				'woff2' => 'font/woff2',
				'ttf'   => 'font/ttf',
				'eot'   => 'application/vnd.ms-fontobject',
			);
			header( 'Content-Type: ' . ( $mimes[ $ext ] ?? 'application/octet-stream' ) );
			header( 'Cache-Control: public, max-age=2592000' );
			header( 'Expires: ' . gmdate( 'D, d M Y H:i:s', time() + 2592000 ) . ' GMT' );
			http_response_code( 200 );
			readfile( $real_file );
			return true;
		}
		return false;
	}
}

if ( is_dir( $file ) && file_exists( rtrim( $file, '/' ) . '/index.php' ) ) {
	chdir( $file );
	require rtrim( $file, '/' ) . '/index.php';
	return true;
}

$_SERVER['SCRIPT_FILENAME'] = $root . '/index.php';
$_SERVER['SCRIPT_NAME']     = '/index.php';
require $root . '/index.php';
