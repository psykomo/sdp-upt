<?php

/*
 * Local-only front controller / router for sdp-pusat-legacy on PHP's built-in server.
 * Keeps tracked files inside sdp-pusat-legacy/ untouched for upstream fast-forward syncs.
 */

$pusatRoot = realpath(__DIR__ . '/../../sdp-pusat-legacy');
$docRoot = $pusatRoot !== FALSE ? realpath($pusatRoot . '/www/sdp_pusat') : FALSE;

if ($pusatRoot === FALSE || $docRoot === FALSE) {
	http_response_code(500);
	exit('sdp-pusat-legacy/www/sdp_pusat could not be found.');
}

if (PHP_SAPI === 'cli-server') {
	$requestPath = parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH);
	if (is_string($requestPath) && $requestPath !== '/') {
		$candidate = realpath($docRoot . $requestPath);
		if ($candidate !== FALSE && strpos($candidate, $docRoot . DIRECTORY_SEPARATOR) === 0 && is_file($candidate)) {
			return FALSE;
		}
	}
}

define('ENVIRONMENT', 'local');
error_reporting(E_ALL & ~E_DEPRECATED);
// Keep PHP warnings in .run/pusat.log instead of corrupting HTML/JSON responses.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

$system_path = realpath($pusatRoot . '/system');
if ($system_path === FALSE) {
	exit('The sdp-pusat-legacy system folder could not be found.');
}
$system_path = rtrim($system_path, '/') . '/';

define('SELF', 'index.php');
define('EXT', '.php');
define('BASEPATH', str_replace('\\', '/', $system_path));
define('FCPATH', str_replace('\\', '/', $docRoot) . '/');
define('SYSDIR', trim(strrchr(trim(BASEPATH, '/'), '/'), '/'));
define('FCPATH2', FCPATH . 'index.php');

// php -S is started from sdp-pusat-legacy/; relative is_file('upload/...') must resolve under this docroot.
chdir($docRoot);

$application_folder = 'application';
if (is_dir($application_folder)) {
	define('APPPATH', $application_folder . '/');
} else {
	if (!is_dir(BASEPATH . $application_folder . '/')) {
		exit('The sdp-pusat-legacy application folder could not be found.');
	}

	define('APPPATH', BASEPATH . $application_folder . '/');
}

// Set session name before MY_DB_mysqli_driver.php calls session_start(), isolating from :8080.
if (session_status() === PHP_SESSION_NONE) {
	session_name('sDp3PusatSeSsIOn_id');
}

include APPPATH . 'core/MY_Common.php';
require_once BASEPATH . 'core/CodeIgniter.php';
