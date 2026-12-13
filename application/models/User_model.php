<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    // Mengecek apakah username sudah digunakan
    public function cek_username($username)
    {
        return $this->db
            ->get_where('users', array('username' => $username))
            ->row();
    }

    // Mendaftarkan pengguna baru
    public function registrasi($data)
    {
        return $this->db->insert('users', $data);
    }

    // Mengambil data pengguna berdasarkan username
    public function get_user($username)
    {
        return $this->db
            ->get_where('users', array('username' => $username))
            ->row();
    }
}