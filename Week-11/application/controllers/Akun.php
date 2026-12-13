<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk();
        $this->load->model('log_masuk_model');
        $this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
    }

    public function index()
    {
        $this->render('akun/index', array(
            'judul_halaman' => 'Akun saya',
            'riwayat' => $this->log_masuk_model->milik($this->pengguna->id),
        ));
    }

    public function profil()
    {
        $this->wajib_post();

        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|min_length[3]|max_length[60]', array(
            'required' => 'Nama wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
            'max_length' => 'Nama maksimal 60 karakter.',
        ));
        $this->form_validation->set_rules('hp', 'Nomor HP', array('trim', 'required', 'regex_match[/^08[0-9]{8,11}$/]'), array(
            'required' => 'Nomor HP wajib diisi.',
            'regex_match' => 'Nomor HP diawali 08 dan berisi 10–13 angka.',
        ));
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|max_length[255]', array(
            'max_length' => 'Alamat maksimal 255 karakter.',
        ));

        if ( ! $this->form_validation->run())
        {
            return $this->index();
        }

        $this->pengguna_model->ubah_profil($this->pengguna->id, $this->input->post(array('nama', 'hp', 'alamat')));
        $this->session->set_flashdata('notif', 'Profil tersimpan.');
        redirect('akun');
    }

    public function sandi()
    {
        $this->wajib_post();

        $this->form_validation->set_rules('sandi_lama', 'Kata sandi lama', 'required|callback__sandi_lama_benar', array(
            'required' => 'Kata sandi lama wajib diisi.',
            '_sandi_lama_benar' => 'Kata sandi lama salah.',
        ));
        $this->form_validation->set_rules('sandi_baru', 'Kata sandi baru', array('required', 'min_length[8]', 'regex_match[/^(?=.*[A-Za-z])(?=.*[0-9]).+$/]'), array(
            'required' => 'Kata sandi baru wajib diisi.',
            'min_length' => 'Kata sandi minimal 8 karakter.',
            'regex_match' => 'Kata sandi harus berisi huruf dan angka.',
        ));
        $this->form_validation->set_rules('sandi_ulang', 'Ulangi kata sandi', 'required|matches[sandi_baru]', array(
            'required' => 'Ulangi kata sandi baru.',
            'matches' => 'Kata sandi baru tidak sama.',
        ));

        if ( ! $this->form_validation->run())
        {
            return $this->index();
        }

        $this->pengguna_model->ganti_sandi($this->pengguna->id, $this->input->post('sandi_baru'));
        $this->session->sess_regenerate(TRUE);
        $this->session->set_flashdata('notif', 'Kata sandi berhasil diganti.');
        redirect('akun');
    }

    public function _sandi_lama_benar($sandi)
    {
        return password_verify((string) $sandi, $this->pengguna->sandi_hash);
    }
}
