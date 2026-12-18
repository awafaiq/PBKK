<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'akses';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['masuk'] = 'akses/masuk';
$route['keluar'] = 'akses/keluar';
$route['admin'] = 'admin/dasbor';
$route['dosen'] = 'dosen/mengajar';
$route['mahasiswa'] = 'mahasiswa/kuliah';
