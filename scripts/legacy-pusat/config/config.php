<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . 'config/config.php';

$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '127.0.0.1:9080';
$forwarded = isset($_SERVER['HTTP_X_FORWARDED_PROTO']) ? strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) : '';
$https = ($forwarded === 'https')
	|| (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '/index.php';
if (basename($script) === 'index.php') {
	$path = preg_replace('@/+$@', '', dirname($script));
} else {
	$path = '';
}
if ($path === '/' || $path === '\\' || $path === '.') {
	$path = '';
}
$config['base_url'] = ($https ? 'https://' : 'http://') . $host . $path . '/';

// Isolate CI + PHP native session cookies from 102sdp (:8080) on 127.0.0.1.
$config['sess_cookie_name'] = 'sDp3PusatSeSsIOn';

// Tracked config sets '../../logs/' which does not exist in checkout; default to APPPATH.'logs/'.
$config['log_path'] = '';
