<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang extends MY_Controller
{
    const MAKS_PER_PRODUK = 5;

    public function index()
    {
        $baris = array();
        $total = 0;
        $hemat = 0;
        $ada_po = FALSE;

        foreach ($this->_isi() as $slug => $qty)
        {
            $p = $this->katalog_model->by_slug($slug);
            if ( ! $p) continue;

            $baris[] = (object) array('p' => $p, 'qty' => $qty, 'subtotal' => $p->harga_akhir * $qty);
            $total += $p->harga_akhir * $qty;
            $hemat += ($p->harga - $p->harga_akhir) * $qty;
            $ada_po = $ada_po || $p->is_po;
        }

        $this->render('keranjang/index', array(
            'judul_halaman' => 'Keranjang',
            'baris' => $baris,
            'total' => $total,
            'hemat' => $hemat,
            'ada_po' => $ada_po,
            'maks' => self::MAKS_PER_PRODUK,
        ));
    }

    public function tambah()
    {
        $this->_wajib_post();
        $p = $this->_produk_dari_form();

        if ( ! $p->bisa_dibeli)
        {
            $this->session->set_flashdata('notif', $p->is_po ? 'Pre-order '.$p->nama.' sudah ditutup.' : $p->nama.' sedang habis.');
            redirect('produk/'.$p->slug);
        }

        $isi = $this->_isi();
        $sekarang = isset($isi[$p->slug]) ? $isi[$p->slug] : 0;
        $isi[$p->slug] = min(self::MAKS_PER_PRODUK, $p->stok, $sekarang + max(1, (int) $this->input->post('qty')));
        $this->session->set_userdata('keranjang', $isi);

        $pesan = $p->nama.' masuk keranjang ('.$isi[$p->slug].' pcs).';
        if ($isi[$p->slug] === $sekarang)
        {
            $pesan = 'Jumlah '.$p->nama.' sudah maksimal ('.$isi[$p->slug].' pcs).';
        }
        $this->session->set_flashdata('notif', $pesan);

        $kembali = $this->input->post('kembali');
        redirect($kembali !== NULL && $this->_aman($kembali) ? $kembali : 'keranjang');
    }

    public function ubah()
    {
        $this->_wajib_post();
        $p = $this->_produk_dari_form();
        $isi = $this->_isi();
        $qty = (int) $this->input->post('qty');

        if ($qty <= 0)
        {
            unset($isi[$p->slug]);
        }
        elseif (isset($isi[$p->slug]))
        {
            $isi[$p->slug] = min(self::MAKS_PER_PRODUK, $p->stok, $qty);
        }

        $this->session->set_userdata('keranjang', $isi);
        redirect('keranjang');
    }

    public function hapus()
    {
        $this->_wajib_post();
        $isi = $this->_isi();
        unset($isi[(string) $this->input->post('slug')]);
        $this->session->set_userdata('keranjang', $isi);
        redirect('keranjang');
    }

    public function kosongkan()
    {
        $this->_wajib_post();
        $this->session->unset_userdata('keranjang');
        redirect('keranjang');
    }

    private function _isi()
    {
        return (array) $this->session->userdata('keranjang');
    }

    private function _produk_dari_form()
    {
        $p = $this->katalog_model->by_slug((string) $this->input->post('slug', TRUE));
        if ( ! $p)
        {
            $this->tidak_ada();
        }
        return $p;
    }

    private function _aman($uri)
    {
        return $uri === '' || preg_match('#^[a-z0-9\-/]+$#i', (string) $uri) === 1;
    }

    private function _wajib_post()
    {
        if ($this->input->method() !== 'post')
        {
            show_error('Metode tidak diizinkan.', 405);
        }
    }
}
