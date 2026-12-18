<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('pelanggan'));
        $this->load->model(array('alamat_model', 'pesanan_model', 'pengaturan_model'));
    }

    public function index()
    {
        $keranjang = (array) $this->session->userdata('keranjang');
        if ( ! $keranjang) redirect('keranjang');

        $alamat = $this->alamat_model->milik($this->pengguna->id);
        if ( ! $alamat)
        {
            $this->session->set_flashdata('notif', 'Tambahkan alamat pengiriman dulu.');
            redirect('akun/alamat/tambah?lanjut=checkout');
        }

        $baris = array();
        $subtotal = 0;
        foreach ($keranjang as $slug => $qty)
        {
            $p = $this->katalog_model->by_slug($slug);
            if ( ! $p) continue;
            $baris[] = (object) array('p' => $p, 'qty' => $qty, 'subtotal' => $p->harga_akhir * $qty);
            $subtotal += $p->harga_akhir * $qty;
        }
        $ongkir = $this->pengaturan_model->ongkir($subtotal);

        $this->render('checkout/index', array(
            'judul_halaman' => 'Checkout',
            'baris' => $baris,
            'alamat' => $alamat,
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'atur' => $this->pengaturan_model->semua(),
        ));
    }

    public function buat()
    {
        $this->wajib_post();
        $keranjang = (array) $this->session->userdata('keranjang');
        $alamat = $this->alamat_model->cari_milik($this->input->post('alamat_id'), $this->pengguna->id);

        if ( ! $keranjang || ! $alamat)
        {
            $this->session->set_flashdata('notif', 'Pilih alamat pengiriman dulu.');
            redirect('checkout');
        }

        $catatan = mb_substr(trim(strip_tags((string) $this->input->post('catatan'))), 0, 255);
        list($berhasil, $hasil) = $this->pesanan_model->buat($this->pengguna, $alamat, $keranjang, $catatan);

        if ( ! $berhasil)
        {
            $this->session->set_flashdata('notif', $hasil);
            redirect('keranjang');
        }

        $this->session->unset_userdata('keranjang');
        $this->session->set_flashdata('notif', 'Pesanan '.$hasil.' dibuat. Silakan transfer lalu unggah bukti bayar.');
        redirect('pesanan/detail/'.$hasil);
    }
}
