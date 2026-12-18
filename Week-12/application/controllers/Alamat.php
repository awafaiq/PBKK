<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alamat extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('pelanggan'));
        $this->load->model('alamat_model');
        $this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
    }

    public function index()
    {
        $this->render('alamat/index', array(
            'judul_halaman' => 'Buku alamat',
            'daftar' => $this->alamat_model->milik($this->pengguna->id),
        ));
    }

    public function tambah()
    {
        $this->_form(NULL);
    }

    public function ubah($id = NULL)
    {
        $a = $this->alamat_model->cari_milik($id, $this->pengguna->id);
        if ( ! $a) $this->tidak_ada();
        $this->_form($a);
    }

    public function utama()
    {
        $this->wajib_post();
        $a = $this->alamat_model->cari_milik($this->input->post('id'), $this->pengguna->id);
        if ($a)
        {
            $this->alamat_model->jadikan_utama($a);
            $this->session->set_flashdata('notif', 'Alamat '.$a->label.' jadi alamat utama.');
        }
        redirect('akun/alamat');
    }

    public function hapus()
    {
        $this->wajib_post();
        $a = $this->alamat_model->cari_milik($this->input->post('id'), $this->pengguna->id);
        if ($a)
        {
            $this->alamat_model->hapus($a);
            $this->session->set_flashdata('notif', 'Alamat '.$a->label.' dihapus.');
        }
        redirect('akun/alamat');
    }

    private function _form($a)
    {
        $lanjut = $this->input->post_get('lanjut') === 'checkout' ? 'checkout' : '';
        $this->form_validation->set_rules($this->alamat_model->aturan());

        if ($this->form_validation->run())
        {
            $data = array();
            foreach (array('label', 'penerima', 'hp', 'alamat', 'kota', 'kode_pos') as $kolom)
            {
                $data[$kolom] = $this->input->post($kolom, TRUE);
            }
            if ($a) $this->alamat_model->ubah($a->id, $data);
            else $this->alamat_model->tambah($this->pengguna->id, $data);

            $this->session->set_flashdata('notif', 'Alamat '.$data['label'].' disimpan.');
            redirect($lanjut ?: 'akun/alamat');
        }

        $this->render('alamat/form', array(
            'judul_halaman' => $a ? 'Ubah alamat' : 'Tambah alamat',
            'a' => $a,
            'lanjut' => $lanjut,
        ));
    }
}
