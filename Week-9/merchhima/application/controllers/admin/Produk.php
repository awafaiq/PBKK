<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('produk_model', 'batch_model'));
    }

    public function index()
    {
        $this->render('admin/produk/index', array(
            'judul' => 'Produk',
            'daftar' => $this->produk_model->semua_lengkap(),
        ));
    }

    public function tambah()
    {
        $this->_simpan(NULL);
    }

    public function ubah($id = NULL)
    {
        $p = $this->produk_model->cari($id) OR show_404();
        $this->_simpan($p);
    }

    public function hapus()
    {
        $this->wajib_post();
        $p = $this->produk_model->cari($this->input->post('id'));
        if ($p && $this->produk_model->pernah_dipesan($p->id))
        {
            $this->pesan('danger', $p->nama.' sudah pernah dipesan, jadi tidak bisa dihapus.');
        }
        elseif ($p)
        {
            $this->produk_model->hapus($p->id);
            $this->pesan('success', $p->nama.' dihapus.');
        }
        redirect('admin/produk');
    }

    private function _simpan($p)
    {
        $this->form_validation->set_rules($this->produk_model->aturan());

        if ($this->form_validation->run())
        {
            $kuota = trim((string) $this->input->post('kuota'));
            $data = array(
                'batch_id' => (int) $this->input->post('batch_id'),
                'nama' => $this->input->post('nama', TRUE),
                'jenis' => $this->input->post('jenis'),
                'warna' => strtolower($this->input->post('warna')),
                'deskripsi' => $this->input->post('deskripsi', TRUE),
                'harga' => (int) $this->input->post('harga'),
                'pakai_ukuran' => $this->input->post('pakai_ukuran') ? 1 : 0,
                'kuota' => $kuota === '' ? NULL : (int) $kuota,
            );
            if ($p) $this->produk_model->ubah($p->id, $data);
            else $this->produk_model->tambah($data);
            $this->pesan('success', 'Produk '.$data['nama'].' disimpan.');
            redirect('admin/produk');
        }

        $this->render('admin/produk/form', array(
            'judul' => $p ? 'Ubah produk' : 'Tambah produk',
            'p' => $p,
            'opsi_batch' => $this->batch_model->pilihan('nama'),
        ));
    }
}
