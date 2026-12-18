<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang_belanja
{
    const KUNCI = 'keranjang';
    const MAKS_QTY = 10;

    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    public function isi()
    {
        return (array) $this->CI->session->userdata(self::KUNCI);
    }

    public function tambah($produk_id, $ukuran, $qty)
    {
        $isi = $this->isi();
        $kunci = (int) $produk_id.'|'.(string) $ukuran;
        $isi[$kunci] = min(self::MAKS_QTY, (isset($isi[$kunci]) ? $isi[$kunci] : 0) + max(1, (int) $qty));
        $this->CI->session->set_userdata(self::KUNCI, $isi);
    }

    public function ubah($kunci, $qty)
    {
        $isi = $this->isi();
        if ( ! isset($isi[$kunci])) return;

        $qty = (int) $qty;
        if ($qty <= 0) unset($isi[$kunci]);
        else $isi[$kunci] = min(self::MAKS_QTY, $qty);
        $this->CI->session->set_userdata(self::KUNCI, $isi);
    }

    public function hapus($kunci)
    {
        $this->ubah($kunci, 0);
    }

    public function kosongkan()
    {
        $this->CI->session->unset_userdata(self::KUNCI);
    }

    public function jumlah()
    {
        return array_sum($this->isi());
    }

    public function rinci()
    {
        $this->CI->load->model('produk_model');
        $item = array();
        $total = 0;
        $batch_id = NULL;

        foreach ($this->isi() as $kunci => $qty)
        {
            list($produk_id, $ukuran) = explode('|', $kunci);
            $p = $this->CI->produk_model->cari((int) $produk_id);
            if ( ! $p)
            {
                $this->hapus($kunci);
                continue;
            }
            $item[] = (object) array(
                'kunci' => $kunci,
                'produk' => $p,
                'ukuran' => $ukuran !== '' ? $ukuran : NULL,
                'qty' => $qty,
                'subtotal' => $p->harga * $qty,
            );
            $total += $p->harga * $qty;
            $batch_id = $batch_id ?: (int) $p->batch_id;
        }

        return array('item' => $item, 'total' => $total, 'batch_id' => $batch_id);
    }
}
