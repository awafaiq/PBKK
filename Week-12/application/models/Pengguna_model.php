<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengguna_model extends CI_Model
{
    private $tabel = 'pengguna';

    public function cari($id)
    {
        return $this->db->get_where($this->tabel, array('id' => (int) $id))->row();
    }

    public function cari_email($email)
    {
        return $this->db->get_where($this->tabel, array('email' => $this->_rapikan_email($email)))->row();
    }

    public function daftar(array $data)
    {
        $this->db->insert($this->tabel, array(
            'nama' => trim($data['nama']),
            'email' => $this->_rapikan_email($data['email']),
            'hp' => trim($data['hp']),
            'sandi_hash' => password_hash($data['sandi'], PASSWORD_DEFAULT),
            'peran' => 'pelanggan',
            'aktif' => 1,
            'dibuat' => date('Y-m-d H:i:s'),
        ));
        return $this->db->insert_id();
    }

    public function coba_masuk($email, $sandi)
    {
        $pengguna = $this->cari_email($email);
        if ( ! $pengguna)
        {
            return array('hasil' => 'salah', 'pengguna' => NULL);
        }

        if ($pengguna->kunci_sampai && strtotime($pengguna->kunci_sampai) > time())
        {
            return array('hasil' => 'terkunci', 'pengguna' => $pengguna, 'menit' => (int) ceil((strtotime($pengguna->kunci_sampai) - time()) / 60));
        }

        if ( ! password_verify($sandi, $pengguna->sandi_hash))
        {
            return $this->_catat_gagal($pengguna);
        }

        if ( ! $pengguna->aktif)
        {
            return array('hasil' => 'nonaktif', 'pengguna' => $pengguna);
        }

        $this->tandai_masuk($pengguna->id);
        if (password_needs_rehash($pengguna->sandi_hash, PASSWORD_DEFAULT))
        {
            $this->ganti_sandi($pengguna->id, $sandi);
        }

        return array('hasil' => 'berhasil', 'pengguna' => $pengguna);
    }

    public function tandai_masuk($id)
    {
        return $this->db->update($this->tabel, array(
            'gagal_masuk' => 0,
            'kunci_sampai' => NULL,
            'masuk_terakhir' => date('Y-m-d H:i:s'),
        ), array('id' => (int) $id));
    }

    public function ubah_profil($id, array $data)
    {
        return $this->db->update($this->tabel, array(
            'nama' => trim($data['nama']),
            'hp' => trim($data['hp']),
            'alamat' => trim($data['alamat']) !== '' ? trim($data['alamat']) : NULL,
            'diubah' => date('Y-m-d H:i:s'),
        ), array('id' => (int) $id));
    }

    public function ganti_sandi($id, $sandi_baru)
    {
        return $this->db->update($this->tabel, array(
            'sandi_hash' => password_hash($sandi_baru, PASSWORD_DEFAULT),
            'diubah' => date('Y-m-d H:i:s'),
        ), array('id' => (int) $id));
    }

    public function ubah_peran($id, $peran)
    {
        return $this->db->update($this->tabel, array('peran' => $peran, 'diubah' => date('Y-m-d H:i:s')), array('id' => (int) $id));
    }

    public function ubah_status($id, $aktif)
    {
        return $this->db->update($this->tabel, array('aktif' => $aktif ? 1 : 0, 'diubah' => date('Y-m-d H:i:s')), array('id' => (int) $id));
    }

    public function daftar_pengguna($kata = '', $peran = '')
    {
        $this->db->select('id, nama, email, hp, peran, aktif, kunci_sampai, masuk_terakhir, dibuat');
        if ($kata !== '')
        {
            $this->db->group_start()->like('nama', $kata)->or_like('email', $kata)->group_end();
        }
        if ($peran !== '')
        {
            $this->db->where('peran', $peran);
        }
        return $this->db->order_by('dibuat', 'DESC')->get($this->tabel)->result();
    }

    public function terbaru($peran, $limit = 5)
    {
        return $this->db->select('id, nama, email, hp, dibuat, masuk_terakhir')
            ->where('peran', $peran)
            ->order_by('dibuat', 'DESC')
            ->limit($limit)
            ->get($this->tabel)->result();
    }

    public function jumlah_per_peran()
    {
        $hasil = array('pelanggan' => 0, 'staf' => 0, 'admin' => 0);
        $baris = $this->db->select('peran, COUNT(*) AS jumlah')->group_by('peran')->get($this->tabel)->result();
        foreach ($baris as $b)
        {
            $hasil[$b->peran] = (int) $b->jumlah;
        }
        return $hasil;
    }

    public function jumlah_nonaktif()
    {
        return $this->db->where('aktif', 0)->count_all_results($this->tabel);
    }

    private function _catat_gagal($pengguna)
    {
        $batas = (int) $this->config->item('batas_gagal_masuk');
        $gagal = (int) $pengguna->gagal_masuk + 1;

        if ($gagal >= $batas)
        {
            $menit = (int) $this->config->item('lama_kunci_menit');
            $this->db->update($this->tabel, array(
                'gagal_masuk' => 0,
                'kunci_sampai' => date('Y-m-d H:i:s', time() + $menit * 60),
            ), array('id' => $pengguna->id));
            return array('hasil' => 'terkunci', 'pengguna' => $pengguna, 'menit' => $menit, 'baru_dikunci' => TRUE);
        }

        $this->db->update($this->tabel, array('gagal_masuk' => $gagal), array('id' => $pengguna->id));
        return array('hasil' => 'salah', 'pengguna' => $pengguna, 'sisa' => $batas - $gagal);
    }

    private function _rapikan_email($email)
    {
        return strtolower(trim((string) $email));
    }
}
