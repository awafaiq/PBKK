<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('produk_model', 'batch_model', 'pesanan_model'));
    }

    public function index()
    {
        $isi = $this->keranjang->rinci();
        $batch = $isi['batch_id'] ? $this->batch_model->cari($isi['batch_id']) : NULL;

        $this->render('toko/keranjang', array(
            'judul' => 'Keranjang',
            'isi' => $isi,
            'batch' => $batch,
            'status_batch' => Batch_model::status($batch),
        ));
    }

    public function tambah()
    {
        $this->wajib_post();
        $p = $this->produk_model->rinci((int) $this->input->post('produk_id')) OR show_404();
        $batch = $this->batch_model->cari($p->batch_id);
        $ukuran = $p->pakai_ukuran ? (string) $this->input->post('ukuran') : '';
        $qty = (int) $this->input->post('qty');
        $sisa = Produk_model::sisa($p);

        if (Batch_model::status($batch) !== 'dibuka')
        {
            $this->pesan('danger', 'PO untuk produk ini sedang tidak dibuka.');
        }
        elseif ($p->pakai_ukuran && ! in_array($ukuran, Produk_model::UKURAN, TRUE))
        {
            $this->pesan('danger', 'Pilih ukuran dulu.');
        }
        elseif ($qty < 1 || $qty > Keranjang_belanja::MAKS_QTY)
        {
            $this->pesan('danger', 'Jumlah harus 1 sampai '.Keranjang_belanja::MAKS_QTY.'.');
        }
        elseif ($sisa !== NULL && $qty > $sisa)
        {
            $this->pesan('danger', 'Kuota '.$p->nama.' tinggal '.$sisa.'.');
        }
        else
        {
            $isi = $this->keranjang->rinci();
            if ($isi['batch_id'] && $isi['batch_id'] !== (int) $p->batch_id)
            {
                $this->pesan('warning', 'Keranjang hanya boleh berisi produk dari satu batch PO.');
                redirect('keranjang');
            }
            $this->keranjang->tambah($p->id, $ukuran, $qty);
            $this->pesan('success', $p->nama.($ukuran ? ' ukuran '.$ukuran : '').' ×'.$qty.' masuk keranjang.');
            redirect('keranjang');
        }
        redirect('produk/'.$p->id);
    }

    public function ubah()
    {
        $this->wajib_post();
        foreach ((array) $this->input->post('qty') as $kunci => $qty)
        {
            $this->keranjang->ubah($kunci, $qty);
        }
        $this->pesan('success', 'Keranjang diperbarui.');
        redirect('keranjang');
    }

    public function hapus()
    {
        $this->wajib_post();
        $this->keranjang->hapus((string) $this->input->post('kunci'));
        redirect('keranjang');
    }

    public function checkout()
    {
        $this->wajib_post();
        $this->wajib_masuk('pembeli', 'keranjang');

        $isi = $this->keranjang->rinci();
        if ( ! $isi['item']) redirect('keranjang');

        $batch = $this->batch_model->cari($isi['batch_id']);
        if (Batch_model::status($batch) !== 'dibuka')
        {
            $this->pesan('danger', 'Maaf, '.$batch->nama.' sudah ditutup.');
            redirect('keranjang');
        }

        $per_produk = array();
        foreach ($isi['item'] as $it)
        {
            $per_produk[$it->produk->id] = (isset($per_produk[$it->produk->id]) ? $per_produk[$it->produk->id] : 0) + $it->qty;
        }
        foreach ($per_produk as $pid => $qty)
        {
            $p = $this->produk_model->rinci($pid);
            $sisa = Produk_model::sisa($p);
            if ($sisa !== NULL && $qty > $sisa)
            {
                $this->pesan('danger', 'Kuota '.$p->nama.' tinggal '.$sisa.'. Kurangi jumlahnya.');
                redirect('keranjang');
            }
        }

        $catatan = mb_substr(trim(strip_tags((string) $this->input->post('catatan'))), 0, 255);
        $kode = $this->pesanan_model->buat($this->saya->id, $batch->id, $isi['item'], $isi['total'], $catatan);
        if ( ! $kode)
        {
            $this->pesan('danger', 'Pesanan gagal disimpan, coba lagi.');
            redirect('keranjang');
        }

        $this->keranjang->kosongkan();
        $this->pesan('success', 'Pesanan '.$kode.' dibuat. Silakan transfer lalu unggah bukti pembayaran.');
        redirect('pesanan/detail/'.$kode);
    }
}
