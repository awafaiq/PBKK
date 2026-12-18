<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'katalog';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['produk/(:num)'] = 'katalog/detail/$1';
$route['masuk'] = 'akses/masuk';
$route['keluar'] = 'akses/keluar';
$route['admin'] = 'admin/dasbor';
