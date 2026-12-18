<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Jakarta');

$config['base_url'] = 'http://localhost:8081/';
$config['index_page'] = '';
$config['language'] = 'indonesian';
$config['sess_cookie_name'] = 'sesi_tokobuah';
$config['sess_save_path'] = APPPATH.'cache/sessions';
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'token_tokobuah';
$config['csrf_cookie_name'] = 'csrf_tokobuah';
$config['cookie_httponly'] = TRUE;
