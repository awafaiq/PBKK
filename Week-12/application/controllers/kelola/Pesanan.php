<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan extends MY_Controller
{
    const FOLDER_BUKTI = FCPATH.'storage/bukti/';
    const ANTREAN_STAF = array('diproses', 'dikirim', 'selesai');

    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('staf', 'admin'));
        $this->load->model('pesanan_model');
    }

    public function index()
    {
        $boleh = $this->_status_terlihat();
        $status = (string) $this->input->get('status', TRUE);
        $filter = in_array($status, $boleh, TRUE) ? array($status) : $boleh;
        $hitung = array_intersect_key($this->pesanan_model->per_status(), array_flip($boleh));

        $this->render('kelola/pesanan/index', array(
            'judul_halaman' => $this->pengguna->peran === 'staf' ? 'Antrean gudang' : 'Kelola pesanan',
            'daftar' => $this->pesanan_model->daftar($filter),
            'hitung' => $hitung,
            'f_status' => in_array($status, $boleh, TRUE) ? $status : '',
        ));
    }

    public function detail($kode = NULL)
    {
        $o = $this->_cari($kode);
        $this->render('kelola/pesanan/detail', array(
            'judul_halaman' => 'Pesanan '.$o->kode,
            'o' => $o,
            'item' => $this->pesanan_model->item($o->id),
            'riwayat' => $this->pesanan_model->riwayat($o->id),
            'aksi' => Pesanan_model::aksi_untuk($o->status, $this->pengguna->peran),
        ));
    }

    public function aksi($kode = NULL)
    {
        $this->wajib_post();
        $o = $this->_cari($kode);
        $aksi = (string) $this->input->post('aksi');
        $catatan = trim(strip_tags((string) $this->input->post('catatan')));
        $tambahan = array();

        if ($aksi === 'tolak_bayar' && $catatan === '')
        {
            $this->session->set_flashdata('notif', 'Tulis alasan penolakan agar pelanggan tahu yang harus diperbaiki.');
            redirect('kelola/pesanan/detail/'.$o->kode);
        }
        if ($aksi === 'kirim')
        {
            $kurir = (string) $this->input->post('kurir');
            $resi = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $this->input->post('resi')));
            if ( ! in_array($kurir, $this->katalog_model->info_toko()->kurir, TRUE) || strlen($resi) < 8)
            {
                $this->session->set_flashdata('notif', 'Pilih kurir dan isi nomor resi (minimal 8 karakter).');
                redirect('kelola/pesanan/detail/'.$o->kode);
            }
            $tambahan = array('kurir' => $kurir, 'resi' => $resi);
            $catatan = $catatan ?: $kurir.' '.$resi;
        }

        $ok = $this->pesanan_model->pindah($o, $aksi, $this->pengguna, $catatan, $tambahan);
        $this->session->set_flashdata('notif', $ok
            ? 'Status '.$o->kode.' sekarang: '.Pesanan_model::STATUS[Pesanan_model::TRANSISI[$aksi][1]][0].'.'
            : 'Aksi tidak diizinkan untuk status atau peranmu.');
        redirect('kelola/pesanan/detail/'.$o->kode);
    }

    public function bukti($kode = NULL)
    {
        $o = $this->_cari($kode);
        $this->kirim_berkas($o->bukti_bayar ? self::FOLDER_BUKTI.basename($o->bukti_bayar) : NULL);
    }

    private function _status_terlihat()
    {
        return $this->pengguna->peran === 'admin' ? array_keys(Pesanan_model::STATUS) : self::ANTREAN_STAF;
    }

    private function _cari($kode)
    {
        $o = $this->pesanan_model->cari_kode($kode);
        if ( ! $o || ! in_array($o->status, $this->_status_terlihat(), TRUE)) $this->tidak_ada();
        return $o;
    }
}
