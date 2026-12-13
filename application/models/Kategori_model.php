<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

    // Mengambil kategori bawaan dan kategori milik pengguna
    public function get_kategori($id_user)
    {
        $this->db->group_start();
            $this->db->where('id_user', NULL);
            $this->db->or_where('id_user', $id_user);
        $this->db->group_end();

        $this->db->order_by('jenis', 'ASC');
        $this->db->order_by('nama_kategori', 'ASC');

        return $this->db->get('kategori')->result();
    }

    // Mengambil satu kategori milik pengguna
    public function get_kategori_by_id($id_kategori, $id_user)
    {
        return $this->db
            ->where('id_kategori', $id_kategori)
            ->where('id_user', $id_user)
            ->get('kategori')
            ->row();
    }

    // Menambahkan kategori baru
    public function tambah_kategori($data)
    {
        return $this->db->insert('kategori', $data);
    }

    // Mengubah kategori
    public function update_kategori($id_kategori, $id_user, $data)
    {
        return $this->db
            ->where('id_kategori', $id_kategori)
            ->where('id_user', $id_user)
            ->update('kategori', $data);
    }

    // Menghapus kategori
    public function hapus_kategori($id_kategori, $id_user)
    {
        return $this->db
            ->where('id_kategori', $id_kategori)
            ->where('id_user', $id_user)
            ->delete('kategori');
    }

    // Mengecek kategori duplikat
    public function cek_kategori($nama_kategori, $jenis, $id_user)
    {
        $this->db->group_start();
            $this->db->where('id_user', NULL);
            $this->db->or_where('id_user', $id_user);
        $this->db->group_end();

        $this->db->where('LOWER(nama_kategori)', strtolower(trim($nama_kategori)));
        $this->db->where('jenis', $jenis);

        return $this->db->count_all_results('kategori') > 0;
    }

    // Mengecek apakah kategori sudah digunakan dalam transaksi
    public function kategori_digunakan($id_kategori)
    {
        return $this->db
            ->where('id_kategori', $id_kategori)
            ->count_all_results('transaksi') > 0;
    }
}