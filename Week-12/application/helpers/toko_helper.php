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
    function tanggal_id($tanggal)
    {
        $bulan = array(1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
        $t = strtotime($tanggal);
        return date('j', $t).' '.$bulan[(int) date('n', $t)].' '.date('Y', $t);
    }
}

if ( ! function_exists('sisa_hari'))
{
    function sisa_hari($tanggal)
    {
        $detik = strtotime($tanggal) - time();
        return $detik > 0 ? (int) ceil($detik / 86400) : 0;
    }
}

if ( ! function_exists('uri_aman'))
{
    function uri_aman($uri)
    {
        return is_string($uri) && preg_match('#^[a-z0-9\-/]*$#i', $uri) === 1;
    }
}

if ( ! function_exists('waktu_id'))
{
    function waktu_id($waktu)
    {
        return $waktu ? tanggal_id($waktu).', '.date('H.i', strtotime($waktu)) : '-';
    }
}
