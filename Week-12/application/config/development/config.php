<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set('Asia/Jakarta');

$config['base_url'] = 'http://localhost:8080/';
$config['index_page'] = '';
$config['language'] = 'indonesian';
$config['sess_save_path'] = APPPATH.'cache/sessions';
$config['sess_match_ip'] = FALSE;
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'token_pojok';
$config['csrf_cookie_name'] = 'cookie_pojok';
$config['cookie_httponly'] = TRUE;
