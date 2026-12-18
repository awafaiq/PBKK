<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pertemuan_model extends MY_Model
{
    protected $tabel = 'pertemuan';
    const ALFABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function milik_kelas($kelas_id)
    {
        return $this->db->select("p.*, COALESCE(SUM(pr.status = 'H'), 0) AS hadir, COUNT(pr.id) AS tercatat", FALSE)
            ->from('pertemuan p')
            ->join('presensi pr', 'pr.pertemuan_id = p.id', 'left')
            ->where('p.kelas_id', (int) $kelas_id)
            ->group_by('p.id')
            ->order_by('p.ke', 'DESC')
            ->get()->result();
    }

    public function aktif($kelas_id)
    {
        return $this->db->get_where($this->tabel, array('kelas_id' => (int) $kelas_id, 'status' => 'dibuka'))->row();
    }

    public function ke_berikutnya($kelas_id)
    {
        $baris = $this->db->select_max('ke')->get_where($this->tabel, array('kelas_id' => (int) $kelas_id))->row();
        return (int) $baris->ke + 1;
    }

    public function buka($kelas_id, $topik, $durasi_menit)
    {
        $sekarang = time();
        $id = $this->tambah(array(
            'kelas_id' => (int) $kelas_id,
            'ke' => $this->ke_berikutnya($kelas_id),
            'tanggal' => date('Y-m-d', $sekarang),
            'topik' => $topik,
            'kode' => $this->_buat_kode(),
            'status' => 'dibuka',
            'dibuka' => date('Y-m-d H:i:s', $sekarang),
            'berakhir' => date('Y-m-d H:i:s', $sekarang + $durasi_menit * 60),
        ));
        return $this->cari($id);
    }

    public function tutup($pertemuan)
    {
        $this->db->trans_start();
        $this->ubah($pertemuan->id, array(
            'status' => 'ditutup',
            'berakhir' => min($pertemuan->berakhir, date('Y-m-d H:i:s')),
        ));
        $this->db->query(
            "INSERT OR IGNORE INTO presensi (pertemuan_id, mahasiswa_id, status) SELECT ?, mahasiswa_id, 'A' FROM peserta_kelas WHERE kelas_id = ?",
            array((int) $pertemuan->id, (int) $pertemuan->kelas_id)
        );
        $this->db->trans_complete();
    }

    public function tutup_kedaluwarsa()
    {
        $lewat = $this->db->where('status', 'dibuka')->where('berakhir <', date('Y-m-d H:i:s'))->get($this->tabel)->result();
        foreach ($lewat as $p)
        {
            $this->tutup($p);
        }
    }

    public function cari_kode_aktif($kode)
    {
        return $this->db->where('kode', strtoupper(trim($kode)))
            ->where('status', 'dibuka')
            ->where('berakhir >=', date('Y-m-d H:i:s'))
            ->get($this->tabel)->row();
    }

    public function aktif_untuk_mahasiswa($mahasiswa_id)
    {
        $mid = (int) $mahasiswa_id;
        return $this->db->select('p.*, mk.nama AS matkul, k.nama_kelas, k.ruang, d.nama AS dosen, pr.status AS status_saya')
            ->from('pertemuan p')
            ->join('kelas k', 'k.id = p.kelas_id')
            ->join('matkul mk', 'mk.id = k.matkul_id')
            ->join('dosen d', 'd.id = k.dosen_id')
            ->join('peserta_kelas pk', 'pk.kelas_id = k.id AND pk.mahasiswa_id = '.$mid)
            ->join('presensi pr', 'pr.pertemuan_id = p.id AND pr.mahasiswa_id = '.$mid, 'left')
            ->where('p.status', 'dibuka')
            ->where('p.berakhir >=', date('Y-m-d H:i:s'))
            ->get()->result();
    }

    public function semua_aktif()
    {
        return $this->db->select('p.*, mk.nama AS matkul, k.nama_kelas, k.ruang, d.nama AS dosen')
            ->from('pertemuan p')
            ->join('kelas k', 'k.id = p.kelas_id')
            ->join('matkul mk', 'mk.id = k.matkul_id')
            ->join('dosen d', 'd.id = k.dosen_id')
            ->where('p.status', 'dibuka')
            ->get()->result();
    }

    private function _buat_kode()
    {
        do
        {
            $kode = '';
            for ($i = 0; $i < 6; $i++)
            {
                $kode .= self::ALFABET[random_int(0, strlen(self::ALFABET) - 1)];
            }
            $bentrok = $this->db->where(array('kode' => $kode, 'status' => 'dibuka'))->count_all_results($this->tabel);
        }
        while ($bentrok);

        return $kode;
    }
}
