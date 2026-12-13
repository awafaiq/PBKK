<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Beranda extends MY_Controller
{
    public function index()
    {
        $this->render('beranda/index', array(
            'judul_halaman' => 'Merch anime & gacha',
            'sorotan' => array(
                $this->katalog_model->by_slug('figure-penyihir-bintang'),
                $this->katalog_model->by_slug('plushie-naga-mochi'),
                $this->katalog_model->by_slug('diorama-kota-neon'),
            ),
            'event' => $this->katalog_model->event_aktif(),
            'preorder' => array_slice($this->katalog_model->preorder(), 0, 3),
            'terbaru' => $this->katalog_model->terbaru(4),
            'terlaris' => $this->katalog_model->terlaris(4),
            'langkah' => $this->katalog_model->langkah_pesan(),
            'total_produk' => count($this->katalog_model->semua()),
        ));
    }

    public function kategori($slug = NULL)
    {
        $kategori = $this->katalog_model->kategori_by_slug((string) $slug);
        if ( ! $kategori)
        {
            $this->tidak_ada();
        }

        $this->_daftar($this->katalog_model->by_kategori($kategori->slug), array(
            'judul_halaman' => $kategori->nama,
            'judul' => $kategori->nama,
            'subjudul' => $kategori->ket,
            'aktif' => $kategori->slug,
        ));
    }

    public function cari()
    {
        $q = trim((string) $this->input->get('q', TRUE));
        $produk = $this->katalog_model->cari($q);

        $this->_daftar($produk, array(
            'judul_halaman' => $q === '' ? 'Cari merch' : 'Cari "'.$q.'"',
            'judul' => $q === '' ? 'Cari merch' : 'Hasil untuk "'.$q.'"',
            'subjudul' => $q === '' ? 'Ketik nama merch, kategori, atau bahan.' : count($produk).' merch ditemukan.',
            'aktif' => NULL,
            'q' => $q,
        ));
    }

    public function preorder()
    {
        $this->_daftar($this->katalog_model->preorder(), array(
            'judul_halaman' => 'Pre-order dibuka',
            'judul' => 'Pre-order dibuka',
            'subjudul' => 'Pesan sekarang sebelum kuota atau periode PO ditutup.',
            'aktif' => 'pre-order',
        ));
    }

    private function _daftar(array $produk, array $data)
    {
        $urut = (string) $this->input->get('urut', TRUE);
        $status = (string) $this->input->get('status', TRUE);

        if (in_array($status, array('ready', 'po'), TRUE))
        {
            $produk = array_values(array_filter($produk, function ($p) use ($status) { return $p->status === $status; }));
        }
        else
        {
            $status = '';
        }

        $data['produk'] = $this->_urutkan($produk, $urut);
        $data['urut'] = $urut;
        $data['status'] = $status;
        $this->render('beranda/daftar', $data);
    }

    private function _urutkan(array $produk, $urut)
    {
        $pembanding = array(
            'termurah' => function ($a, $b) { return $a->harga_akhir - $b->harga_akhir; },
            'termahal' => function ($a, $b) { return $b->harga_akhir - $a->harga_akhir; },
            'terlaris' => function ($a, $b) { return $b->terjual - $a->terjual; },
        );
        usort($produk, isset($pembanding[$urut]) ? $pembanding[$urut] : function ($a, $b) { return strcmp($b->masuk, $a->masuk); });
        return $produk;
    }
}
