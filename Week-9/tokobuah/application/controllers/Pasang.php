<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasang extends CI_Controller
{
    public function index()
    {
        if ( ! is_cli()) show_404();

        foreach (array_filter(array_map('trim', explode(';', file_get_contents(FCPATH.'database/skema.sql')))) as $sql)
        {
            $this->db->query($sql);
        }

        $this->load->model(array('produk_model', 'pengguna_model'));
        $buah = array(
            array('Apel Malang', 'Lokal', 32000, 'kg', 45, 'Apel hijau dari Batu, renyah dengan rasa manis asam yang segar.'),
            array('Jeruk Pontianak', 'Lokal', 28000, 'kg', 60, 'Jeruk manis berkulit tipis, banyak air, cocok untuk jus.'),
            array('Pisang Cavendish', 'Lokal', 24000, 'sisir', 30, 'Pisang kuning mulus, matang merata, satu sisir sekitar 12 buah.'),
            array('Mangga Harum Manis', 'Lokal', 35000, 'kg', 18, 'Mangga Probolinggo yang harum dengan daging tebal tanpa serat.'),
            array('Semangka Merah', 'Lokal', 9000, 'kg', 25, 'Semangka tanpa biji, merah merata dan sangat manis.'),
            array('Salak Pondoh', 'Lokal', 18000, 'kg', 40, 'Salak Sleman yang masir, manis, dan tidak sepat.'),
            array('Anggur Red Globe', 'Impor', 68000, 'kg', 12, 'Anggur merah besar dari Australia dengan rasa manis lembut.'),
            array('Kiwi Gold', 'Impor', 15000, 'buah', 50, 'Kiwi Selandia Baru berdaging kuning, lebih manis dari kiwi hijau.'),
            array('Pir Xiang Lie', 'Impor', 42000, 'kg', 8, 'Pir Tiongkok yang renyah dan berair.'),
            array('Stroberi Korea', 'Impor', 55000, 'pack', 15, 'Satu pack 250 gram stroberi Korea yang manis dan harum.'),
        );
        foreach ($buah as $b)
        {
            $this->produk_model->tambah(array('nama' => $b[0], 'kategori' => $b[1], 'harga' => $b[2], 'satuan' => $b[3], 'stok' => $b[4], 'deskripsi' => $b[5]));
        }
        $this->pengguna_model->buat('admin', 'Admin Tokobuah', 'buah2026', 'admin');
        $this->pengguna_model->buat('staf', 'Bagas Staf', 'buah2026', 'staf');

        echo "Tokobuah siap: ".count($buah)." produk, akun admin & staf (sandi: buah2026).\n";
    }
}
