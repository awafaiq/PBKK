<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->db->query('PRAGMA foreign_keys = ON');
    }

    protected function render($view, array $data = array())
    {
        $data['konten'] = $this->load->view($view, $data, TRUE);
        $this->load->view('layouts/app', $data);
    }

    protected function pesan($jenis, $teks)
    {
        $this->session->set_flashdata('pesan', array('jenis' => $jenis, 'teks' => $teks));
    }

    protected function wajib_post()
    {
        if ($this->input->method() !== 'post')
        {
            show_error('Metode tidak diizinkan.', 405);
        }
    }
}

class Auth_Controller extends MY_Controller
{
    protected $peran = NULL;
    protected $saya;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pengguna_model');

        $id = $this->session->userdata('id_pengguna');
        $this->saya = $id ? $this->pengguna_model->cari($id) : NULL;

        if ( ! $this->saya)
        {
            $this->pesan('warning', 'Sesi berakhir, silakan masuk kembali.');
            redirect('masuk');
        }

        if ($this->peran !== NULL && $this->saya->peran !== $this->peran)
        {
            show_error('Halaman ini khusus untuk '.$this->peran.'.', 403, 'Akses ditolak');
        }

        $this->load->vars(array('saya' => $this->saya));
    }
}

class Admin_Controller extends Auth_Controller
{
    protected $peran = 'admin';
    protected $model_unik;
    protected $id_diubah;

    public function _unik_kecuali($nilai, $kolom)
    {
        if ($this->model_unik->sudah_dipakai($kolom, $nilai, $this->id_diubah))
        {
            $this->form_validation->set_message('_unik_kecuali', '{field} sudah dipakai data lain.');
            return FALSE;
        }
        return TRUE;
    }
}

class Dosen_Controller extends Auth_Controller
{
    protected $peran = 'dosen';
}

class Mahasiswa_Controller extends Auth_Controller
{
    protected $peran = 'mahasiswa';
}
