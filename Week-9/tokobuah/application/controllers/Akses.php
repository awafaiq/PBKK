<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akses extends MY_Controller
{
    public function masuk()
    {
        if ($this->session->userdata('id_pengguna'))
        {
            redirect('admin');
        }

        $this->form_validation->set_rules('username', 'Username', 'trim|required');
        $this->form_validation->set_rules('sandi', 'Kata sandi', 'required');

        if ($this->form_validation->run())
        {
            $this->load->model('pengguna_model');
            $pengguna = $this->pengguna_model->periksa($this->input->post('username'), (string) $this->input->post('sandi'));

            if ($pengguna)
            {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('id_pengguna', $pengguna->id);
                $this->pesan('success', 'Selamat datang, '.$pengguna->nama.'!');
                redirect('admin');
            }

            $this->pesan('danger', 'Username atau kata sandi salah.');
            redirect('masuk');
        }

        $this->load->view('akses/masuk', array('judul' => 'Masuk panel admin'));
    }

    public function keluar()
    {
        $this->wajib_post();
        $this->session->unset_userdata('id_pengguna');
        $this->session->sess_regenerate(TRUE);
        $this->pesan('success', 'Kamu sudah keluar.');
        redirect('masuk');
    }
}
