<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Pastikan pengguna sudah login
        if (!$this->session->userdata('id_user')) {
            redirect('auth/login');
        }

        $this->load->model('Kategori_model');
        $this->load->library('form_validation');
    }

    // Halaman utama kategori
    public function index()
    {
        $id_user = $this->session->userdata('id_user');

        $data['kategori'] = $this->Kategori_model->get_kategori($id_user);

        $this->load->view('kategori/index', $data);
    }

    // Tambah kategori
    public function tambah()
{
    $this->form_validation->set_rules(
        'nama_kategori',
        'Nama Kategori',
        'required|trim|max_length[100]'
    );

    $this->form_validation->set_rules(
        'jenis',
        'Jenis Kategori',
        'required|in_list[pemasukan,pengeluaran]'
    );

    if ($this->form_validation->run() == TRUE) {

        $nama_kategori = trim($this->input->post('nama_kategori', TRUE));
        $jenis = $this->input->post('jenis', TRUE);
        $id_user = $this->session->userdata('id_user');

        // Mengecek kategori duplikat
        if ($this->Kategori_model->cek_kategori(
            $nama_kategori,
            $jenis,
            $id_user
        )) {
            $this->session->set_flashdata(
                'error',
                'Kategori dengan nama dan jenis tersebut sudah tersedia!'
            );

            redirect('kategori/tambah');
        }

        $data = array(
            'id_user' => $id_user,
            'nama_kategori' => $nama_kategori,
            'jenis' => $jenis
        );

        $this->Kategori_model->tambah_kategori($data);

        $this->session->set_flashdata(
            'success',
            'Kategori berhasil ditambahkan!'
        );

        redirect('kategori');
    }

    $this->load->view('kategori/tambah');
}
    // Edit kategori
    public function edit($id_kategori)
    {
        $id_user = $this->session->userdata('id_user');

        $data['kategori'] = $this->Kategori_model
            ->get_kategori_by_id($id_kategori, $id_user);

        if (!$data['kategori']) {
            show_404();
        }

        $this->form_validation->set_rules(
            'nama_kategori',
            'Nama Kategori',
            'required|trim|max_length[100]'
        );

        $this->form_validation->set_rules(
            'jenis',
            'Jenis Kategori',
            'required|in_list[pemasukan,pengeluaran]'
        );

        if ($this->form_validation->run() == TRUE) {

            $update = array(
                'nama_kategori' => $this->input->post('nama_kategori', TRUE),
                'jenis' => $this->input->post('jenis', TRUE)
            );

            $this->Kategori_model->update_kategori(
                $id_kategori,
                $id_user,
                $update
            );

            $this->session->set_flashdata(
                'success',
                'Kategori berhasil diperbarui!'
            );

            redirect('kategori');
        }

        $this->load->view('kategori/edit', $data);
    }

    // Hapus kategori
    public function hapus($id_kategori)
    {
        $id_user = $this->session->userdata('id_user');

        $kategori = $this->Kategori_model
            ->get_kategori_by_id($id_kategori, $id_user);

        if (!$kategori) {
            show_404();
        }

        if ($this->Kategori_model->kategori_digunakan($id_kategori)) {

            $this->session->set_flashdata(
                'error',
                'Kategori tidak bisa dihapus karena sudah digunakan dalam transaksi.'
            );

            redirect('kategori');
        }

        $this->Kategori_model->hapus_kategori($id_kategori, $id_user);

        $this->session->set_flashdata(
            'success',
            'Kategori berhasil dihapus!'
        );

        redirect('kategori');
    }

}