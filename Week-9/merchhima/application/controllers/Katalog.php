<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('batch_model', 'produk_model'));
    }

    public function index()
    {
        $batch = $this->batch_model->aktif();
        $this->render('toko/katalog', array(
            'judul' => $batch ? $batch->nama : 'Belum ada PO',
            'batch' => $batch,
            'produk' => $batch ? $this->produk_model->milik_batch($batch->id) : array(),
        ));
    }

    public function produk($id = NULL)
    {
        $p = $this->produk_model->rinci($id) OR show_404();
        $batch = $this->batch_model->cari($p->batch_id);

        $this->render('toko/produk', array(
            'judul' => $p->nama,
            'p' => $p,
            'batch' => $batch,
            'status_batch' => Batch_model::status($batch),
            'sisa' => Produk_model::sisa($p),
        ));
    }
}
