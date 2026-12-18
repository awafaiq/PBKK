<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekap extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('pesanan_model', 'batch_model'));
    }

    public function index($batch_id = NULL)
    {
        $batch = $this->_batch($batch_id);
        $this->render('admin/rekap', array(
            'judul' => 'Rekap produksi',
            'batch' => $batch,
            'opsi_batch' => $this->batch_model->pilihan('nama'),
            'rekap' => $this->pesanan_model->rekap_produksi($batch->id),
            'ambil' => $this->pesanan_model->daftar_ambil($batch->id),
            'pendapatan' => $this->pesanan_model->pendapatan_sah($batch->id),
        ));
    }

    public function csv($batch_id = NULL)
    {
        $batch = $this->_batch($batch_id);
        $rekap = $this->pesanan_model->rekap_produksi($batch->id);

        $f = fopen('php://temp', 'w+');
        fputcsv($f, array_merge(array('Produk'), Produk_model::UKURAN, array('Tanpa ukuran', 'Total')), ',', '"', '\\');
        foreach ($rekap as $r)
        {
            fputcsv($f, array_merge(array($r->nama), array_values($r->per_ukuran), array($r->pakai_ukuran ? 0 : $r->total, $r->total)), ',', '"', '\\');
        }
        rewind($f);

        $this->load->helper('download');
        force_download('rekap-produksi-'.url_title($batch->nama, '-', TRUE).'.csv', stream_get_contents($f));
    }

    private function _batch($id)
    {
        $this->load->model('produk_model');
        $batch = $id ? $this->batch_model->cari($id) : ($this->batch_model->aktif() ?: current($this->batch_model->semua()));
        if ( ! $batch) show_404();
        return $batch;
    }
}
