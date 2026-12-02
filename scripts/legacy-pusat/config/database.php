<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . 'config/database.php';

$db['default']['hostname'] = getenv('SDP_DB_HOST') ?: '127.0.0.1';
$db['default']['port']     = (int) (getenv('SDP_DB_PORT') ?: 3307);
$db['default']['username'] = getenv('SDP_DB_USER') ?: 'sdp';
$db['default']['password'] = getenv('SDP_DB_PASS') ?: 'sdp_local';
$db['default']['database'] = getenv('SDP_PUSAT_DB') ?: 'sdp_pusat';
