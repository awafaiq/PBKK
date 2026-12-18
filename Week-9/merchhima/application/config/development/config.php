<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Jakarta');

$config['base_url'] = 'http://localhost:8083/';
$config['index_page'] = '';
$config['language'] = 'indonesian';
$config['sess_cookie_name'] = 'sesi_merchhima';
$config['sess_save_path'] = APPPATH.'cache/sessions';
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'token_merchhima';
$config['csrf_cookie_name'] = 'csrf_merchhima';
$config['cookie_httponly'] = TRUE;
