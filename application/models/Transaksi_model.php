<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

    // Mengambil kategori bawaan dan kategori milik pengguna
    public function get_kategori_by_jenis($id_user, $jenis)
    {
        $this->db->group_start();
            $this->db->where('id_user', NULL);
            $this->db->or_where('id_user', $id_user);
        $this->db->group_end();

        return $this->db
            ->where('jenis', $jenis)
            ->order_by('nama_kategori', 'ASC')
            ->get('kategori')
            ->result();
    }

    // Menambahkan transaksi
    public function tambah_transaksi($data)
    {
        return $this->db->insert('transaksi', $data);
    }

    // Mengambil riwayat transaksi berdasarkan jenis
    public function get_transaksi_by_jenis($id_user, $jenis)
    {
        return $this->db
            ->select('transaksi.*, kategori.nama_kategori')
            ->from('transaksi')
            ->join('kategori', 'kategori.id_kategori = transaksi.id_kategori')
            ->where('transaksi.id_user', $id_user)
            ->where('transaksi.jenis_transaksi', $jenis)
            ->order_by('transaksi.tanggal', 'DESC')
            ->order_by('transaksi.id_transaksi', 'DESC')
            ->get()
            ->result();
    }

// Mengambil riwayat transaksi dengan pencarian dan filter
public function get_riwayat($id_user, $keyword = '', $jenis = '', $periode = 'semua')
{
    $this->db
        ->select('transaksi.*, kategori.nama_kategori')
        ->from('transaksi')
        ->join('kategori', 'kategori.id_kategori = transaksi.id_kategori')
        ->where('transaksi.id_user', $id_user);

    // Filter jenis transaksi
    if ($jenis != '') {
        $this->db->where('transaksi.jenis_transaksi', $jenis);
    }

    // Pencarian keterangan atau nama kategori
    if ($keyword != '') {
        $this->db->group_start();
            $this->db->like('transaksi.keterangan', $keyword);
            $this->db->or_like('kategori.nama_kategori', $keyword);
        $this->db->group_end();
    }

    // Filter periode
    if ($periode == 'harian') {

        $this->db->where('transaksi.tanggal', date('Y-m-d'));

    } elseif ($periode == 'mingguan') {

        $this->db->where(
            'YEARWEEK(transaksi.tanggal, 1) = YEARWEEK(CURDATE(), 1)',
            NULL,
            FALSE
        );

    } elseif ($periode == 'bulanan') {

        $this->db->where('MONTH(transaksi.tanggal)', date('m'));
        $this->db->where('YEAR(transaksi.tanggal)', date('Y'));

    } elseif ($periode == 'tahunan') {

        $this->db->where('YEAR(transaksi.tanggal)', date('Y'));

    }

    $this->db->order_by('transaksi.tanggal', 'DESC');
    $this->db->order_by('transaksi.id_transaksi', 'DESC');

    return $this->db->get()->result();
}

// Mengambil satu transaksi milik pengguna
    public function get_transaksi_by_id($id_transaksi, $id_user)
    {
        return $this->db
            ->select('transaksi.*, kategori.nama_kategori')
            ->from('transaksi')
            ->join('kategori', 'kategori.id_kategori = transaksi.id_kategori')
            ->where('transaksi.id_transaksi', $id_transaksi)
            ->where('transaksi.id_user', $id_user)
            ->get()
            ->row();
    }

    // Mengubah transaksi
    public function update_transaksi($id_transaksi, $id_user, $data)
    {
        return $this->db
            ->where('id_transaksi', $id_transaksi)
            ->where('id_user', $id_user)
            ->update('transaksi', $data);
    }

    // Menghapus transaksi
    public function hapus_transaksi($id_transaksi, $id_user)
    {
        return $this->db
            ->where('id_transaksi', $id_transaksi)
            ->where('id_user', $id_user)
            ->delete('transaksi');
    }

// Mengambil ringkasan keuangan pengguna
    public function get_ringkasan($id_user, $periode = 'semua')
    {
        $this->db
            ->select("
                COALESCE(SUM(CASE
                    WHEN jenis_transaksi = 'pemasukan'
                    THEN nominal ELSE 0
                END), 0) AS total_pemasukan,

                COALESCE(SUM(CASE
                    WHEN jenis_transaksi = 'pengeluaran'
                    THEN nominal ELSE 0
                END), 0) AS total_pengeluaran,

                COUNT(id_transaksi) AS jumlah_transaksi
            ", FALSE)
            ->from('transaksi')
            ->where('id_user', $id_user);

        // Filter berdasarkan periode
        if ($periode == 'harian') {

            $this->db->where('tanggal', date('Y-m-d'));

        } elseif ($periode == 'mingguan') {

            $this->db->where(
                'YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1)',
                NULL,
                FALSE
            );

        } elseif ($periode == 'bulanan') {

            $this->db->where('MONTH(tanggal)', date('m'));
            $this->db->where('YEAR(tanggal)', date('Y'));

        } elseif ($periode == 'tahunan') {

            $this->db->where('YEAR(tanggal)', date('Y'));

        }

        $hasil = $this->db->get()->row();

        $hasil->saldo = $hasil->total_pemasukan - $hasil->total_pengeluaran;

        return $hasil;
    }

public function get_grafik_bulanan($id_user)
{
    $hasil = $this->db
        ->select("DATE_FORMAT(tanggal, '%Y-%m') AS bulan", FALSE)
        ->select("SUM(CASE WHEN jenis_transaksi = 'pemasukan' THEN nominal ELSE 0 END) AS pemasukan", FALSE)
        ->select("SUM(CASE WHEN jenis_transaksi = 'pengeluaran' THEN nominal ELSE 0 END) AS pengeluaran", FALSE)
        ->from('transaksi')
        ->where('id_user', $id_user)
        ->where('tanggal >=', date('Y-m-01', strtotime('-11 months')))
        ->where('tanggal <=', date('Y-m-t'))
        ->group_by("DATE_FORMAT(tanggal, '%Y-%m')", FALSE)
        ->get()
        ->result();

    $data_bulanan = array();

    foreach ($hasil as $row) {
        $data_bulanan[$row->bulan] = $row;
    }

    $grafik = array();

    for ($i = 11; $i >= 0; $i--) {
        $tanggal = strtotime("-$i months");
        $bulan = date('Y-m', $tanggal);

        $grafik[] = array(
            'bulan' => date('M Y', $tanggal),
            'pemasukan' => isset($data_bulanan[$bulan])
                ? (float) $data_bulanan[$bulan]->pemasukan : 0,
            'pengeluaran' => isset($data_bulanan[$bulan])
                ? (float) $data_bulanan[$bulan]->pengeluaran : 0
        );
    }

    return $grafik;
}

public function get_transaksi_terbaru($id_user, $limit = 5)
{
    return $this->db
        ->select('transaksi.*, kategori.nama_kategori')
        ->from('transaksi')
        ->join('kategori', 'kategori.id_kategori = transaksi.id_kategori')
        ->where('transaksi.id_user', $id_user)
        ->order_by('transaksi.tanggal', 'DESC')
        ->order_by('transaksi.id_transaksi', 'DESC')
        ->limit($limit)
        ->get()
        ->result();
}

}