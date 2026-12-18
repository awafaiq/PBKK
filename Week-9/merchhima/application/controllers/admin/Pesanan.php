<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends Admin_Controller
{
    const FOLDER_BUKTI = FCPATH.'storage/bukti/';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('pesanan_model', 'batch_model'));
    }

    public function index()
    {
        $status = (string) $this->input->get('status', TRUE);
        $batch = (int) $this->input->get('batch');

        $this->render('admin/pesanan/index', array(
            'judul' => 'Pesanan',
            'daftar' => $this->pesanan_model->daftar_admin($status, $batch),
            'per_status' => $this->pesanan_model->per_status(),
            'opsi_batch' => $this->batch_model->pilihan('nama'),
            'f_status' => $status,
            'f_batch' => $batch,
        ));
    }

    public function detail($kode = NULL)
    {
        $o = $this->pesanan_model->cari_kode($kode) OR show_404();
        $this->render('admin/pesanan/detail', array(
            'judul' => 'Pesanan '.$o->kode,
            'o' => $o,
            'item' => $this->pesanan_model->item($o->id),
        ));
    }

    public function ubah_status($kode = NULL)
    {
        $this->wajib_post();
        $o = $this->pesanan_model->cari_kode($kode) OR show_404();
        $aksi = (string) $this->input->post('aksi');

        if ( ! isset(Pesanan_model::TRANSISI[$aksi]) || Pesanan_model::TRANSISI[$aksi][0] !== $o->status)
        {
            $this->pesan('danger', 'Aksi tidak valid untuk status pesanan saat ini.');
            redirect('admin/pesanan/detail/'.$o->kode);
        }

        $data = array('status' => Pesanan_model::TRANSISI[$aksi][1]);
        if ($aksi === 'verifikasi')
        {
            $data['diverifikasi'] = date('Y-m-d H:i:s');
        }
        if ($aksi === 'tolak')
        {
            $alasan = trim(strip_tags((string) $this->input->post('alasan_tolak')));
            if ($alasan === '')
            {
                $this->pesan('danger', 'Isi alasan penolakan agar pembeli tahu apa yang perlu diperbaiki.');
                redirect('admin/pesanan/detail/'.$o->kode);
            }
            $data['alasan_tolak'] = mb_substr($alasan, 0, 255);
        }

        $this->pesanan_model->ubah($o->id, $data);
        $this->pesan('success', 'Status '.$o->kode.' sekarang: '.Pesanan_model::STATUS[$data['status']][0].'.');
        redirect('admin/pesanan/detail/'.$o->kode);
    }

    public function bukti($kode = NULL)
    {
        $o = $this->pesanan_model->cari_kode($kode) OR show_404();
        $this->kirim_berkas($o->bukti_bayar ? self::FOLDER_BUKTI.basename($o->bukti_bayar) : NULL);
    }
}
