<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kuliah extends Mahasiswa_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('kelas_model', 'pertemuan_model', 'presensi_model', 'mahasiswa_model'));
        $this->pertemuan_model->tutup_kedaluwarsa();
    }

    public function index()
    {
        $mid = $this->saya->mahasiswa_id;
        $hari = hari_id();
        $kelas = $this->kelas_model->milik_mahasiswa($mid);

        $this->render('mahasiswa/index', array(
            'judul' => 'Beranda mahasiswa',
            'mhs' => $this->mahasiswa_model->cari($mid),
            'sesi_aktif' => $this->pertemuan_model->aktif_untuk_mahasiswa($mid),
            'hari_ini' => $hari,
            'jadwal_hari_ini' => array_values(array_filter($kelas, function ($k) use ($hari) { return $k->hari === $hari; })),
            'rekap' => $this->presensi_model->rekap_mahasiswa($mid),
            'batas' => $this->config->item('batas_uas'),
        ));
    }

    public function jadwal()
    {
        $per_hari = array_fill_keys($this->config->item('hari'), array());
        foreach ($this->kelas_model->milik_mahasiswa($this->saya->mahasiswa_id) as $k)
        {
            $per_hari[$k->hari][] = $k;
        }

        $this->render('mahasiswa/jadwal', array(
            'judul' => 'Jadwal mingguan',
            'per_hari' => $per_hari,
            'hari_ini' => hari_id(),
        ));
    }

    public function riwayat()
    {
        $this->render('mahasiswa/riwayat', array(
            'judul' => 'Riwayat presensi',
            'riwayat' => $this->presensi_model->riwayat_mahasiswa($this->saya->mahasiswa_id, 50),
        ));
    }

    public function presensi()
    {
        $this->wajib_post();
        $this->form_validation->set_rules('kode', 'Kode presensi', 'trim|strtoupper|required|alpha_numeric|exact_length[6]');

        if ( ! $this->form_validation->run())
        {
            $this->pesan('danger', strip_tags(form_error('kode')));
            redirect('mahasiswa');
        }

        $mid = $this->saya->mahasiswa_id;
        $sesi = $this->pertemuan_model->cari_kode_aktif($this->input->post('kode'));

        if ( ! $sesi)
        {
            $this->pesan('danger', 'Kode tidak ditemukan atau sesi presensi sudah ditutup.');
        }
        elseif ( ! $this->kelas_model->is_peserta($sesi->kelas_id, $mid))
        {
            $this->pesan('danger', 'Kamu bukan peserta kelas untuk kode tersebut.');
        }
        elseif ($this->presensi_model->sudah($sesi->id, $mid))
        {
            $this->pesan('info', 'Kamu sudah tercatat pada pertemuan ini.');
        }
        else
        {
            $this->presensi_model->catat_hadir($sesi->id, $mid);
            $k = $this->kelas_model->detail($sesi->kelas_id);
            $this->pesan('success', 'Presensi berhasil! Kamu tercatat hadir di '.$k->matkul.' pertemuan ke-'.$sesi->ke.' pukul '.date('H.i').'.');
        }
        redirect('mahasiswa');
    }

    public function sandi()
    {
        $this->wajib_post();
        $this->form_validation->set_rules('sandi_lama', 'Kata sandi lama', 'required|callback__cek_sandi_lama');
        $this->form_validation->set_rules('sandi_baru', 'Kata sandi baru', 'required|min_length[8]|differs[sandi_lama]');
        $this->form_validation->set_rules('sandi_ulang', 'Ulangi kata sandi', 'required|matches[sandi_baru]');

        if ($this->form_validation->run())
        {
            $this->pengguna_model->ganti_sandi($this->saya->id, $this->input->post('sandi_baru'));
            $this->pesan('success', 'Kata sandi berhasil diganti.');
        }
        else
        {
            $this->pesan('danger', strip_tags(validation_errors(' ', ' ')));
        }
        redirect('mahasiswa');
    }

    public function _cek_sandi_lama($sandi)
    {
        if ( ! password_verify((string) $sandi, $this->saya->sandi_hash))
        {
            $this->form_validation->set_message('_cek_sandi_lama', '{field} salah.');
            return FALSE;
        }
        return TRUE;
    }
}
