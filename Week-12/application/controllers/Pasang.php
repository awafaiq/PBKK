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
        $this->db->query('PRAGMA foreign_keys = ON');
        echo "Tabel berhasil dibuat.\n";

        $data = require FCPATH.'database/data_awal.php';
        $id_kategori = array();
        foreach ($data['kategori'] as $slug => $k)
        {
            $this->db->insert('kategori', array('slug' => $slug, 'nama' => $k['nama'], 'ket' => $k['ket'], 'aktif' => 1));
            $id_kategori[$slug] = $this->db->insert_id();
        }
        foreach ($data['produk'] as $p)
        {
            $this->db->insert('produk', array(
                'kategori_id' => $id_kategori[$p['kategori']],
                'slug' => $p['slug'], 'nama' => $p['nama'], 'harga' => $p['harga'], 'stok' => $p['stok'],
                'terjual' => $p['terjual'], 'masuk' => $p['masuk'], 'bahan' => $p['bahan'], 'ukuran' => $p['ukuran'],
                'status' => $p['status'], 'tutup_po' => isset($p['tutup_po']) ? $p['tutup_po'] : NULL,
                'rilis' => isset($p['rilis']) ? $p['rilis'] : NULL, 'warna' => $p['warna'], 'deskripsi' => $p['deskripsi'], 'aktif' => 1,
            ));
        }
        echo '  '.count($data['kategori']).' kategori, '.count($data['produk'])." produk dipindahkan dari array Week 10.\n";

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

        $this->load->model(array('alamat_model', 'pesanan_model'));
        $danish = $this->pengguna_model->cari_email('danish@shopease.test');
        $sari = $this->pengguna_model->cari_email('sari@shopease.test');
        $admin = $this->pengguna_model->cari_email('admin@shopease.test');
        $staf = $this->pengguna_model->cari_email('staf@shopease.test');
        $this->alamat_model->tambah($danish->id, array('label' => 'Kos', 'penerima' => 'Danish Faiq', 'hp' => '081200000003', 'alamat' => 'Jl. Teknik Kimia No. 12, Keputih, Sukolilo', 'kota' => 'Surabaya', 'kode_pos' => '60111'));
        $this->alamat_model->tambah($danish->id, array('label' => 'Rumah', 'penerima' => 'Danish Faiq', 'hp' => '081200000003', 'alamat' => 'Jl. Merdeka No. 5, Kauman', 'kota' => 'Malang', 'kode_pos' => '65119'));
        $alamat_sari = $this->alamat_model->tambah($sari->id, array('label' => 'Rumah', 'penerima' => 'Sari Kolektor', 'hp' => '081200000004', 'alamat' => 'Jl. Diponegoro No. 20, Darmo', 'kota' => 'Surabaya', 'kode_pos' => '60241'));

        foreach (array('storage/bukti', 'uploads/produk') as $folder)
        {
            is_dir(FCPATH.$folder) OR mkdir(FCPATH.$folder, 0775, TRUE);
        }
        copy(FCPATH.'database/contoh-bukti.png', FCPATH.'storage/bukti/contoh-bukti.png');
        $contoh = array(
            array($sari, array('kartu-holo-acak' => 3, 'set-pin-elemen' => 1), array('kirim_bukti' => $sari, 'terima_bayar' => $admin, 'kirim' => $staf)),
            array($sari, array('plushie-naga-mochi' => 1), array('kirim_bukti' => $sari)),
            array($danish, array('akrilik-duo-pilot' => 2), array('kirim_bukti' => $danish, 'terima_bayar' => $admin)),
        );
        $alamat_danish = $this->alamat_model->utama($danish->id);
        foreach ($contoh as $c)
        {
            $alamat = $c[0]->id === $danish->id ? $alamat_danish : $this->alamat_model->cari_milik($alamat_sari, $sari->id);
            list(, $kode) = $this->pesanan_model->buat($c[0], $alamat, $c[1], '');
            foreach ($c[2] as $aksi => $oleh)
            {
                $o = $this->pesanan_model->cari_kode($kode);
                $tambahan = $aksi === 'kirim' ? array('kurir' => 'JNE', 'resi' => 'JNE0012345678') : ($aksi === 'kirim_bukti' ? array('bukti_bayar' => 'contoh-bukti.png') : array());
                $this->pesanan_model->pindah($o, $aksi, $oleh, $aksi === 'kirim' ? 'JNE JNE0012345678' : '', $tambahan);
            }
        }
        echo "  2 alamat Danish, 3 pesanan contoh.\n";
        echo "Selesai. Kata sandi semua akun contoh: gacha2026\n";
    }
}
