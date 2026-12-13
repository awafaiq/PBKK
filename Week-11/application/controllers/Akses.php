<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akses extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('log_masuk_model');
        $this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
    }

    public function masuk()
    {
        $this->_tolak_jika_sudah_masuk();
        $lanjut = $this->_lanjut();

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email', array(
            'required' => 'Email wajib diisi.',
            'valid_email' => 'Format email belum benar.',
        ));
        $this->form_validation->set_rules('sandi', 'Kata sandi', 'required', array(
            'required' => 'Kata sandi wajib diisi.',
        ));

        $pesan = NULL;

        if ($this->form_validation->run())
        {
            $email = $this->input->post('email');
            $hasil = $this->pengguna_model->coba_masuk($email, (string) $this->input->post('sandi'));
            $id = $hasil['pengguna'] ? $hasil['pengguna']->id : NULL;
            $this->log_masuk_model->catat($email, $hasil['hasil'], $id);

            if ($hasil['hasil'] === 'berhasil')
            {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('id_pengguna', $id);
                $this->session->set_flashdata('notif', 'Selamat datang, '.$hasil['pengguna']->nama.'!');
                redirect($lanjut !== '' ? $lanjut : $this->config->item('beranda_peran')[$hasil['pengguna']->peran]);
            }

            $pesan = $this->_pesan_gagal($hasil);
        }

        $this->render('akses/masuk', array(
            'judul_halaman' => 'Masuk',
            'pesan' => $pesan,
            'lanjut' => $lanjut,
        ));
    }

    public function daftar()
    {
        $this->_tolak_jika_sudah_masuk();
        $lanjut = $this->_lanjut();

        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|min_length[3]|max_length[60]', array(
            'required' => 'Nama wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
            'max_length' => 'Nama maksimal 60 karakter.',
        ));
        $this->form_validation->set_rules('email', 'Email', 'trim|strtolower|required|valid_email|max_length[100]|is_unique[pengguna.email]', array(
            'required' => 'Email wajib diisi.',
            'valid_email' => 'Format email belum benar.',
            'max_length' => 'Email terlalu panjang.',
            'is_unique' => 'Email ini sudah terdaftar. Silakan masuk.',
        ));
        $this->form_validation->set_rules('hp', 'Nomor HP', array('trim', 'required', 'regex_match[/^08[0-9]{8,11}$/]'), array(
            'required' => 'Nomor HP wajib diisi.',
            'regex_match' => 'Nomor HP diawali 08 dan berisi 10–13 angka.',
        ));
        $this->form_validation->set_rules('sandi', 'Kata sandi', array('required', 'min_length[8]', 'regex_match[/^(?=.*[A-Za-z])(?=.*[0-9]).+$/]'), array(
            'required' => 'Kata sandi wajib diisi.',
            'min_length' => 'Kata sandi minimal 8 karakter.',
            'regex_match' => 'Kata sandi harus berisi huruf dan angka.',
        ));
        $this->form_validation->set_rules('sandi_ulang', 'Ulangi kata sandi', 'required|matches[sandi]', array(
            'required' => 'Ulangi kata sandi.',
            'matches' => 'Kata sandi tidak sama.',
        ));

        if ($this->form_validation->run())
        {
            $email = strtolower($this->input->post('email'));
            $id = $this->pengguna_model->daftar($this->input->post(array('nama', 'email', 'hp', 'sandi')));
            $this->log_masuk_model->catat($email, 'berhasil', $id);
            $this->pengguna_model->tandai_masuk($id);

            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata('id_pengguna', $id);
            $this->session->set_flashdata('notif', 'Akun berhasil dibuat. Selamat berbelanja!');
            redirect($lanjut !== '' ? $lanjut : 'akun');
        }

        $this->render('akses/daftar', array(
            'judul_halaman' => 'Daftar akun',
            'lanjut' => $lanjut,
        ));
    }

    public function keluar()
    {
        $this->wajib_post();
        $this->session->unset_userdata('id_pengguna');
        $this->session->sess_regenerate(TRUE);
        $this->session->set_flashdata('notif', 'Kamu sudah keluar. Sampai jumpa lagi!');
        redirect('');
    }

    private function _tolak_jika_sudah_masuk()
    {
        if ($this->pengguna)
        {
            redirect($this->config->item('beranda_peran')[$this->pengguna->peran]);
        }
    }

    private function _lanjut()
    {
        $lanjut = $this->input->post_get('lanjut');
        return uri_aman($lanjut) ? trim($lanjut, '/') : '';
    }

    private function _pesan_gagal(array $hasil)
    {
        if ($hasil['hasil'] === 'nonaktif')
        {
            return 'Akun ini sedang dinonaktifkan. Hubungi admin toko.';
        }
        if ($hasil['hasil'] === 'terkunci')
        {
            return isset($hasil['baru_dikunci'])
                ? 'Terlalu banyak percobaan gagal. Akun dikunci '.$hasil['menit'].' menit.'
                : 'Akun sedang dikunci. Coba lagi dalam '.$hasil['menit'].' menit.';
        }
        if (isset($hasil['sisa']))
        {
            return 'Email atau kata sandi salah. Sisa percobaan: '.$hasil['sisa'].'.';
        }
        return 'Email atau kata sandi salah.';
    }
}
