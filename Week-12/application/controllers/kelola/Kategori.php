<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends MY_Controller
{
    private $id_diubah = NULL;

    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('admin'));
        $this->load->model('kategori_model');
        $this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
    }

    public function index()
    {
        $this->render('kelola/kategori/index', array(
            'judul_halaman' => 'Kelola kategori',
            'daftar' => $this->kategori_model->semua(),
        ));
    }

    public function tambah()
    {
        $this->_form(NULL);
    }

    public function ubah($id = NULL)
    {
        $k = $this->kategori_model->cari($id);
        if ( ! $k) $this->tidak_ada();
        $this->_form($k);
    }

    public function status()
    {
        $this->wajib_post();
        $k = $this->kategori_model->cari($this->input->post('id'));
        if ($k)
        {
            $this->kategori_model->ubah($k->id, array('aktif' => $k->aktif ? 0 : 1));
            $this->session->set_flashdata('notif', 'Kategori '.$k->nama.($k->aktif ? ' disembunyikan dari toko.' : ' tampil lagi di toko.'));
        }
        redirect('kelola/kategori');
    }

    public function hapus()
    {
        $this->wajib_post();
        $k = $this->kategori_model->cari($this->input->post('id'));
        if ($k && $this->db->where('kategori_id', $k->id)->count_all_results('produk') > 0)
        {
            $this->session->set_flashdata('notif', 'Kategori '.$k->nama.' masih berisi produk. Pindahkan produknya atau nonaktifkan kategorinya.');
        }
        elseif ($k)
        {
            $this->kategori_model->hapus($k->id);
            $this->session->set_flashdata('notif', 'Kategori '.$k->nama.' dihapus.');
        }
        redirect('kelola/kategori');
    }

    public function _slug_unik($slug)
    {
        if ($this->kategori_model->slug_dipakai($slug, $this->id_diubah))
        {
            $this->form_validation->set_message('_slug_unik', 'Slug sudah dipakai kategori lain.');
            return FALSE;
        }
        return TRUE;
    }

    private function _form($k)
    {
        $this->id_diubah = $k ? $k->id : NULL;
        if ($this->input->method() === 'post' && trim((string) $this->input->post('slug')) === '')
        {
            $_POST['slug'] = url_title(convert_accented_characters((string) $this->input->post('nama')), '-', TRUE);
        }
        $this->form_validation->set_rules($this->kategori_model->aturan());

        if ($this->form_validation->run())
        {
            $data = array(
                'nama' => $this->input->post('nama', TRUE),
                'slug' => $this->input->post('slug'),
                'ket' => $this->input->post('ket', TRUE),
            );
            if ($k) $this->kategori_model->ubah($k->id, $data);
            else $this->kategori_model->tambah($data);
            $this->session->set_flashdata('notif', 'Kategori '.$data['nama'].' disimpan.');
            redirect('kelola/kategori');
        }

        $this->render('kelola/kategori/form', array(
            'judul_halaman' => $k ? 'Ubah kategori' : 'Tambah kategori',
            'k' => $k,
        ));
    }
}
