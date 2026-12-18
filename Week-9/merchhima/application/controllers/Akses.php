<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akses extends MY_Controller
{
    public function masuk()
    {
        if ($this->saya) redirect($this->saya->peran === 'admin' ? 'admin' : 'pesanan');

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('sandi', 'Kata sandi', 'required');

        if ($this->form_validation->run())
        {
            $p = $this->pengguna_model->periksa($this->input->post('email'), (string) $this->input->post('sandi'));
            if ($p)
            {
                $this->_masukkan($p);
            }
            $this->pesan('danger', 'Email atau kata sandi salah.');
            redirect('masuk');
        }

        $this->render('akses/masuk', array('judul' => 'Masuk'));
    }

    public function daftar()
    {
        if ($this->saya) redirect('pesanan');

        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|strtolower|required|valid_email|is_unique[pengguna.email]');
        $this->form_validation->set_rules('no_wa', 'Nomor WhatsApp', array('trim', 'required', 'regex_match[/^08[0-9]{8,11}$/]'));
        $this->form_validation->set_rules('sandi', 'Kata sandi', 'required|min_length[8]');
        $this->form_validation->set_rules('sandi_ulang', 'Ulangi kata sandi', 'required|matches[sandi]');

        if ($this->form_validation->run())
        {
            $id = $this->pengguna_model->daftar($this->input->post('nama', TRUE), $this->input->post('email'), $this->input->post('no_wa'), $this->input->post('sandi'));
            $this->_masukkan($this->pengguna_model->cari($id));
        }

        $this->render('akses/daftar', array('judul' => 'Daftar akun'));
    }

    public function keluar()
    {
        $this->wajib_post();
        $this->session->unset_userdata(array('id_pengguna', 'setelah_masuk'));
        $this->session->sess_regenerate(TRUE);
        $this->pesan('success', 'Kamu sudah keluar.');
        redirect();
    }

    private function _masukkan($p)
    {
        $tujuan = $this->session->userdata('setelah_masuk');
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata('id_pengguna', $p->id);
        $this->session->unset_userdata('setelah_masuk');
        $this->pesan('success', 'Halo, '.$p->nama.'!');

        if ($p->peran === 'admin') redirect('admin');
        redirect($tujuan && preg_match('#^[a-z0-9/\-]+$#i', $tujuan) ? $tujuan : 'pesanan');
    }
}
