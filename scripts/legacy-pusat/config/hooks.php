<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . 'config/hooks.php';

// Avoid writing unbounded QueryLog-*.php files into sdp-pusat-legacy/system/application/logs/ on every request.
unset($hook['post_controller']);
