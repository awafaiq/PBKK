<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog_model extends CI_Model
{
    private $kategori = array(
        'figure' => array('nama' => 'Figure', 'ket' => 'Figure skala, chibi, dan blind box mini.'),
        'akrilik' => array('nama' => 'Akrilik Stand', 'ket' => 'Standee akrilik dan diorama untuk meja kerja.'),
        'gantungan' => array('nama' => 'Gantungan & Strap', 'ket' => 'Gantungan kunci, rubber strap, dan charm tas.'),
        'boneka' => array('nama' => 'Plushie', 'ket' => 'Boneka empuk untuk teman begadang.'),
        'kertas' => array('nama' => 'Poster & Artbook', 'ket' => 'Poster, artbook, dan kartu koleksi.'),
        'pin' => array('nama' => 'Pin & Badge', 'ket' => 'Pin kaleng dan badge untuk tas ita.'),
    );

    private $produk = array(
        array('slug' => 'figure-penyihir-bintang', 'nama' => 'Figure Chibi Penyihir Bintang', 'kategori' => 'figure', 'harga' => 285000, 'stok' => 40, 'terjual' => 118, 'masuk' => '2026-12-08', 'bahan' => 'PVC & ABS', 'ukuran' => '10 cm', 'status' => 'po', 'tutup_po' => '2026-12-27', 'rilis' => 'Maret 2027', 'warna' => '#7c3aed', 'deskripsi' => 'Figure chibi penyihir dengan tongkat bintang dan jubah bertabur galaksi. Dilengkapi tiga ekspresi wajah yang bisa ditukar dan base transparan.'),
        array('slug' => 'figure-ksatria-senja', 'nama' => 'Figure Skala 1/7 Ksatria Senja', 'kategori' => 'figure', 'harga' => 1450000, 'stok' => 15, 'terjual' => 37, 'masuk' => '2026-11-20', 'bahan' => 'PVC & ABS', 'ukuran' => '24 cm', 'status' => 'po', 'tutup_po' => '2027-01-10', 'rilis' => 'Mei 2027', 'warna' => '#ea580c', 'deskripsi' => 'Ksatria berzirah jingga dalam pose menghunus pedang dengan efek kain jubah tertiup angin. Detail cat gradasi pada zirah dan base berbentuk reruntuhan kastil.'),
        array('slug' => 'mini-kucing-ramen', 'nama' => 'Blind Box Kucing Penjual Ramen', 'kategori' => 'figure', 'harga' => 65000, 'stok' => 60, 'terjual' => 402, 'masuk' => '2026-10-02', 'bahan' => 'PVC', 'ukuran' => '6 cm', 'status' => 'ready', 'warna' => '#f59e0b', 'deskripsi' => 'Satu kotak berisi satu dari enam figur kucing yang sedang meracik ramen. Isi acak, cocok untuk ditukar dengan teman sesama kolektor.'),
        array('slug' => 'akrilik-duo-pilot', 'nama' => 'Akrilik Stand Duo Pilot Mecha', 'kategori' => 'akrilik', 'harga' => 75000, 'stok' => 35, 'terjual' => 211, 'masuk' => '2026-11-14', 'bahan' => 'Akrilik 5 mm', 'ukuran' => '15 cm', 'status' => 'ready', 'warna' => '#2563eb', 'deskripsi' => 'Dua pilot muda berdiri di depan kokpit mecha. Cetak dua sisi dengan lapisan hologram pada bagian langit.'),
        array('slug' => 'akrilik-barista-senja', 'nama' => 'Akrilik Stand Barista Kafe Senja', 'kategori' => 'akrilik', 'harga' => 70000, 'stok' => 22, 'terjual' => 96, 'masuk' => '2026-12-05', 'bahan' => 'Akrilik 5 mm', 'ukuran' => '13 cm', 'status' => 'ready', 'warna' => '#b45309', 'deskripsi' => 'Barista ramah dengan celemek cokelat menuangkan latte art. Base berbentuk meja kafe lengkap dengan cangkir kecil.'),
        array('slug' => 'diorama-kota-neon', 'nama' => 'Diorama Akrilik Kota Neon', 'kategori' => 'akrilik', 'harga' => 120000, 'stok' => 18, 'terjual' => 64, 'masuk' => '2026-12-10', 'bahan' => 'Akrilik 3 lapis', 'ukuran' => '18 × 12 cm', 'status' => 'ready', 'warna' => '#db2777', 'deskripsi' => 'Diorama tiga lapis berisi jalanan kota malam dengan papan neon. Lapisan depan dan belakang bisa digeser untuk efek kedalaman.'),
        array('slug' => 'gantungan-slime-pelangi', 'nama' => 'Gantungan Kunci Slime Pelangi', 'kategori' => 'gantungan', 'harga' => 35000, 'stok' => 80, 'terjual' => 530, 'masuk' => '2026-09-18', 'bahan' => 'Akrilik + glitter', 'ukuran' => '5 cm', 'status' => 'ready', 'warna' => '#10b981', 'deskripsi' => 'Slime tersenyum dengan isian glitter cair yang bergerak saat digoyang. Ring besi anti karat.'),
        array('slug' => 'strap-pedang-legenda', 'nama' => 'Rubber Strap Pedang Legenda', 'kategori' => 'gantungan', 'harga' => 30000, 'stok' => 55, 'terjual' => 287, 'masuk' => '2026-10-25', 'bahan' => 'Karet PVC', 'ukuran' => '7 cm', 'status' => 'ready', 'warna' => '#0891b2', 'deskripsi' => 'Strap karet berbentuk pedang bercahaya dengan tali lanyard pendek. Lentur dan tidak mudah patah.'),
        array('slug' => 'plushie-naga-mochi', 'nama' => 'Plushie Naga Mochi', 'kategori' => 'boneka', 'harga' => 150000, 'stok' => 25, 'terjual' => 173, 'masuk' => '2026-11-28', 'bahan' => 'Kain minky', 'ukuran' => '25 cm', 'status' => 'ready', 'warna' => '#16a34a', 'deskripsi' => 'Naga bulat selembut mochi dengan sayap kecil yang empuk. Isian dakron, aman dicuci tangan.'),
        array('slug' => 'plushie-kelinci-bulan', 'nama' => 'Plushie Kelinci Bulan 30 cm', 'kategori' => 'boneka', 'harga' => 189000, 'stok' => 30, 'terjual' => 52, 'masuk' => '2026-12-11', 'bahan' => 'Kain velboa', 'ukuran' => '30 cm', 'status' => 'po', 'tutup_po' => '2027-01-05', 'rilis' => 'Februari 2027', 'warna' => '#6366f1', 'deskripsi' => 'Kelinci berjubah malam dengan bordiran bulan sabit di dahi. Telinga berisi kawat lentur sehingga bisa dibentuk.'),
        array('slug' => 'poster-langit-festival', 'nama' => 'Poster A3 Langit Festival', 'kategori' => 'kertas', 'harga' => 45000, 'stok' => 70, 'terjual' => 145, 'masuk' => '2026-10-10', 'bahan' => 'Art paper 260 gsm', 'ukuran' => 'A3', 'status' => 'ready', 'warna' => '#0ea5e9', 'deskripsi' => 'Ilustrasi festival lentera di langit sore. Dikirim dalam tabung karton agar tidak terlipat.'),
        array('slug' => 'artbook-sketsa-vol1', 'nama' => 'Artbook Sketsa Karakter Vol. 1', 'kategori' => 'kertas', 'harga' => 210000, 'stok' => 20, 'terjual' => 41, 'masuk' => '2026-11-05', 'bahan' => 'Hardcover', 'ukuran' => 'A4, 96 halaman', 'status' => 'ready', 'warna' => '#64748b', 'deskripsi' => 'Kumpulan sketsa desain karakter beserta catatan proses dari ilustrator lokal. Termasuk halaman lipat panorama.'),
        array('slug' => 'kartu-holo-acak', 'nama' => 'Kartu Koleksi Holo Acak (5 lembar)', 'kategori' => 'kertas', 'harga' => 25000, 'stok' => 120, 'terjual' => 690, 'masuk' => '2026-12-01', 'bahan' => 'Kartu holografik', 'ukuran' => '6 × 9 cm', 'status' => 'ready', 'warna' => '#a855f7', 'deskripsi' => 'Satu pak berisi lima kartu acak dari 30 desain, dengan peluang mendapatkan kartu langka berlapis emas.'),
        array('slug' => 'set-pin-elemen', 'nama' => 'Set Pin Kaleng Elemen (6 pcs)', 'kategori' => 'pin', 'harga' => 55000, 'stok' => 45, 'terjual' => 233, 'masuk' => '2026-11-22', 'bahan' => 'Kaleng doff', 'ukuran' => '5,8 cm', 'status' => 'ready', 'warna' => '#dc2626', 'deskripsi' => 'Enam pin bertema elemen api, air, angin, tanah, cahaya, dan bayangan. Cocok untuk menghias tas ita.'),
    );

    private $event = array(
        'judul' => 'Festival Akrilik Akhir Tahun',
        'ket' => 'Semua akrilik stand dan diorama diskon 20%.',
        'kategori' => 'akrilik',
        'persen' => 20,
        'mulai' => '2026-12-01 00:00:00',
        'selesai' => '2026-12-31 23:59:59',
    );

    public function kategori()
    {
        $hasil = array();
        foreach ($this->kategori as $slug => $k)
        {
            $k['slug'] = $slug;
            $k['jumlah'] = count($this->by_kategori($slug));
            $hasil[] = (object) $k;
        }
        return $hasil;
    }

    public function kategori_by_slug($slug)
    {
        return isset($this->kategori[$slug]) ? (object) ($this->kategori[$slug] + array('slug' => $slug)) : NULL;
    }

    public function semua()
    {
        return array_map(array($this, '_lengkapi'), $this->produk);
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
        $e->kategori_nama = $this->kategori[$e->kategori]['nama'];
        $e->produk = $this->by_kategori($e->kategori);
        return $e;
    }

    public function info_toko()
    {
        return (object) array(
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

    private function _lengkapi(array $p)
    {
        $p = (object) $p;
        $p->kategori_nama = $this->kategori[$p->kategori]['nama'];
        $p->diskon = ($p->kategori === $this->event['kategori'] && $this->_event_berlaku()) ? $this->event['persen'] : 0;
        $p->harga_akhir = (int) round($p->harga * (100 - $p->diskon) / 100, -2);
        $p->baru = strtotime($p->masuk) >= strtotime('-14 days');
        $p->is_po = $p->status === 'po';
        $p->po_buka = $p->is_po && sisa_hari($p->tutup_po.' 23:59:59') > 0;
        $p->bisa_dibeli = $p->is_po ? $p->po_buka : $p->stok > 0;
        return $p;
    }
}
