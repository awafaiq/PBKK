<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $layout = 'layouts/toko';
    protected $saya = NULL;

    public function __construct()
    {
        parent::__construct();
        $this->db->query('PRAGMA foreign_keys = ON');
        $this->load->model('pengguna_model');

        $id = $this->session->userdata('id_pengguna');
        $this->saya = $id ? $this->pengguna_model->cari($id) : NULL;

        $this->load->vars(array(
            'saya' => $this->saya,
            'jumlah_keranjang' => $this->keranjang->jumlah(),
        ));
    }

    protected function render($view, array $data = array())
    {
        $data['konten'] = $this->load->view($view, $data, TRUE);
        $this->load->view($this->layout, $data);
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

    protected function wajib_masuk($peran = NULL, $kembali = NULL)
    {
        if ( ! $this->saya)
        {
            $this->session->set_userdata('setelah_masuk', $kembali ?: uri_string());
            $this->pesan('warning', 'Masuk atau daftar dulu untuk melanjutkan.');
            redirect('masuk');
        }
        if ($peran && $this->saya->peran !== $peran)
        {
            show_error('Halaman ini khusus '.$peran.'.', 403, 'Akses ditolak');
        }
    }

    protected function kirim_berkas($jalur)
    {
        if ( ! $jalur || ! is_file($jalur))
        {
            show_404();
        }
        $this->output
            ->set_content_type(pathinfo($jalur, PATHINFO_EXTENSION))
            ->set_output(file_get_contents($jalur));
    }
}

class Admin_Controller extends MY_Controller
{
    protected $layout = 'layouts/admin';

    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk('admin');
    }
}
