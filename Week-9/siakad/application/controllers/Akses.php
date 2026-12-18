<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akses extends MY_Controller
{
    const BERANDA = array('admin' => 'admin', 'dosen' => 'dosen', 'mahasiswa' => 'mahasiswa');

    public function index()
    {
        $this->_ke_beranda();
        redirect('masuk');
    }

    public function masuk()
    {
        $this->_ke_beranda();

        $this->form_validation->set_rules('username', 'NRP / NIDN / username', 'trim|required');
        $this->form_validation->set_rules('sandi', 'Kata sandi', 'required');

        if ($this->form_validation->run())
        {
            $this->load->model('pengguna_model');
            $p = $this->pengguna_model->periksa($this->input->post('username'), (string) $this->input->post('sandi'));
            if ($p)
            {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('id_pengguna', $p->id);
                $this->pesan('success', 'Selamat datang, '.$p->nama);
                redirect(self::BERANDA[$p->peran]);
            }
            $this->pesan('danger', 'Username atau kata sandi salah.');
            redirect('masuk');
        }

        $this->load->view('akses/masuk', array('judul' => 'Masuk SIAKAD'));
    }

    public function keluar()
    {
        $this->wajib_post();
        $this->session->unset_userdata('id_pengguna');
        $this->session->sess_regenerate(TRUE);
        $this->pesan('success', 'Kamu sudah keluar.');
        redirect('masuk');
    }

    private function _ke_beranda()
    {
        $id = $this->session->userdata('id_pengguna');
        if ($id)
        {
            $this->load->model('pengguna_model');
            $p = $this->pengguna_model->cari($id);
            if ($p) redirect(self::BERANDA[$p->peran]);
        }
    }
}
