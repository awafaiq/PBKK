<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends MY_Model
{
    protected $tabel = 'mahasiswa';
    protected $urutan = 'nrp ASC';

    public function aturan()
    {
        return array(
            array('field' => 'nrp', 'label' => 'NRP', 'rules' => 'trim|required|numeric|exact_length[10]|callback__unik_kecuali[nrp]'),
            array('field' => 'nama', 'label' => 'Nama', 'rules' => 'trim|required|min_length[3]|max_length[100]'),
            array('field' => 'gender', 'label' => 'Jenis kelamin', 'rules' => 'required|in_list[L,P]'),
            array('field' => 'angkatan', 'label' => 'Angkatan', 'rules' => 'required|integer|greater_than_equal_to[2018]|less_than_equal_to['.date('Y').']'),
            array('field' => 'email', 'label' => 'Email', 'rules' => 'trim|strtolower|required|valid_email|callback__unik_kecuali[email]'),
        );
    }

    public function daftar($kata = '')
    {
        $this->db->select('m.*, (SELECT COUNT(*) FROM peserta_kelas pk WHERE pk.mahasiswa_id = m.id) AS jumlah_kelas', FALSE)->from('mahasiswa m');
        if ($kata !== '')
        {
            $this->db->group_start()->like('m.nrp', $kata)->or_like('m.nama', $kata)->group_end();
        }
        return $this->db->order_by('m.nrp', 'ASC')->get()->result();
    }

    public function di_bawah_batas($batas, $limit = 8)
    {
        return $this->db->select('m.nrp, m.nama, mk.nama AS matkul, k.nama_kelas, r.hadir, r.total, r.persen')
            ->from('v_rekap_kehadiran r')
            ->join('mahasiswa m', 'm.id = r.mahasiswa_id')
            ->join('kelas k', 'k.id = r.kelas_id')
            ->join('matkul mk', 'mk.id = k.matkul_id')
            ->where('r.total >', 0)
            ->where('r.persen <', $batas)
            ->order_by('r.persen', 'ASC')
            ->limit($limit)
            ->get()->result();
    }
}
