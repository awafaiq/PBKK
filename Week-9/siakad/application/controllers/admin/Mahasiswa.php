<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('mahasiswa_model');
        $this->model_unik = $this->mahasiswa_model;
    }

    public function index()
    {
        $kata = trim((string) $this->input->get('q', TRUE));
        $this->render('admin/mahasiswa/index', array(
            'judul' => 'Data mahasiswa',
            'daftar' => $this->mahasiswa_model->daftar($kata),
            'kata' => $kata,
        ));
    }

    public function tambah()
    {
        $this->form_validation->set_rules($this->mahasiswa_model->aturan());

        if ($this->form_validation->run())
        {
            $data = $this->_data_form();
            $this->db->trans_start();
            $id = $this->mahasiswa_model->tambah($data);
            $this->pengguna_model->buat($data['nrp'], $data['nrp'], 'mahasiswa', $data['nama'], NULL, $id);
            $this->db->trans_complete();

            $this->pesan('success', 'Mahasiswa '.$data['nama'].' ditambahkan. Akun login: '.$data['nrp'].' dengan kata sandi awal sama dengan NRP.');
            redirect('admin/mahasiswa');
        }

        $this->render('admin/mahasiswa/form', array('judul' => 'Tambah mahasiswa', 'm' => NULL));
    }

    public function ubah($id = NULL)
    {
        $m = $this->mahasiswa_model->cari($id) OR show_404();
        $this->id_diubah = $m->id;
        $this->form_validation->set_rules($this->mahasiswa_model->aturan());

        if ($this->form_validation->run())
        {
            $data = $this->_data_form();
            $akun = $this->pengguna_model->milik_mahasiswa($m->id);

            $this->db->trans_start();
            $this->mahasiswa_model->ubah($m->id, $data);
            if ($akun)
            {
                $this->pengguna_model->ubah($akun->id, array('username' => $data['nrp'], 'nama' => $data['nama']));
            }
            $this->db->trans_complete();

            $this->pesan('success', 'Data '.$data['nama'].' diperbarui.');
            redirect('admin/mahasiswa');
        }

        $this->render('admin/mahasiswa/form', array('judul' => 'Ubah mahasiswa', 'm' => $m));
    }

    public function hapus()
    {
        $this->wajib_post();
        $m = $this->mahasiswa_model->cari($this->input->post('id'));
        if ($m)
        {
            $this->mahasiswa_model->hapus($m->id);
            $this->pesan('success', 'Mahasiswa '.$m->nama.' beserta akun dan data presensinya dihapus.');
        }
        redirect('admin/mahasiswa');
    }

    public function reset_sandi()
    {
        $this->wajib_post();
        $m = $this->mahasiswa_model->cari($this->input->post('id'));
        $akun = $m ? $this->pengguna_model->milik_mahasiswa($m->id) : NULL;
        if ($akun)
        {
            $this->pengguna_model->ganti_sandi($akun->id, $m->nrp);
            $this->pesan('success', 'Kata sandi '.$m->nama.' dikembalikan ke NRP.');
        }
        redirect('admin/mahasiswa');
    }

    private function _data_form()
    {
        return array(
            'nrp' => $this->input->post('nrp'),
            'nama' => $this->input->post('nama', TRUE),
            'gender' => $this->input->post('gender'),
            'angkatan' => (int) $this->input->post('angkatan'),
            'email' => $this->input->post('email'),
        );
    }
}
