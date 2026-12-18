<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends MY_Controller
{
    const FOLDER_BUKTI = FCPATH.'storage/bukti/';

    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('pelanggan'));
        $this->load->model(array('pesanan_model', 'pengaturan_model'));
    }

    public function index()
    {
        $this->render('pesanan/index', array(
            'judul_halaman' => 'Pesanan saya',
            'daftar' => $this->pesanan_model->milik($this->pengguna->id),
        ));
    }

    public function detail($kode = NULL)
    {
        $o = $this->_milik($kode);
        $this->render('pesanan/detail', array(
            'judul_halaman' => 'Pesanan '.$o->kode,
            'o' => $o,
            'item' => $this->pesanan_model->item($o->id),
            'riwayat' => $this->pesanan_model->riwayat($o->id),
            'atur' => $this->pengaturan_model->semua(),
        ));
    }

    public function bayar($kode = NULL)
    {
        $this->wajib_post();
        $o = $this->_milik($kode);
        if ( ! Pesanan_model::boleh('kirim_bukti', $o->status, 'pelanggan')) redirect('pesanan/detail/'.$o->kode);

        $this->load->library('upload', array(
            'upload_path' => self::FOLDER_BUKTI,
            'allowed_types' => 'jpg|jpeg|png|pdf',
            'max_size' => 2048,
            'encrypt_name' => TRUE,
        ));
        if ( ! $this->upload->do_upload('bukti'))
        {
            $this->session->set_flashdata('notif', 'Unggah gagal: '.$this->upload->display_errors('', ''));
            redirect('pesanan/detail/'.$o->kode);
        }

        if ($o->bukti_bayar && is_file(self::FOLDER_BUKTI.$o->bukti_bayar)) unlink(self::FOLDER_BUKTI.$o->bukti_bayar);
        $this->pesanan_model->pindah($o, 'kirim_bukti', $this->pengguna, 'Bukti transfer diunggah', array('bukti_bayar' => $this->upload->data('file_name')));
        $this->session->set_flashdata('notif', 'Bukti bayar terkirim. Admin akan memverifikasi.');
        redirect('pesanan/detail/'.$o->kode);
    }

    public function batal($kode = NULL)
    {
        $this->_aksi($kode, 'batal', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function terima($kode = NULL)
    {
        $this->_aksi($kode, 'terima_barang', 'Terima kasih! Pesanan selesai.');
    }

    public function bukti($kode = NULL)
    {
        $o = $this->_milik($kode);
        $this->kirim_berkas($o->bukti_bayar ? self::FOLDER_BUKTI.basename($o->bukti_bayar) : NULL);
    }

    private function _aksi($kode, $aksi, $pesan)
    {
        $this->wajib_post();
        $o = $this->_milik($kode);
        $ok = $this->pesanan_model->pindah($o, $aksi, $this->pengguna, 'Oleh pelanggan');
        $this->session->set_flashdata('notif', $ok ? $pesan : 'Aksi tidak bisa dilakukan untuk status pesanan ini.');
        redirect('pesanan/detail/'.$o->kode);
    }

    private function _milik($kode)
    {
        $o = $this->pesanan_model->cari_kode($kode);
        if ( ! $o || (int) $o->pengguna_id !== (int) $this->pengguna->id) $this->tidak_ada();
        return $o;
    }
}
