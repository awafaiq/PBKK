<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_model extends MY_Model
{
    protected $tabel = 'kelas';

    public function aturan()
    {
        $hari = implode(',', $this->config->item('hari'));
        return array(
            array('field' => 'matkul_id', 'label' => 'Mata kuliah', 'rules' => 'required|is_natural_no_zero'),
            array('field' => 'dosen_id', 'label' => 'Dosen', 'rules' => 'required|is_natural_no_zero'),
            array('field' => 'nama_kelas', 'label' => 'Nama kelas', 'rules' => 'trim|strtoupper|required|alpha|max_length[2]|callback__kelas_unik'),
            array('field' => 'hari', 'label' => 'Hari', 'rules' => 'required|in_list['.$hari.']'),
            array('field' => 'jam_mulai', 'label' => 'Jam mulai', 'rules' => array('required', 'regex_match[/^([01][0-9]|2[0-3]):[0-5][0-9]$/]')),
            array('field' => 'jam_selesai', 'label' => 'Jam selesai', 'rules' => array('required', 'regex_match[/^([01][0-9]|2[0-3]):[0-5][0-9]$/]', 'callback__setelah_jam_mulai')),
            array('field' => 'ruang', 'label' => 'Ruang', 'rules' => 'trim|required|max_length[20]'),
        );
    }

    private function _dasar()
    {
        return $this->db->select('k.*, mk.kode, mk.nama AS matkul, mk.sks, d.nama AS dosen, (SELECT COUNT(*) FROM peserta_kelas pk WHERE pk.kelas_id = k.id) AS jumlah_peserta', FALSE)
            ->from('kelas k')
            ->join('matkul mk', 'mk.id = k.matkul_id')
            ->join('dosen d', 'd.id = k.dosen_id');
    }

    public function daftar()
    {
        return $this->_dasar()->order_by('mk.kode', 'ASC')->order_by('k.nama_kelas', 'ASC')->get()->result();
    }

    public function detail($id)
    {
        return $this->_dasar()->where('k.id', (int) $id)->get()->row();
    }

    public function milik_dosen($dosen_id)
    {
        $kelas = $this->_dasar()->where('k.dosen_id', (int) $dosen_id)->order_by('k.jam_mulai', 'ASC')->get()->result();
        $urutan = array_flip($this->config->item('hari'));
        usort($kelas, function ($a, $b) use ($urutan) { return $urutan[$a->hari] - $urutan[$b->hari]; });
        return $kelas;
    }

    public function milik_mahasiswa($mahasiswa_id)
    {
        return $this->_dasar()
            ->join('peserta_kelas p', 'p.kelas_id = k.id')
            ->where('p.mahasiswa_id', (int) $mahasiswa_id)
            ->order_by('k.jam_mulai', 'ASC')
            ->get()->result();
    }

    public function kombinasi_ada($matkul_id, $nama_kelas, $kecuali_id = NULL)
    {
        $this->db->where(array('matkul_id' => (int) $matkul_id, 'nama_kelas' => $nama_kelas));
        if ($kecuali_id) $this->db->where('id !=', (int) $kecuali_id);
        return $this->db->count_all_results($this->tabel) > 0;
    }

    public function id_peserta($kelas_id)
    {
        return array_map('intval', array_column($this->db->select('mahasiswa_id')->get_where('peserta_kelas', array('kelas_id' => (int) $kelas_id))->result_array(), 'mahasiswa_id'));
    }

    public function is_peserta($kelas_id, $mahasiswa_id)
    {
        return $this->db->where(array('kelas_id' => (int) $kelas_id, 'mahasiswa_id' => (int) $mahasiswa_id))->count_all_results('peserta_kelas') > 0;
    }

    public function simpan_peserta($kelas_id, array $mahasiswa_ids)
    {
        $this->db->trans_start();
        $this->db->delete('peserta_kelas', array('kelas_id' => (int) $kelas_id));
        foreach (array_unique(array_map('intval', $mahasiswa_ids)) as $mid)
        {
            $this->db->insert('peserta_kelas', array('kelas_id' => (int) $kelas_id, 'mahasiswa_id' => $mid));
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function punya_pertemuan($kelas_id)
    {
        return $this->db->where('kelas_id', (int) $kelas_id)->count_all_results('pertemuan') > 0;
    }
}
