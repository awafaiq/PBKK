<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $pengguna = NULL;

    public function __construct()
    {
        parent::__construct();
        $this->db->query('PRAGMA foreign_keys = ON');
        $this->load->model(array('katalog_model', 'pengguna_model'));
        $this->pengguna = $this->_pengguna_sesi();

        $this->load->vars(array(
            'menu_kategori' => $this->katalog_model->kategori(),
            'isi_keranjang' => array_sum((array) $this->session->userdata('keranjang')),
            'toko' => $this->katalog_model->info_toko(),
            'pengguna' => $this->pengguna,
            'nama_peran' => $this->config->item('peran'),
        ));
    }

    protected function render($view, array $data = array())
    {
        $data['konten'] = $this->load->view($view, $data, TRUE);
        $this->load->view('layouts/utama', $data);
    }

    protected function tidak_ada()
    {
        $this->output->set_status_header(404);
        $this->render('info/404', array(
            'judul_halaman' => 'Halaman tidak ditemukan',
            'saran' => $this->katalog_model->terlaris(4),
        ));
        $this->output->_display();
        exit;
    }

    protected function wajib_masuk(array $peran = array())
    {
        if ( ! $this->pengguna)
        {
            $this->session->set_flashdata('notif', 'Masuk dulu untuk membuka halaman itu.');
            redirect('masuk?lanjut='.rawurlencode(uri_string()));
        }

        if ($peran && ! in_array($this->pengguna->peran, $peran, TRUE))
        {
            $this->output->set_status_header(403);
            $this->render('info/403', array(
                'judul_halaman' => 'Akses ditolak',
                'beranda' => $this->config->item('beranda_peran')[$this->pengguna->peran],
            ));
            $this->output->_display();
            exit;
        }
    }

    protected function wajib_post()
    {
        if ($this->input->method() !== 'post')
        {
            show_error('Metode tidak diizinkan.', 405);
        }
    }

    protected function kirim_berkas($jalur)
    {
        if ( ! $jalur || ! is_file($jalur))
        {
            $this->tidak_ada();
        }
        $this->output->set_content_type(pathinfo($jalur, PATHINFO_EXTENSION))->set_output(file_get_contents($jalur));
    }

    private function _pengguna_sesi()
    {
        $id = $this->session->userdata('id_pengguna');
        if ( ! $id) return NULL;

        $pengguna = $this->pengguna_model->cari($id);
        if ( ! $pengguna || ! $pengguna->aktif)
        {
            $this->session->unset_userdata('id_pengguna');
            return NULL;
        }
        return $pengguna;
    }
}
