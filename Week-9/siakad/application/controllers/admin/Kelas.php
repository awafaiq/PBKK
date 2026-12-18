<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('kelas_model', 'matkul_model', 'dosen_model', 'mahasiswa_model'));
    }

    public function index()
    {
        $this->render('admin/kelas/index', array(
            'judul' => 'Kelas & jadwal',
            'daftar' => $this->kelas_model->daftar(),
        ));
    }

    public function tambah()
    {
        $this->_simpan(NULL);
    }

    public function ubah($id = NULL)
    {
        $k = $this->kelas_model->cari($id) OR show_404();
        $this->_simpan($k);
    }

    public function hapus()
    {
        $this->wajib_post();
        $k = $this->kelas_model->detail($this->input->post('id'));
        if ($k && $this->kelas_model->punya_pertemuan($k->id))
        {
            $this->pesan('danger', 'Kelas '.$k->matkul.' '.$k->nama_kelas.' sudah punya pertemuan, jadi tidak bisa dihapus.');
        }
        elseif ($k)
        {
            $this->kelas_model->hapus($k->id);
            $this->pesan('success', 'Kelas '.$k->matkul.' '.$k->nama_kelas.' dihapus.');
        }
        redirect('admin/kelas');
    }

    public function peserta($id = NULL)
    {
        $k = $this->kelas_model->detail($id) OR show_404();

        if ($this->input->method() === 'post')
        {
            $pilihan = array_intersect(array_map('intval', (array) $this->input->post('mahasiswa')), array_map('intval', array_keys($this->mahasiswa_model->pilihan('nama'))));
            $this->kelas_model->simpan_peserta($k->id, $pilihan);
            $this->pesan('success', 'Peserta '.$k->matkul.' '.$k->nama_kelas.' disimpan ('.count($pilihan).' mahasiswa).');
            redirect('admin/kelas/peserta/'.$k->id);
        }

        $this->render('admin/kelas/peserta', array(
            'judul' => 'Peserta kelas',
            'k' => $k,
            'mahasiswa' => $this->mahasiswa_model->semua(),
            'terpilih' => $this->kelas_model->id_peserta($k->id),
        ));
    }

    public function _kelas_unik($nama_kelas)
    {
        if ($this->kelas_model->kombinasi_ada($this->input->post('matkul_id'), $nama_kelas, $this->id_diubah))
        {
            $this->form_validation->set_message('_kelas_unik', 'Kelas dengan nama ini sudah ada untuk mata kuliah tersebut.');
            return FALSE;
        }
        return TRUE;
    }

    public function _setelah_jam_mulai($jam_selesai)
    {
        if ($jam_selesai <= (string) $this->input->post('jam_mulai'))
        {
            $this->form_validation->set_message('_setelah_jam_mulai', '{field} harus setelah jam mulai.');
            return FALSE;
        }
        return TRUE;
    }

    private function _simpan($k)
    {
        $this->id_diubah = $k ? $k->id : NULL;
        $this->form_validation->set_rules($this->kelas_model->aturan());

        if ($this->form_validation->run())
        {
            $data = array(
                'matkul_id' => (int) $this->input->post('matkul_id'),
                'dosen_id' => (int) $this->input->post('dosen_id'),
                'nama_kelas' => $this->input->post('nama_kelas'),
                'hari' => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai'),
                'ruang' => $this->input->post('ruang', TRUE),
            );
            if ($k)
            {
                $this->kelas_model->ubah($k->id, $data);
                $this->pesan('success', 'Kelas diperbarui.');
            }
            else
            {
                $id = $this->kelas_model->tambah($data);
                $this->pesan('success', 'Kelas dibuat. Sekarang pilih pesertanya.');
                redirect('admin/kelas/peserta/'.$id);
            }
            redirect('admin/kelas');
        }

        $this->render('admin/kelas/form', array(
            'judul' => $k ? 'Ubah kelas' : 'Tambah kelas',
            'k' => $k,
            'opsi_matkul' => $this->matkul_model->pilihan_lengkap(),
            'opsi_dosen' => $this->dosen_model->pilihan('nama'),
        ));
    }
}
