<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends MY_Controller
{
    const PER_HALAMAN = 8;
    const FOLDER_FOTO = FCPATH.'uploads/produk/';

    private $galat_foto = '';

    public function __construct()
    {
        parent::__construct();
        $this->wajib_masuk(array('admin'));
        $this->load->model(array('produk_model', 'kategori_model'));
        $this->form_validation->set_error_delimiters('<div class="invalid-feedback d-block">', '</div>');
    }

    public function index()
    {
        $kata = trim((string) $this->input->get('q', TRUE));
        $kategori = (int) $this->input->get('kategori');
        $status = (string) $this->input->get('status', TRUE);
        $total = $this->produk_model->jumlah_panel($kata, $kategori, $status);
        $halaman = max(1, (int) $this->input->get('hal'));

        $this->load->library('pagination');
        $this->pagination->initialize(array(
            'base_url' => site_url('kelola/produk'),
            'total_rows' => $total,
            'per_page' => self::PER_HALAMAN,
            'page_query_string' => TRUE,
            'query_string_segment' => 'hal',
            'use_page_numbers' => TRUE,
            'reuse_query_string' => TRUE,
            'full_tag_open' => '<ul class="pagination pagination-sm mb-0">',
            'full_tag_close' => '</ul>',
            'num_tag_open' => '<li class="page-item">',
            'num_tag_close' => '</li>',
            'cur_tag_open' => '<li class="page-item active"><span class="page-link">',
            'cur_tag_close' => '</span></li>',
            'next_tag_open' => '<li class="page-item">',
            'next_tag_close' => '</li>',
            'prev_tag_open' => '<li class="page-item">',
            'prev_tag_close' => '</li>',
            'first_tag_open' => '<li class="page-item">',
            'first_tag_close' => '</li>',
            'last_tag_open' => '<li class="page-item">',
            'last_tag_close' => '</li>',
            'attributes' => array('class' => 'page-link'),
            'next_link' => '›',
            'prev_link' => '‹',
            'first_link' => '«',
            'last_link' => '»',
        ));

        $this->render('kelola/produk/index', array(
            'judul_halaman' => 'Kelola produk',
            'daftar' => $this->produk_model->daftar_panel($kata, $kategori, $status, self::PER_HALAMAN, ($halaman - 1) * self::PER_HALAMAN),
            'total' => $total,
            'kata' => $kata,
            'f_kategori' => $kategori,
            'f_status' => $status,
            'opsi_kategori' => $this->kategori_model->pilihan(),
            'paginasi' => $this->pagination->create_links(),
        ));
    }

    public function tambah()
    {
        $this->_form(NULL);
    }

    public function ubah($id = NULL)
    {
        $p = $this->produk_model->cari($id);
        if ( ! $p) $this->tidak_ada();
        $this->_form($p);
    }

    public function status()
    {
        $this->wajib_post();
        $p = $this->produk_model->cari($this->input->post('id'));
        if ($p)
        {
            $this->produk_model->ubah($p->id, array('aktif' => $p->aktif ? 0 : 1));
            $this->session->set_flashdata('notif', $p->nama.($p->aktif ? ' disembunyikan dari toko.' : ' tampil lagi di toko.'));
        }
        redirect('kelola/produk');
    }

    public function hapus()
    {
        $this->wajib_post();
        $p = $this->produk_model->cari($this->input->post('id'));
        if ($p && $this->produk_model->pernah_dipesan($p->id))
        {
            $this->produk_model->ubah($p->id, array('aktif' => 0));
            $this->session->set_flashdata('notif', $p->nama.' sudah pernah dipesan, jadi hanya dinonaktifkan agar riwayat pesanan tetap utuh.');
        }
        elseif ($p)
        {
            $this->produk_model->hapus($p->id);
            $this->_hapus_foto($p->foto);
            $this->session->set_flashdata('notif', $p->nama.' dihapus.');
        }
        redirect('kelola/produk');
    }

    public function _wajib_jika_po($tanggal)
    {
        if ($this->input->post('status') !== 'po') return TRUE;
        if ( ! $tanggal || ! strtotime($tanggal))
        {
            $this->form_validation->set_message('_wajib_jika_po', '{field} wajib diisi untuk produk pre-order.');
            return FALSE;
        }
        return TRUE;
    }

    private function _form($p)
    {
        $this->form_validation->set_rules($this->produk_model->aturan());

        if ($this->form_validation->run())
        {
            $foto = $this->_unggah_foto();
            if ($foto !== FALSE)
            {
                $po = $this->input->post('status') === 'po';
                $data = array(
                    'nama' => $this->input->post('nama', TRUE),
                    'kategori_id' => (int) $this->input->post('kategori_id'),
                    'harga' => (int) $this->input->post('harga'),
                    'stok' => (int) $this->input->post('stok'),
                    'bahan' => $this->input->post('bahan', TRUE),
                    'ukuran' => $this->input->post('ukuran', TRUE),
                    'status' => $po ? 'po' : 'ready',
                    'tutup_po' => $po ? date('Y-m-d', strtotime($this->input->post('tutup_po'))) : NULL,
                    'rilis' => $po ? $this->input->post('rilis', TRUE) : NULL,
                    'warna' => strtolower($this->input->post('warna')),
                    'deskripsi' => $this->input->post('deskripsi', TRUE),
                );
                if ($foto !== NULL)
                {
                    if ($p) $this->_hapus_foto($p->foto);
                    $data['foto'] = $foto;
                }
                elseif ($p && $this->input->post('hapus_foto'))
                {
                    $this->_hapus_foto($p->foto);
                    $data['foto'] = NULL;
                }

                if ($p) $this->produk_model->ubah($p->id, $data);
                else $this->produk_model->tambah($data);
                $this->session->set_flashdata('notif', 'Produk '.$data['nama'].' disimpan.');
                redirect('kelola/produk');
            }
        }

        $this->render('kelola/produk/form', array(
            'judul_halaman' => $p ? 'Ubah produk' : 'Tambah produk',
            'p' => $p,
            'opsi_kategori' => $this->kategori_model->pilihan(),
            'galat_foto' => $this->galat_foto,
        ));
    }

    private function _unggah_foto()
    {
        if (empty($_FILES['foto']['name'])) return NULL;

        $this->load->library('upload', array(
            'upload_path' => self::FOLDER_FOTO,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size' => 2048,
            'encrypt_name' => TRUE,
        ));
        if ( ! $this->upload->do_upload('foto'))
        {
            $this->galat_foto = $this->upload->display_errors('', '');
            return FALSE;
        }
        return $this->upload->data('file_name');
    }

    private function _hapus_foto($nama)
    {
        if ($nama && is_file(self::FOLDER_FOTO.basename($nama))) unlink(self::FOLDER_FOTO.basename($nama));
    }
}
