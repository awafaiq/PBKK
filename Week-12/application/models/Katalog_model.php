<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog_model extends CI_Model
{
    private $event = array(
        'judul' => 'Festival Akrilik Akhir Tahun',
        'ket' => 'Semua akrilik stand dan diorama diskon 20%.',
        'kategori' => 'akrilik',
        'persen' => 20,
        'mulai' => '2026-12-01 00:00:00',
        'selesai' => '2026-12-31 23:59:59',
    );

    private $cache = NULL;

    public function kategori()
    {
        return $this->db->select("k.slug, k.nama, k.ket, (SELECT COUNT(*) FROM produk p WHERE p.kategori_id = k.id AND p.aktif = 1) AS jumlah", FALSE)
            ->from('kategori k')->where('k.aktif', 1)->order_by('k.id', 'ASC')->get()->result();
    }

    public function kategori_by_slug($slug)
    {
        return $this->db->select('slug, nama, ket')->get_where('kategori', array('slug' => (string) $slug, 'aktif' => 1))->row();
    }

    public function semua()
    {
        if ($this->cache === NULL)
        {
            $baris = $this->db->select('p.*, k.slug AS kategori, k.nama AS kategori_nama')
                ->from('produk p')->join('kategori k', 'k.id = p.kategori_id')
                ->where('p.aktif', 1)->where('k.aktif', 1)
                ->order_by('p.id', 'ASC')->get()->result();
            $this->cache = array_map(array($this, '_lengkapi'), $baris);
        }
        return $this->cache;
    }

    public function by_id($id)
    {
        foreach ($this->semua() as $p)
        {
            if ((int) $p->id === (int) $id) return $p;
        }
        return NULL;
    }

    public function lupakan()
    {
        $this->cache = NULL;
    }

    public function by_slug($slug)
    {
        foreach ($this->semua() as $p)
        {
            if ($p->slug === $slug) return $p;
        }
        return NULL;
    }

    public function by_kategori($slug)
    {
        return array_values(array_filter($this->semua(), function ($p) use ($slug) {
            return $p->kategori === $slug;
        }));
    }

    public function terbaru($limit = 4)
    {
        $data = $this->semua();
        usort($data, function ($a, $b) { return strcmp($b->masuk, $a->masuk); });
        return array_slice($data, 0, $limit);
    }

    public function terlaris($limit = 4)
    {
        $data = $this->semua();
        usort($data, function ($a, $b) { return $b->terjual - $a->terjual; });
        return array_slice($data, 0, $limit);
    }

    public function preorder()
    {
        $data = array_values(array_filter($this->semua(), function ($p) { return $p->po_buka; }));
        usort($data, function ($a, $b) { return strcmp($a->tutup_po, $b->tutup_po); });
        return $data;
    }

    public function cari($kata)
    {
        $kata = mb_strtolower(trim($kata));
        if ($kata === '') return array();
        return array_values(array_filter($this->semua(), function ($p) use ($kata) {
            return mb_strpos(mb_strtolower($p->nama.' '.$p->kategori_nama.' '.$p->bahan.' '.$p->deskripsi), $kata) !== FALSE;
        }));
    }

    public function serupa($produk, $limit = 4)
    {
        $lain = array_filter($this->by_kategori($produk->kategori), function ($p) use ($produk) {
            return $p->slug !== $produk->slug;
        });
        return array_slice(array_values($lain), 0, $limit);
    }

    public function event_aktif()
    {
        if ( ! $this->_event_berlaku()) return NULL;
        $e = (object) $this->event;
        $k = $this->kategori_by_slug($e->kategori);
        if ( ! $k) return NULL;
        $e->kategori_nama = $k->nama;
        $e->produk = $this->by_kategori($e->kategori);
        return $e;
    }

    public function info_toko()
    {
        $this->load->model('pengaturan_model');
        $atur = $this->pengaturan_model->semua();
        return (object) array(
            'ongkir' => (int) $atur['ongkir_flat'],
            'gratis_ongkir' => (int) $atur['gratis_ongkir_min'],
            'rekening' => $atur['rekening'],
            'nama' => 'ShopEase',
            'slogan' => 'Merch anime & gacha, tanpa harus nunggu event.',
            'kota' => 'Surabaya, Jawa Timur',
            'wa' => '0812-3456-7890',
            'email' => 'halo@shopease.test',
            'jam' => 'Senin–Sabtu, 09.00–21.00 WIB',
            'kurir' => array('JNE', 'J&T Express', 'SiCepat', 'AnterAja'),
            'bank' => array('BCA', 'BNI', 'Mandiri', 'QRIS'),
        );
    }

    public function langkah_pesan()
    {
        return array(
            (object) array('judul' => 'Pilih merch', 'isi' => 'Jelajahi kategori atau cari langsung, lalu masukkan ke keranjang.'),
            (object) array('judul' => 'Cek keranjang', 'isi' => 'Atur jumlah. Barang ready dan pre-order bisa dipesan sekaligus.'),
            (object) array('judul' => 'Bayar', 'isi' => 'Transfer bank atau QRIS sesuai total, lalu konfirmasi pembayaran.'),
            (object) array('judul' => 'Dikemas', 'isi' => 'Barang ready dikemas dengan bubble wrap dan kardus tebal dalam 1×24 jam.'),
            (object) array('judul' => 'Sampai', 'isi' => 'Nomor resi dikirim lewat email. Barang pre-order dikirim setelah rilis.'),
        );
    }

    public function faq()
    {
        return array(
            (object) array('t' => 'Apa bedanya ready stock dan pre-order?', 'j' => 'Ready stock dikirim 1×24 jam setelah pembayaran. Pre-order dipesan sekarang dan dikirim setelah barang rilis sesuai estimasi di halaman produk.'),
            (object) array('t' => 'Kapan pre-order ditutup?', 'j' => 'Setiap produk pre-order punya tanggal tutup sendiri. Setelah tanggal itu tombol pemesanan berganti menjadi "PO ditutup".'),
            (object) array('t' => 'Apakah barangnya original?', 'j' => 'Semua merch dibuat oleh ilustrator dan produsen lokal yang bekerja sama dengan ShopEase.'),
            (object) array('t' => 'Bisa retur kalau rusak?', 'j' => 'Bisa. Kirim video unboxing maksimal 2×24 jam setelah barang diterima.'),
            (object) array('t' => 'Berapa maksimal pembelian?', 'j' => 'Maksimal 5 pcs per produk agar semua kolektor kebagian.'),
        );
    }

    private function _event_berlaku()
    {
        $now = date('Y-m-d H:i:s');
        return $now >= $this->event['mulai'] && $now <= $this->event['selesai'];
    }

    private function _lengkapi($p)
    {
        $p->harga = (int) $p->harga;
        $p->stok = (int) $p->stok;
        $p->terjual = (int) $p->terjual;
        $p->diskon = ($p->kategori === $this->event['kategori'] && $this->_event_berlaku()) ? $this->event['persen'] : 0;
        $p->harga_akhir = (int) round($p->harga * (100 - $p->diskon) / 100, -2);
        $p->baru = strtotime($p->masuk) >= strtotime('-14 days');
        $p->is_po = $p->status === 'po';
        $p->po_buka = $p->is_po && sisa_hari($p->tutup_po.' 23:59:59') > 0;
        $p->bisa_dibeli = $p->stok > 0 && ( ! $p->is_po || $p->po_buka);
        return $p;
    }
}
