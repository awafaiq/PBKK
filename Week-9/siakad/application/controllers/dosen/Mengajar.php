<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mengajar extends Dosen_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('kelas_model', 'pertemuan_model', 'presensi_model'));
        $this->pertemuan_model->tutup_kedaluwarsa();
    }

    public function index()
    {
        $kelas = $this->kelas_model->milik_dosen($this->saya->dosen_id);
        foreach ($kelas as $k)
        {
            $k->sesi_aktif = $this->pertemuan_model->aktif($k->id);
        }

        $this->render('dosen/index', array(
            'judul' => 'Kelas yang saya ampu',
            'kelas' => $kelas,
            'hari_ini' => hari_id(),
        ));
    }

    public function kelas($id = NULL)
    {
        $k = $this->_kelas_saya($id);
        $this->render('dosen/kelas', array(
            'judul' => $k->matkul.' '.$k->nama_kelas,
            'k' => $k,
            'pertemuan' => $this->pertemuan_model->milik_kelas($k->id),
            'sesi_aktif' => $this->pertemuan_model->aktif($k->id),
            'berikutnya' => $this->pertemuan_model->ke_berikutnya($k->id),
        ));
    }

    public function buka($id = NULL)
    {
        $this->wajib_post();
        $k = $this->_kelas_saya($id);

        if ($this->pertemuan_model->aktif($k->id))
        {
            $this->pesan('warning', 'Masih ada sesi yang dibuka. Tutup dulu sebelum membuka sesi baru.');
            redirect('dosen/mengajar/kelas/'.$k->id);
        }

        $this->form_validation->set_rules('topik', 'Topik', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('durasi', 'Durasi', 'required|in_list['.implode(',', array_keys($this->config->item('durasi_sesi'))).']');

        if ( ! $this->form_validation->run())
        {
            $this->pesan('danger', strip_tags(validation_errors(' ', ' ')));
            redirect('dosen/mengajar/kelas/'.$k->id);
        }

        $sesi = $this->pertemuan_model->buka($k->id, $this->input->post('topik', TRUE), (int) $this->input->post('durasi'));
        $this->pesan('success', 'Pertemuan ke-'.$sesi->ke.' dibuka. Tampilkan kode '.$sesi->kode.' ke mahasiswa.');
        redirect('dosen/mengajar/sesi/'.$sesi->id);
    }

    public function sesi($id = NULL)
    {
        list($sesi, $k) = $this->_sesi_saya($id);
        $daftar = $this->presensi_model->daftar_pertemuan($sesi);

        $this->render('dosen/sesi', array(
            'judul' => 'Pertemuan ke-'.$sesi->ke,
            'sesi' => $sesi,
            'k' => $k,
            'daftar' => $daftar,
            'hadir' => count(array_filter($daftar, function ($d) { return $d->status === 'H'; })),
        ));
    }

    public function status($id = NULL)
    {
        $this->wajib_post();
        list($sesi, $k) = $this->_sesi_saya($id);
        $peserta = $this->kelas_model->id_peserta($k->id);
        $keterangan = (array) $this->input->post('keterangan');
        $diubah = 0;

        foreach ((array) $this->input->post('status') as $mid => $st)
        {
            if ($st === '' || ! isset(Presensi_model::STATUS[$st]) || ! in_array((int) $mid, $peserta, TRUE))
            {
                continue;
            }
            $ket = isset($keterangan[$mid]) ? mb_substr(trim(strip_tags((string) $keterangan[$mid])), 0, 150) : '';
            $this->presensi_model->simpan_status($sesi->id, (int) $mid, $st, $ket);
            $diubah++;
        }

        $this->pesan('success', 'Status presensi disimpan ('.$diubah.' mahasiswa).');
        redirect('dosen/mengajar/sesi/'.$sesi->id);
    }

    public function tutup($id = NULL)
    {
        $this->wajib_post();
        list($sesi) = $this->_sesi_saya($id);
        if ($sesi->status === 'dibuka')
        {
            $this->pertemuan_model->tutup($sesi);
            $this->pesan('success', 'Sesi ditutup. Mahasiswa yang belum presensi otomatis tercatat Alpa.');
        }
        redirect('dosen/mengajar/sesi/'.$sesi->id);
    }

    public function rekap($id = NULL)
    {
        $k = $this->_kelas_saya($id);
        $this->render('dosen/rekap', array(
            'judul' => 'Rekap kehadiran',
            'k' => $k,
            'pertemuan' => array_reverse($this->pertemuan_model->milik_kelas($k->id)),
            'rekap' => $this->presensi_model->rekap_kelas($k->id),
            'matriks' => $this->presensi_model->matriks_kelas($k->id),
            'batas' => $this->config->item('batas_uas'),
        ));
    }

    private function _kelas_saya($id)
    {
        $k = $this->kelas_model->detail((int) $id);
        if ( ! $k || (int) $k->dosen_id !== (int) $this->saya->dosen_id)
        {
            show_404();
        }
        return $k;
    }

    private function _sesi_saya($id)
    {
        $sesi = $this->pertemuan_model->cari((int) $id) OR show_404();
        return array($sesi, $this->_kelas_saya($sesi->kelas_id));
    }
}
