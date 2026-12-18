<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    const STATUS = array(
        'menunggu_bayar' => array('Menunggu pembayaran', 'warning'),
        'menunggu_verifikasi' => array('Menunggu verifikasi', 'info'),
        'diproses' => array('Diproses gudang', 'primary'),
        'dikirim' => array('Dikirim', 'success'),
        'selesai' => array('Selesai', 'secondary'),
        'dibatalkan' => array('Dibatalkan', 'dark'),
    );

    const TRANSISI = array(
        'kirim_bukti' => array(array('menunggu_bayar'), 'menunggu_verifikasi', array('pelanggan'), 'Kirim bukti bayar'),
        'terima_bayar' => array(array('menunggu_verifikasi'), 'diproses', array('admin'), 'Terima pembayaran'),
        'tolak_bayar' => array(array('menunggu_verifikasi'), 'menunggu_bayar', array('admin'), 'Tolak bukti'),
        'kirim' => array(array('diproses'), 'dikirim', array('staf', 'admin'), 'Kirim + input resi'),
        'terima_barang' => array(array('dikirim'), 'selesai', array('pelanggan', 'staf', 'admin'), 'Pesanan diterima'),
        'batal' => array(array('menunggu_bayar'), 'dibatalkan', array('pelanggan', 'admin'), 'Batalkan pesanan'),
        'batal_admin' => array(array('menunggu_verifikasi', 'diproses'), 'dibatalkan', array('admin'), 'Batalkan & kembalikan stok'),
    );

    public static function boleh($aksi, $status, $peran)
    {
        $t = self::TRANSISI[$aksi];
        return in_array($status, $t[0], TRUE) && in_array($peran, $t[2], TRUE);
    }

    public static function aksi_untuk($status, $peran)
    {
        $hasil = array();
        foreach (array_keys(self::TRANSISI) as $aksi)
        {
            if (self::boleh($aksi, $status, $peran)) $hasil[] = $aksi;
        }
        return $hasil;
    }

    public function buat($pengguna, $alamat, array $keranjang, $catatan)
    {
        $this->load->model(array('katalog_model', 'pengaturan_model'));
        $this->katalog_model->lupakan();

        $this->db->trans_start();
        $item = array();
        $subtotal = 0;
        foreach ($keranjang as $slug => $qty)
        {
            $p = $this->katalog_model->by_slug($slug);
            $qty = (int) $qty;
            if ( ! $p || ! $p->bisa_dibeli || $qty < 1 || $qty > $p->stok)
            {
                $this->db->trans_complete();
                return array(FALSE, $p ? $p->nama.' tersisa '.$p->stok.' pcs atau sudah tidak bisa dipesan.' : 'Ada produk yang sudah tidak tersedia.');
            }
            $item[] = array($p, $qty);
            $subtotal += $p->harga_akhir * $qty;
        }

        $ongkir = $this->pengaturan_model->ongkir($subtotal);
        $this->db->insert('pesanan', array(
            'kode' => uniqid('tmp'),
            'pengguna_id' => (int) $pengguna->id,
            'penerima' => $alamat->penerima,
            'hp' => $alamat->hp,
            'alamat_kirim' => $alamat->alamat.', '.$alamat->kota.' '.$alamat->kode_pos,
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'total' => $subtotal + $ongkir,
            'status' => 'menunggu_bayar',
            'catatan' => $catatan !== '' ? $catatan : NULL,
            'dibuat' => date('Y-m-d H:i:s'),
        ));
        $id = $this->db->insert_id();
        $kode = 'SE'.date('ymd').'-'.str_pad($id, 4, '0', STR_PAD_LEFT);
        $this->db->update('pesanan', array('kode' => $kode), array('id' => $id));

        foreach ($item as $it)
        {
            list($p, $qty) = $it;
            $this->db->insert('pesanan_item', array(
                'pesanan_id' => $id,
                'produk_id' => (int) $p->id,
                'nama' => $p->nama,
                'harga' => $p->harga_akhir,
                'qty' => $qty,
                'subtotal' => $p->harga_akhir * $qty,
            ));
            $this->db->set('stok', 'stok - '.$qty, FALSE)->set('terjual', 'terjual + '.$qty, FALSE)->where('id', (int) $p->id)->update('produk');
        }
        $this->_catat($id, NULL, 'menunggu_bayar', $pengguna->id, 'Pesanan dibuat');
        $this->db->trans_complete();

        return $this->db->trans_status() ? array(TRUE, $kode) : array(FALSE, 'Pesanan gagal disimpan.');
    }

    public function pindah($pesanan, $aksi, $pengguna, $catatan = '', array $tambahan = array())
    {
        if ( ! isset(self::TRANSISI[$aksi]) || ! self::boleh($aksi, $pesanan->status, $pengguna->peran))
        {
            return FALSE;
        }
        $ke = self::TRANSISI[$aksi][1];

        $this->db->trans_start();
        $this->db->update('pesanan', array_merge($tambahan, array('status' => $ke)), array('id' => (int) $pesanan->id, 'status' => $pesanan->status));
        if ($ke === 'dibatalkan')
        {
            foreach ($this->item($pesanan->id) as $it)
            {
                $this->db->set('stok', 'stok + '.(int) $it->qty, FALSE)->set('terjual', 'terjual - '.(int) $it->qty, FALSE)->where('id', (int) $it->produk_id)->update('produk');
            }
        }
        $this->_catat($pesanan->id, $pesanan->status, $ke, $pengguna->id, $catatan);
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function cari_kode($kode)
    {
        return $this->db->select('o.*, u.nama AS pembeli, u.email')
            ->from('pesanan o')->join('pengguna u', 'u.id = o.pengguna_id')
            ->where('o.kode', (string) $kode)->get()->row();
    }

    public function item($pesanan_id)
    {
        return $this->db->select('i.*, p.slug, p.warna, p.foto, k.slug AS kategori')
            ->from('pesanan_item i')->join('produk p', 'p.id = i.produk_id')->join('kategori k', 'k.id = p.kategori_id')
            ->where('i.pesanan_id', (int) $pesanan_id)->order_by('i.id', 'ASC')->get()->result();
    }

    public function riwayat($pesanan_id)
    {
        return $this->db->select('r.*, u.nama, u.peran')
            ->from('pesanan_riwayat r')->join('pengguna u', 'u.id = r.pengguna_id', 'left')
            ->where('r.pesanan_id', (int) $pesanan_id)->order_by('r.id', 'ASC')->get()->result();
    }

    public function milik($pengguna_id)
    {
        return $this->db->select('o.*, (SELECT SUM(qty) FROM pesanan_item WHERE pesanan_id = o.id) AS jumlah', FALSE)
            ->from('pesanan o')->where('o.pengguna_id', (int) $pengguna_id)->order_by('o.id', 'DESC')->get()->result();
    }

    public function daftar(array $status = array())
    {
        if ($status) $this->db->where_in('o.status', $status);
        return $this->db->select('o.*, u.nama AS pembeli, (SELECT SUM(qty) FROM pesanan_item WHERE pesanan_id = o.id) AS jumlah', FALSE)
            ->from('pesanan o')->join('pengguna u', 'u.id = o.pengguna_id')
            ->order_by('o.id', 'DESC')->get()->result();
    }

    public function per_status()
    {
        $hasil = array_fill_keys(array_keys(self::STATUS), 0);
        foreach ($this->db->select('status, COUNT(*) AS n')->group_by('status')->get('pesanan')->result() as $r)
        {
            $hasil[$r->status] = (int) $r->n;
        }
        return $hasil;
    }

    public function omzet()
    {
        $r = $this->db->select_sum('total')->where_in('status', array('diproses', 'dikirim', 'selesai'))->get('pesanan')->row();
        return (int) $r->total;
    }

    private function _catat($pesanan_id, $dari, $ke, $pengguna_id, $catatan)
    {
        $this->db->insert('pesanan_riwayat', array(
            'pesanan_id' => (int) $pesanan_id,
            'dari' => $dari,
            'ke' => $ke,
            'pengguna_id' => $pengguna_id,
            'catatan' => $catatan !== '' ? mb_substr($catatan, 0, 255) : NULL,
            'waktu' => date('Y-m-d H:i:s'),
        ));
    }
}
