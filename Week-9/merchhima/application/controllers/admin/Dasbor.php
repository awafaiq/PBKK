<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dasbor extends Admin_Controller
{
    public function index()
    {
        $this->load->model(array('pesanan_model', 'batch_model', 'produk_model'));
        $batch = $this->batch_model->aktif();

        $this->render('admin/dasbor', array(
            'judul' => 'Dasbor',
            'per_status' => $this->pesanan_model->per_status(),
            'pendapatan' => $this->pesanan_model->pendapatan_sah(),
            'batch' => $batch,
            'produk' => $batch ? $this->produk_model->milik_batch($batch->id) : array(),
            'perlu_cek' => $this->pesanan_model->daftar_admin('cek_bayar'),
        ));
    }
}
