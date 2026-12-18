<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Presensi_model extends MY_Model
{
    protected $tabel = 'presensi';
    const STATUS = array('H' => 'Hadir', 'I' => 'Izin', 'S' => 'Sakit', 'A' => 'Alpa');

    public function sudah($pertemuan_id, $mahasiswa_id)
    {
        return $this->db->where(array('pertemuan_id' => (int) $pertemuan_id, 'mahasiswa_id' => (int) $mahasiswa_id))->count_all_results($this->tabel) > 0;
    }

    public function catat_hadir($pertemuan_id, $mahasiswa_id)
    {
        return $this->tambah(array(
            'pertemuan_id' => (int) $pertemuan_id,
            'mahasiswa_id' => (int) $mahasiswa_id,
            'status' => 'H',
            'waktu' => date('Y-m-d H:i:s'),
        ));
    }

    public function simpan_status($pertemuan_id, $mahasiswa_id, $status, $keterangan)
    {
        $ada = $this->db->get_where($this->tabel, array('pertemuan_id' => (int) $pertemuan_id, 'mahasiswa_id' => (int) $mahasiswa_id))->row();
        $data = array('status' => $status, 'keterangan' => $keterangan !== '' ? $keterangan : NULL);

        if ($ada)
        {
            if ($status === 'H' && ! $ada->waktu) $data['waktu'] = date('Y-m-d H:i:s');
            return $this->ubah($ada->id, $data);
        }

        $data['pertemuan_id'] = (int) $pertemuan_id;
        $data['mahasiswa_id'] = (int) $mahasiswa_id;
        $data['waktu'] = $status === 'H' ? date('Y-m-d H:i:s') : NULL;
        return $this->tambah($data);
    }

    public function daftar_pertemuan($pertemuan)
    {
        return $this->db->select('m.id, m.nrp, m.nama, pr.status, pr.waktu, pr.keterangan')
            ->from('peserta_kelas pk')
            ->join('mahasiswa m', 'm.id = pk.mahasiswa_id')
            ->join('presensi pr', 'pr.mahasiswa_id = m.id AND pr.pertemuan_id = '.(int) $pertemuan->id, 'left')
            ->where('pk.kelas_id', (int) $pertemuan->kelas_id)
            ->order_by('m.nrp', 'ASC')
            ->get()->result();
    }

    public function rekap_kelas($kelas_id)
    {
        return $this->db->select('m.id, m.nrp, m.nama, r.*')
            ->from('v_rekap_kehadiran r')
            ->join('mahasiswa m', 'm.id = r.mahasiswa_id')
            ->where('r.kelas_id', (int) $kelas_id)
            ->order_by('m.nrp', 'ASC')
            ->get()->result();
    }

    public function matriks_kelas($kelas_id)
    {
        $hasil = array();
        $baris = $this->db->select('pr.mahasiswa_id, pr.pertemuan_id, pr.status')
            ->from('presensi pr')
            ->join('pertemuan p', 'p.id = pr.pertemuan_id')
            ->where('p.kelas_id', (int) $kelas_id)
            ->get()->result();
        foreach ($baris as $b)
        {
            $hasil[$b->mahasiswa_id][$b->pertemuan_id] = $b->status;
        }
        return $hasil;
    }

    public function rekap_mahasiswa($mahasiswa_id)
    {
        return $this->db->select('r.*, k.nama_kelas, mk.kode, mk.nama AS matkul, d.nama AS dosen')
            ->from('v_rekap_kehadiran r')
            ->join('kelas k', 'k.id = r.kelas_id')
            ->join('matkul mk', 'mk.id = k.matkul_id')
            ->join('dosen d', 'd.id = k.dosen_id')
            ->where('r.mahasiswa_id', (int) $mahasiswa_id)
            ->order_by('mk.kode', 'ASC')
            ->get()->result();
    }

    public function riwayat_mahasiswa($mahasiswa_id, $limit = 15)
    {
        return $this->db->select('pr.*, p.ke, p.tanggal, p.topik, mk.nama AS matkul')
            ->from('presensi pr')
            ->join('pertemuan p', 'p.id = pr.pertemuan_id')
            ->join('kelas k', 'k.id = p.kelas_id')
            ->join('matkul mk', 'mk.id = k.matkul_id')
            ->where('pr.mahasiswa_id', (int) $mahasiswa_id)
            ->order_by('p.tanggal', 'DESC')
            ->order_by('p.id', 'DESC')
            ->limit($limit)
            ->get()->result();
    }
}
