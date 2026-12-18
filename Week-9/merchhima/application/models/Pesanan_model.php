<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends MY_Model
{
    protected $tabel = 'pesanan';
    protected $urutan = 'dibuat DESC';

    const STATUS = array(
        'belum_bayar' => array('Menunggu pembayaran', 'warning'),
        'cek_bayar' => array('Menunggu verifikasi', 'info'),
        'lunas' => array('Lunas · diproduksi', 'primary'),
        'ditolak' => array('Pembayaran ditolak', 'danger'),
        'siap_ambil' => array('Siap diambil', 'success'),
        'selesai' => array('Selesai', 'secondary'),
        'batal' => array('Dibatalkan', 'dark'),
    );

    const TRANSISI = array(
        'verifikasi' => array('cek_bayar', 'lunas', 'Verifikasi pembayaran'),
        'tolak' => array('cek_bayar', 'ditolak', 'Tolak bukti'),
        'siap' => array('lunas', 'siap_ambil', 'Tandai siap diambil'),
        'selesai' => array('siap_ambil', 'selesai', 'Tandai sudah diambil'),
    );

    const SAH = array('lunas', 'siap_ambil', 'selesai');

    public function buat($pengguna_id, $batch_id, array $item, $total, $catatan)
    {
        $this->db->trans_start();
        $id = $this->tambah(array(
            'kode' => uniqid('tmp'),
            'pengguna_id' => (int) $pengguna_id,
            'batch_id' => (int) $batch_id,
            'total' => (int) $total,
            'status' => 'belum_bayar',
            'catatan' => $catatan !== '' ? $catatan : NULL,
            'dibuat' => date('Y-m-d H:i:s'),
        ));
        $kode = 'MH'.date('ymd').'-'.str_pad($id, 4, '0', STR_PAD_LEFT);
        $this->ubah($id, array('kode' => $kode));

        foreach ($item as $it)
        {
            $this->db->insert('pesanan_item', array(
                'pesanan_id' => $id,
                'produk_id' => (int) $it->produk->id,
                'ukuran' => $it->ukuran,
                'qty' => (int) $it->qty,
                'harga' => (int) $it->produk->harga,
                'subtotal' => (int) $it->subtotal,
            ));
        }
        $this->db->trans_complete();

        return $this->db->trans_status() ? $kode : FALSE;
    }

    public function cari_kode($kode)
    {
        return $this->db->select('o.*, u.nama AS pembeli, u.email, u.no_wa, b.nama AS batch, b.rekening, b.estimasi_ambil')
            ->from('pesanan o')
            ->join('pengguna u', 'u.id = o.pengguna_id')
            ->join('batch_po b', 'b.id = o.batch_id')
            ->where('o.kode', (string) $kode)
            ->get()->row();
    }

    public function item($pesanan_id)
    {
        return $this->db->select('i.*, p.nama, p.jenis, p.warna')
            ->from('pesanan_item i')->join('produk p', 'p.id = i.produk_id')
            ->where('i.pesanan_id', (int) $pesanan_id)->order_by('i.id', 'ASC')->get()->result();
    }

    public function milik($pengguna_id)
    {
        return $this->db->select('o.*, b.nama AS batch, (SELECT SUM(qty) FROM pesanan_item WHERE pesanan_id = o.id) AS jumlah', FALSE)
            ->from('pesanan o')->join('batch_po b', 'b.id = o.batch_id')
            ->where('o.pengguna_id', (int) $pengguna_id)->order_by('o.dibuat', 'DESC')->get()->result();
    }

    public function daftar_admin($status = '', $batch_id = 0)
    {
        if (isset(self::STATUS[$status])) $this->db->where('o.status', $status);
        if ($batch_id) $this->db->where('o.batch_id', (int) $batch_id);
        return $this->db->select("o.*, u.nama AS pembeli, u.no_wa, b.nama AS batch, (SELECT SUM(qty) FROM pesanan_item WHERE pesanan_id = o.id) AS jumlah", FALSE)
            ->from('pesanan o')->join('pengguna u', 'u.id = o.pengguna_id')->join('batch_po b', 'b.id = o.batch_id')
            ->order_by("CASE WHEN o.status = 'cek_bayar' THEN 0 ELSE 1 END", '', FALSE)
            ->order_by('o.dibuat', 'DESC')
            ->get()->result();
    }

    public function per_status()
    {
        $hasil = array_fill_keys(array_keys(self::STATUS), 0);
        foreach ($this->db->select('status, COUNT(*) AS n')->group_by('status')->get($this->tabel)->result() as $r)
        {
            $hasil[$r->status] = (int) $r->n;
        }
        return $hasil;
    }

    public function pendapatan_sah($batch_id = NULL)
    {
        if ($batch_id) $this->db->where('batch_id', (int) $batch_id);
        $r = $this->db->select_sum('total')->where_in('status', self::SAH)->get($this->tabel)->row();
        return (int) $r->total;
    }

    public function rekap_produksi($batch_id)
    {
        $baris = $this->db->select('p.id, p.nama, p.pakai_ukuran, i.ukuran, SUM(i.qty) AS qty')
            ->from('pesanan_item i')
            ->join('pesanan o', 'o.id = i.pesanan_id')
            ->join('produk p', 'p.id = i.produk_id')
            ->where('o.batch_id', (int) $batch_id)
            ->where_in('o.status', self::SAH)
            ->group_by(array('p.id', 'i.ukuran'))
            ->order_by('p.id', 'ASC')
            ->get()->result();

        $rekap = array();
        foreach ($baris as $b)
        {
            if ( ! isset($rekap[$b->id]))
            {
                $rekap[$b->id] = (object) array('nama' => $b->nama, 'pakai_ukuran' => (bool) $b->pakai_ukuran, 'per_ukuran' => array_fill_keys(Produk_model::UKURAN, 0), 'total' => 0);
            }
            if ($b->ukuran) $rekap[$b->id]->per_ukuran[$b->ukuran] = (int) $b->qty;
            $rekap[$b->id]->total += (int) $b->qty;
        }
        return $rekap;
    }

    public function daftar_ambil($batch_id)
    {
        return $this->db->select("o.kode, o.status, u.nama, u.no_wa, GROUP_CONCAT(p.nama || CASE WHEN i.ukuran IS NULL THEN '' ELSE ' (' || i.ukuran || ')' END || ' x' || i.qty, ', ') AS isi", FALSE)
            ->from('pesanan o')->join('pengguna u', 'u.id = o.pengguna_id')
            ->join('pesanan_item i', 'i.pesanan_id = o.id')->join('produk p', 'p.id = i.produk_id')
            ->where('o.batch_id', (int) $batch_id)->where_in('o.status', self::SAH)
            ->group_by('o.id')->order_by('u.nama', 'ASC')->get()->result();
    }
}
