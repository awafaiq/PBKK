<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_masuk_model extends CI_Model
{
    private $tabel = 'log_masuk';

    public function catat($email, $hasil, $pengguna_id = NULL)
    {
        $this->db->insert($this->tabel, array(
            'pengguna_id' => $pengguna_id,
            'email' => strtolower(trim((string) $email)),
            'hasil' => $hasil,
            'ip' => $this->input->ip_address(),
            'perangkat' => substr((string) $this->input->user_agent(), 0, 255),
            'waktu' => date('Y-m-d H:i:s'),
        ));
    }

    public function milik($pengguna_id, $limit = 5)
    {
        return $this->db->where('pengguna_id', (int) $pengguna_id)
            ->order_by('waktu', 'DESC')
            ->limit($limit)
            ->get($this->tabel)->result();
    }

    public function terbaru($limit = 15)
    {
        return $this->db->select('l.*, p.nama')
            ->from($this->tabel.' l')
            ->join('pengguna p', 'p.id = l.pengguna_id', 'left')
            ->order_by('l.waktu', 'DESC')
            ->order_by('l.id', 'DESC')
            ->limit($limit)
            ->get()->result();
    }

    public function gagal_sejak($waktu)
    {
        return $this->db->where('hasil !=', 'berhasil')->where('waktu >=', $waktu)->count_all_results($this->tabel);
    }
}
