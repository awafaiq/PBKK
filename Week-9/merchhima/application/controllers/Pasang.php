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
        $this->load->model(array('pengguna_model', 'batch_model', 'produk_model', 'pesanan_model'));

        $sandi = 'merch2026';
        $this->pengguna_model->daftar('Admin Kestari HMTC', 'admin@merchhima.test', '081200001111', $sandi, 'admin');
        $pembeli = array(
            $this->pengguna_model->daftar('Danish Faiq', 'danish@merchhima.test', '081200002222', $sandi),
            $this->pengguna_model->daftar('Sari Wulandari', 'sari@merchhima.test', '081200003333', $sandi),
            $this->pengguna_model->daftar('Bima Prakoso', 'bima@merchhima.test', '081200004444', $sandi),
        );

        $lama = $this->batch_model->tambah(array(
            'nama' => 'PO Jaket Angkatan 2025', 'deskripsi' => 'Jaket angkatan bordir nama.',
            'dibuka' => date('Y-m-d 08:00:00', strtotime('-90 days')), 'ditutup' => date('Y-m-d 23:59:59', strtotime('-60 days')),
            'estimasi_ambil' => date('Y-m-d', strtotime('-30 days')), 'rekening' => 'BNI 0123456789 a.n. Bendahara HMTC',
        ));
        $this->produk_model->tambah(array('batch_id' => $lama, 'nama' => 'Jaket Angkatan 2025', 'jenis' => 'hoodie', 'warna' => '#374151', 'harga' => 210000, 'pakai_ukuran' => 1, 'kuota' => NULL, 'deskripsi' => 'Jaket fleece dengan bordir angkatan.'));

        $batch = $this->batch_model->tambah(array(
            'nama' => 'PO Merch Himpunan Ganjil 2026', 'deskripsi' => 'Merch resmi himpunan semester ganjil. Barang diproduksi setelah PO ditutup.',
            'dibuka' => date('Y-m-d 08:00:00', strtotime('-7 days')), 'ditutup' => date('Y-m-d 23:59:59', strtotime('+10 days')),
            'estimasi_ambil' => date('Y-m-d', strtotime('+30 days')), 'rekening' => 'BNI 0123456789 a.n. Bendahara HMTC',
        ));
        $produk = array(
            $this->produk_model->tambah(array('batch_id' => $batch, 'nama' => 'Kaos Himpunan Ganjil 2026', 'jenis' => 'kaos', 'warna' => '#1e3a8a', 'harga' => 95000, 'pakai_ukuran' => 1, 'kuota' => NULL, 'deskripsi' => 'Cotton combed 24s, sablon plastisol depan dan belakang.')),
            $this->produk_model->tambah(array('batch_id' => $batch, 'nama' => 'Hoodie Zipper HMTC', 'jenis' => 'hoodie', 'warna' => '#0f766e', 'harga' => 185000, 'pakai_ukuran' => 1, 'kuota' => 40, 'deskripsi' => 'Fleece 280 gsm dengan resleting YKK. Kuota terbatas 40 pcs.')),
            $this->produk_model->tambah(array('batch_id' => $batch, 'nama' => 'Totebag Kanvas', 'jenis' => 'totebag', 'warna' => '#b45309', 'harga' => 55000, 'pakai_ukuran' => 0, 'kuota' => NULL, 'deskripsi' => 'Kanvas tebal 12 oz, muat laptop 14 inci.')),
            $this->produk_model->tambah(array('batch_id' => $batch, 'nama' => 'Lanyard Himpunan', 'jenis' => 'lanyard', 'warna' => '#be123c', 'harga' => 25000, 'pakai_ukuran' => 0, 'kuota' => 60, 'deskripsi' => 'Lanyard printing dua sisi dengan pengait besi.')),
            $this->produk_model->tambah(array('batch_id' => $batch, 'nama' => 'Stiker Pack (8 pcs)', 'jenis' => 'stiker', 'warna' => '#7c3aed', 'harga' => 15000, 'pakai_ukuran' => 0, 'kuota' => NULL, 'deskripsi' => 'Stiker vinyl tahan air untuk laptop dan botol minum.')),
        );

        $bukti = 'contoh-bukti.png';
        file_put_contents(FCPATH.'storage/bukti/'.$bukti, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));

        $contoh = array(
            array($pembeli[0], array(array(0, 'L', 1), array(2, NULL, 1)), 'lunas'),
            array($pembeli[1], array(array(1, 'M', 1), array(3, NULL, 2)), 'cek_bayar'),
            array($pembeli[2], array(array(0, 'XL', 2), array(4, NULL, 1)), 'siap_ambil'),
            array($pembeli[1], array(array(0, 'S', 1)), 'belum_bayar'),
        );
        foreach ($contoh as $c)
        {
            $item = array();
            $total = 0;
            foreach ($c[1] as $i)
            {
                $p = $this->produk_model->cari($produk[$i[0]]);
                $item[] = (object) array('produk' => $p, 'ukuran' => $i[1], 'qty' => $i[2], 'subtotal' => $p->harga * $i[2]);
                $total += $p->harga * $i[2];
            }
            $kode = $this->pesanan_model->buat($c[0], $batch, $item, $total, '');
            $o = $this->pesanan_model->cari_kode($kode);
            $ubah = array('status' => $c[2]);
            if ($c[2] !== 'belum_bayar')
            {
                $ubah['bukti_bayar'] = $bukti;
                $ubah['dibayar'] = date('Y-m-d H:i:s', strtotime('-2 days'));
            }
            if (in_array($c[2], Pesanan_model::SAH, TRUE)) $ubah['diverifikasi'] = date('Y-m-d H:i:s', strtotime('-1 day'));
            $this->pesanan_model->ubah($o->id, $ubah);
        }

        echo "MerchHima siap: 2 batch PO, ".(count($produk) + 1)." produk, 4 pesanan contoh.\n";
        echo "Akun: admin@merchhima.test, danish@merchhima.test, sari@merchhima.test, bima@merchhima.test (sandi: $sandi)\n";
    }
}
