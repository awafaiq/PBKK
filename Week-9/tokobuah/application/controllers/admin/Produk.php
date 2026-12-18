<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends Admin_Controller
{
    const FOLDER_GAMBAR = FCPATH.'uploads/produk/';

    private $galat_unggah = '';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('produk_model');
    }

    public function index()
    {
        $kata = trim((string) $this->input->get('q', TRUE));
        $kategori = (string) $this->input->get('kategori', TRUE);

        $this->render('admin/produk/index', array(
            'judul' => 'Produk',
            'remah' => array('Produk' => NULL),
            'produk' => $this->produk_model->semua($kata, $kategori, 'id DESC'),
            'kata' => $kata,
            'kategori' => $kategori,
        ));
    }

    public function tambah()
    {
        $this->form_validation->set_rules($this->produk_model->aturan());

        if ($this->form_validation->run())
        {
            $gambar = $this->_unggah_gambar();
            if ($gambar !== FALSE)
            {
                $data = $this->_data_form();
                $data['gambar'] = $gambar;
                $this->produk_model->tambah($data);
                $this->pesan('success', 'Produk '.$data['nama'].' berhasil ditambahkan.');
                redirect('admin/produk');
            }
        }

        $this->_form('tambah', NULL);
    }

    public function ubah($id = NULL)
    {
        $produk = $this->produk_model->cari($id);
        if ( ! $produk)
        {
            show_404();
        }

        $this->form_validation->set_rules($this->produk_model->aturan());

        if ($this->form_validation->run())
        {
            $gambar = $this->_unggah_gambar();
            if ($gambar !== FALSE)
            {
                $data = $this->_data_form();
                if ($gambar !== NULL)
                {
                    $this->_hapus_gambar($produk->gambar);
                    $data['gambar'] = $gambar;
                }
                elseif ($this->input->post('hapus_gambar'))
                {
                    $this->_hapus_gambar($produk->gambar);
                    $data['gambar'] = NULL;
                }
                $this->produk_model->ubah($produk->id, $data);
                $this->pesan('success', 'Produk '.$data['nama'].' berhasil diperbarui.');
                redirect('admin/produk');
            }
        }

        $this->_form('ubah', $produk);
    }

    public function hapus()
    {
        $this->wajib_post();
        $this->khusus_admin('admin/produk');

        $produk = $this->produk_model->cari($this->input->post('id'));
        if ($produk)
        {
            $this->produk_model->hapus($produk->id);
            $this->_hapus_gambar($produk->gambar);
            $this->pesan('success', 'Produk '.$produk->nama.' sudah dihapus.');
        }
        redirect('admin/produk');
    }

    private function _form($mode, $produk)
    {
        $label = $mode === 'tambah' ? 'Tambah produk' : 'Ubah produk';
        $this->render('admin/produk/form', array(
            'judul' => $label,
            'remah' => array('Produk' => 'admin/produk', $label => NULL),
            'mode' => $mode,
            'p' => $produk,
            'galat_unggah' => $this->galat_unggah,
        ));
    }

    private function _data_form()
    {
        return array(
            'nama' => $this->input->post('nama', TRUE),
            'kategori' => $this->input->post('kategori'),
            'harga' => (int) $this->input->post('harga'),
            'satuan' => $this->input->post('satuan'),
            'stok' => (int) $this->input->post('stok'),
            'deskripsi' => $this->input->post('deskripsi', TRUE),
        );
    }

    private function _unggah_gambar()
    {
        if (empty($_FILES['gambar']['name']))
        {
            return NULL;
        }

        $this->load->library('upload', array(
            'upload_path' => self::FOLDER_GAMBAR,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size' => 2048,
            'file_name' => url_title($this->input->post('nama'), '-', TRUE).'-'.time(),
        ));

        if ( ! $this->upload->do_upload('gambar'))
        {
            $this->galat_unggah = $this->upload->display_errors('', '');
            return FALSE;
        }
        return $this->upload->data('file_name');
    }

    private function _hapus_gambar($nama)
    {
        $jalur = self::FOLDER_GAMBAR.basename((string) $nama);
        if ($nama && is_file($jalur))
        {
            unlink($jalur);
        }
    }
}
