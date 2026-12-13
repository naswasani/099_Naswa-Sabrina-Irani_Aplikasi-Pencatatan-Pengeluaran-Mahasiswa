<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cekdb extends CI_Controller {

    public function index()
    {
        $query = $this->db->query("SELECT 1");

        if ($query) {
            echo "Koneksi database DAUNKU berhasil!";
        }
    }
}