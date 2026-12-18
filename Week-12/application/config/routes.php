<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'beranda';
$route['404_override'] = 'info/tidak_ditemukan';
$route['translate_uri_dashes'] = FALSE;

$route['kategori/(:any)'] = 'beranda/kategori/$1';
$route['cari'] = 'beranda/cari';
$route['pre-order'] = 'beranda/preorder';

$route['produk/(:any)'] = 'produk/detail/$1';

$route['keranjang'] = 'keranjang/index';
$route['keranjang/(tambah|ubah|hapus|kosongkan)'] = 'keranjang/$1';

$route['(tentang|cara-pesan|faq)'] = 'info/tampil/$1';

$route['masuk'] = 'akses/masuk';
$route['daftar'] = 'akses/daftar';
$route['keluar'] = 'akses/keluar';
$route['admin/pengguna/(peran|status)'] = 'admin/$1';

$route['akun/alamat'] = 'alamat';
$route['akun/alamat/(.+)'] = 'alamat/$1';
$route['kelola'] = 'kelola/pesanan';
