<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if ( ! function_exists('rupiah'))
{
    function rupiah($angka)
    {
        return 'Rp'.number_format((int) $angka, 0, ',', '.');
    }
}

if ( ! function_exists('tanggal_id'))
{
    function tanggal_id($waktu, $jam = FALSE)
    {
        if ( ! $waktu) return '-';
        $bulan = array(1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
        $t = strtotime($waktu);
        return date('j', $t).' '.$bulan[(int) date('n', $t)].' '.date('Y', $t).($jam ? ', '.date('H.i', $t) : '');
    }
}

if ( ! function_exists('hari_id'))
{
    function hari_id($waktu = NULL)
    {
        $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
        return $hari[(int) date('w', $waktu ? strtotime($waktu) : time())];
    }
}

if ( ! function_exists('gambar_produk'))
{
    function gambar_produk($p)
    {
        return $p->gambar ? base_url('uploads/produk/'.$p->gambar) : base_url('assets/img/buah.svg');
    }
}
