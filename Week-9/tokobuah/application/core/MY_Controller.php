<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    protected $layout = 'layouts/toko';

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
}

class Admin_Controller extends MY_Controller
{
    protected $layout = 'layouts/admin';
    protected $saya;

    public function __construct()
    {
        parent::__construct();

        $this->load->model('pengguna_model');
        $id = $this->session->userdata('id_pengguna');
        $this->saya = $id ? $this->pengguna_model->cari($id) : NULL;

        if ( ! $this->saya)
        {
            $this->pesan('warning', 'Silakan masuk terlebih dahulu.');
            redirect('masuk');
        }

        $this->load->vars(array('saya' => $this->saya));
    }

    protected function khusus_admin($kembali)
    {
        if ($this->saya->peran !== 'admin')
        {
            $this->pesan('danger', 'Akses ditolak: fitur ini khusus admin.');
            redirect($kembali);
        }
    }
}
