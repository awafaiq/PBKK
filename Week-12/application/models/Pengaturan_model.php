<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengaturan_model extends CI_Model
{
    const BAWAAN = array(
        'ongkir_flat' => '15000',
        'gratis_ongkir_min' => '300000',
        'rekening' => 'BCA 1234567890 a.n. ShopEase',
        'batas_bayar_jam' => '24',
    );

    private $cache = NULL;

    public function semua()
    {
        if ($this->cache === NULL)
        {
            $this->cache = self::BAWAAN;
            foreach ($this->db->get('pengaturan')->result() as $r)
            {
                $this->cache[$r->kunci] = $r->nilai;
            }
        }
        return $this->cache;
    }

    public function simpan(array $data)
    {
        $this->db->trans_start();
        foreach ($data as $kunci => $nilai)
        {
            if ( ! array_key_exists($kunci, self::BAWAAN)) continue;
            $this->db->delete('pengaturan', array('kunci' => $kunci));
            $this->db->insert('pengaturan', array('kunci' => $kunci, 'nilai' => (string) $nilai));
        }
        $this->db->trans_complete();
        $this->cache = NULL;
        return $this->db->trans_status();
    }

    public function ongkir($subtotal)
    {
        $a = $this->semua();
        return $subtotal >= (int) $a['gratis_ongkir_min'] ? 0 : (int) $a['ongkir_flat'];
    }
}
