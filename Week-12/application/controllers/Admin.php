<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('admin'));
        $this->load->model(array('log_masuk_model', 'pesanan_model'));
    }

    public function index()
    {
        $this->render('admin/index', array(
            'judul_halaman' => 'Dasbor admin',
            'jumlah' => $this->pengguna_model->jumlah_per_peran(),
            'nonaktif' => $this->pengguna_model->jumlah_nonaktif(),
            'gagal_24jam' => $this->log_masuk_model->gagal_sejak(date('Y-m-d H:i:s', strtotime('-24 hours'))),
            'log' => $this->log_masuk_model->terbaru(10),
            'per_status' => $this->pesanan_model->per_status(),
            'omzet' => $this->pesanan_model->omzet(),
        ));
    }

    public function pengguna()
    {
        $kata = trim((string) $this->input->get('q', TRUE));
        $peran = (string) $this->input->get('peran', TRUE);
        if ( ! array_key_exists($peran, $this->config->item('peran')))
        {
            $peran = '';
        }

        $this->render('admin/pengguna', array(
            'judul_halaman' => 'Kelola pengguna',
            'daftar' => $this->pengguna_model->daftar_pengguna($kata, $peran),
            'kata' => $kata,
            'filter_peran' => $peran,
        ));
    }

    public function peran()
    {
        $this->wajib_post();
        $target = $this->_target();
        $peran = (string) $this->input->post('peran');

        if (array_key_exists($peran, $this->config->item('peran')))
        {
            $this->pengguna_model->ubah_peran($target->id, $peran);
            $this->session->set_flashdata('notif', 'Peran '.$target->nama.' sekarang '.$this->config->item('peran')[$peran].'.');
        }
        redirect('admin/pengguna');
    }

    public function status()
    {
        $this->wajib_post();
        $target = $this->_target();
        $aktif = ! $target->aktif;

        $this->pengguna_model->ubah_status($target->id, $aktif);
        $this->session->set_flashdata('notif', 'Akun '.$target->nama.($aktif ? ' diaktifkan kembali.' : ' dinonaktifkan.'));
        redirect('admin/pengguna');
    }

    private function _target()
    {
        $target = $this->pengguna_model->cari((int) $this->input->post('id'));
        if ( ! $target)
        {
            $this->tidak_ada();
        }
        if ((int) $target->id === (int) $this->pengguna->id)
        {
            $this->session->set_flashdata('notif', 'Peran dan status akunmu sendiri tidak bisa diubah dari sini.');
            redirect('admin/pengguna');
        }
        return $target;
    }
}
