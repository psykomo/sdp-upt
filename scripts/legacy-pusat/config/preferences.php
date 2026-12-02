<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . 'config/preferences.php';

// Tracked preferences target Windows; this checkout runs on macOS/Linux.
$config['path_delimiter'] = DIRECTORY_SEPARATOR;
