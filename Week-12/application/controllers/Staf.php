<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staf extends MY_Controller
{
    const BATAS_STOK = 25;

    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('staf', 'admin'));
        $this->load->model('pesanan_model');
    }

    public function index()
    {
        $menipis = array_values(array_filter($this->katalog_model->semua(), function ($p) {
            return ! $p->is_po && $p->stok <= self::BATAS_STOK;
        }));
        usort($menipis, function ($a, $b) { return $a->stok - $b->stok; });

        $this->render('staf/index', array(
            'judul_halaman' => 'Dasbor staf',
            'menipis' => $menipis,
            'batas_stok' => self::BATAS_STOK,
            'preorder' => $this->katalog_model->preorder(),
            'pelanggan_baru' => $this->pengguna_model->terbaru('pelanggan', 5),
            'per_status' => $this->pesanan_model->per_status(),
        ));
    }
}
