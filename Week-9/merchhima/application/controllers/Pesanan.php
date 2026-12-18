<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends MY_Controller
{
    const FOLDER_BUKTI = FCPATH.'storage/bukti/';

    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk('pembeli');
        $this->load->model('pesanan_model');
    }

    public function index()
    {
        $this->render('pesanan/index', array(
            'judul' => 'Pesanan saya',
            'daftar' => $this->pesanan_model->milik($this->saya->id),
        ));
    }

    public function detail($kode = NULL)
    {
        $o = $this->_milik_saya($kode);
        $this->render('pesanan/detail', array(
            'judul' => 'Pesanan '.$o->kode,
            'o' => $o,
            'item' => $this->pesanan_model->item($o->id),
        ));
    }

    public function unggah($kode = NULL)
    {
        $this->wajib_post();
        $o = $this->_milik_saya($kode);

        if ( ! in_array($o->status, array('belum_bayar', 'ditolak'), TRUE))
        {
            $this->pesan('warning', 'Bukti pembayaran pesanan ini sudah tidak bisa diubah.');
            redirect('pesanan/detail/'.$o->kode);
        }

        $this->load->library('upload', array(
            'upload_path' => self::FOLDER_BUKTI,
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size' => 2048,
            'encrypt_name' => TRUE,
        ));

        if ( ! $this->upload->do_upload('bukti'))
        {
            $this->pesan('danger', 'Unggah gagal: '.$this->upload->display_errors('', ''));
            redirect('pesanan/detail/'.$o->kode);
        }

        if ($o->bukti_bayar && is_file(self::FOLDER_BUKTI.$o->bukti_bayar))
        {
            unlink(self::FOLDER_BUKTI.$o->bukti_bayar);
        }

        $this->pesanan_model->ubah($o->id, array(
            'bukti_bayar' => $this->upload->data('file_name'),
            'status' => 'cek_bayar',
            'dibayar' => date('Y-m-d H:i:s'),
            'alasan_tolak' => NULL,
        ));
        $this->pesan('success', 'Bukti pembayaran terkirim. Admin akan memverifikasi dalam 1×24 jam.');
        redirect('pesanan/detail/'.$o->kode);
    }

    public function batal($kode = NULL)
    {
        $this->wajib_post();
        $o = $this->_milik_saya($kode);
        if ($o->status === 'belum_bayar')
        {
            $this->pesanan_model->ubah($o->id, array('status' => 'batal'));
            $this->pesan('success', 'Pesanan '.$o->kode.' dibatalkan.');
        }
        redirect('pesanan/detail/'.$o->kode);
    }

    public function bukti($kode = NULL)
    {
        $o = $this->_milik_saya($kode);
        $this->kirim_berkas($o->bukti_bayar ? self::FOLDER_BUKTI.basename($o->bukti_bayar) : NULL);
    }

    private function _milik_saya($kode)
    {
        $o = $this->pesanan_model->cari_kode($kode);
        if ( ! $o || (int) $o->pengguna_id !== (int) $this->saya->id)
        {
            show_404();
        }
        return $o;
    }
}
