<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('id_user')) {
            redirect('auth/login');
        }

        $this->load->model('Transaksi_model');
    }

    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        // Ringkasan keuangan keseluruhan
        $data['ringkasan_alltime'] =
            $this->Transaksi_model->get_ringkasan($id_user, 'semua');

        // Tiga transaksi terbaru
        $data['transaksi_terbaru'] =
            $this->Transaksi_model->get_transaksi_terbaru($id_user, 3);

        $this->load->view('dashboard/index', $data);
    }
}