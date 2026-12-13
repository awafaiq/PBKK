<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasang extends CI_Controller
{
    public function index()
    {
        if ( ! is_cli())
        {
            show_404();
        }

        $skema = file_get_contents(FCPATH.'database/skema.sql');
        foreach (array_filter(array_map('trim', explode(';', $skema))) as $perintah)
        {
            $this->db->query($perintah);
        }
        echo "Tabel pengguna dan log_masuk berhasil dibuat.\n";

        $this->load->model('pengguna_model');
        $akun = array(
            array('Admin ShopEase', 'admin@shopease.test', '081200000001', 'admin'),
            array('Rina Staf Gudang', 'staf@shopease.test', '081200000002', 'staf'),
            array('Danish Faiq', 'danish@shopease.test', '081200000003', 'pelanggan'),
            array('Sari Kolektor', 'sari@shopease.test', '081200000004', 'pelanggan'),
        );

        foreach ($akun as $a)
        {
            $id = $this->pengguna_model->daftar(array('nama' => $a[0], 'email' => $a[1], 'hp' => $a[2], 'sandi' => 'gacha2026'));
            $this->pengguna_model->ubah_peran($id, $a[3]);
            printf("  %-10s %s\n", $a[3], $a[1]);
        }

        echo "Selesai. Kata sandi semua akun contoh: gacha2026\n";
    }
}
