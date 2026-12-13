<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Pastikan pengguna sudah login
        if (!$this->session->userdata('id_user')) {
            redirect('auth/login');
        }

        $this->load->model('Transaksi_model');
        $this->load->library('form_validation');
        $this->load->model('Kategori_model');
    }

// HALAMAN TAMBAH TRANSAKSI
    public function tambah()
    {
        $data['kategori_pemasukan'] =
            $this->Transaksi_model->get_kategori_by_jenis(
                $this->session->userdata('id_user'),
                'pemasukan'
            );

        $data['kategori_pengeluaran'] =
            $this->Transaksi_model->get_kategori_by_jenis(
                $this->session->userdata('id_user'),
                'pengeluaran'
            );

        $this->load->view('transaksi/tambah', $data);
    }

    // PROSES SIMPAN TRANSAKSI
    public function simpan()
    {
        $id_user = $this->session->userdata('id_user');

        $jenis = $this->input->post('jenis_transaksi', TRUE);

        if (!in_array($jenis, array('pemasukan', 'pengeluaran'))) {
            $this->session->set_flashdata(
                'error',
                'Jenis transaksi tidak valid.'
            );
            redirect('transaksi/tambah');
            return;
        }

        $this->form_validation->set_rules(
            'id_kategori',
            'Kategori',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'tanggal',
            'Tanggal',
            'required'
        );

        $this->form_validation->set_rules(
            'keterangan',
            'Keterangan',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'nominal',
            'Nominal',
            'required|numeric|greater_than[0]'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );
            redirect('transaksi/tambah');
            return;
        }

        $id_kategori = $this->input->post('id_kategori');

        // Pastikan kategori sesuai jenis dan milik pengguna
        $kategori_valid = $this->db
            ->group_start()
                ->where('id_user', NULL)
                ->or_where('id_user', $id_user)
            ->group_end()
            ->where('id_kategori', $id_kategori)
            ->where('jenis', $jenis)
            ->get('kategori')
            ->row();

        if (!$kategori_valid) {
            $this->session->set_flashdata(
                'error',
                'Kategori tidak valid.'
            );
            redirect('transaksi/tambah');
            return;
        }

        $data = array(
            'id_user' => $id_user,
            'id_kategori' => $id_kategori,
            'jenis_transaksi' => $jenis,
            'tanggal' => $this->input->post('tanggal'),
            'keterangan' => $this->input->post('keterangan', TRUE),
            'nominal' => $this->input->post('nominal')
        );

        $this->Transaksi_model->tambah_transaksi($data);

        $this->session->set_flashdata(
            'success',
            'Transaksi berhasil ditambahkan!'
        );

        redirect('transaksi/tambah');
    }

// SIMPAN KATEGORI BARU DARI HALAMAN TAMBAH TRANSAKSI
public function simpan_kategori()
{
    $id_user = $this->session->userdata('id_user');
    $nama_kategori = trim($this->input->post('nama_kategori', TRUE));
    $jenis = $this->input->post('jenis', TRUE);

    $hasil = array(
        'status' => false,
        'pesan' => ''
    );

    if ($nama_kategori === '') {
        $hasil['pesan'] = 'Nama kategori tidak boleh kosong.';
    } elseif (!in_array($jenis, array('pemasukan', 'pengeluaran'))) {
        $hasil['pesan'] = 'Jenis kategori tidak valid.';
    } elseif (strlen($nama_kategori) > 100) {
        $hasil['pesan'] = 'Nama kategori maksimal 100 karakter.';
    } elseif ($this->Kategori_model->cek_kategori($id_user, $nama_kategori, $jenis)) {
        $hasil['pesan'] = 'Kategori tersebut sudah tersedia.';
    } else {
        $data = array(
            'id_user' => $id_user,
            'nama_kategori' => $nama_kategori,
            'jenis' => $jenis
        );

        $this->db->insert('kategori', $data);

        if ($this->db->affected_rows() > 0) {
            $hasil['status'] = true;
            $hasil['pesan'] = 'Kategori berhasil ditambahkan.';
            $hasil['id_kategori'] = $this->db->insert_id();
            $hasil['nama_kategori'] = $nama_kategori;
        } else {
            $hasil['pesan'] = 'Kategori gagal ditambahkan.';
        }
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
}
    
    // HALAMAN PEMASUKAN
    public function pemasukan()
    {
        $data['kategori'] = $this->Transaksi_model->get_kategori_by_jenis(
            $this->session->userdata('id_user'),
            'pemasukan'
        );

        $this->load->view('transaksi/pemasukan', $data);
    }

    // PROSES TAMBAH PEMASUKAN
    public function tambah_pemasukan()
    {
        $this->form_validation->set_rules(
            'id_kategori',
            'Kategori',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'tanggal',
            'Tanggal',
            'required'
        );

        $this->form_validation->set_rules(
            'keterangan',
            'Keterangan',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'nominal',
            'Nominal',
            'required|numeric|greater_than[0]'
        );

        if ($this->form_validation->run() == FALSE) {

            $data['kategori'] = $this->Transaksi_model->get_kategori_by_jenis(
                $this->session->userdata('id_user'),
                'pemasukan'
            );

            $this->load->view('transaksi/pemasukan', $data);

        } else {

            $id_user = $this->session->userdata('id_user');
            $id_kategori = $this->input->post('id_kategori');

            // Pastikan kategori benar-benar kategori pemasukan
            $kategori_valid = $this->db
                ->group_start()
                    ->where('id_user', NULL)
                    ->or_where('id_user', $id_user)
                ->group_end()
                ->where('id_kategori', $id_kategori)
                ->where('jenis', 'pemasukan')
                ->get('kategori')
                ->row();

            if (!$kategori_valid) {
                $this->session->set_flashdata(
                    'error',
                    'Kategori tidak valid.'
                );
                redirect('transaksi/pemasukan');
                return;
            }

            $data = array(
                'id_user' => $id_user,
                'id_kategori' => $id_kategori,
                'jenis_transaksi' => 'pemasukan',
                'tanggal' => $this->input->post('tanggal'),
                'keterangan' => $this->input->post('keterangan', TRUE),
                'nominal' => $this->input->post('nominal')
            );

            $this->Transaksi_model->tambah_transaksi($data);

            $this->session->set_flashdata(
                'success',
                'Pemasukan berhasil ditambahkan!'
            );

            redirect('transaksi/pemasukan');
        }
    }

    // HALAMAN PENGELUARAN
    public function pengeluaran()
    {
        $data['kategori'] = $this->Transaksi_model->get_kategori_by_jenis(
            $this->session->userdata('id_user'),
            'pengeluaran'
        );

        $this->load->view('transaksi/pengeluaran', $data);
    }

    // PROSES TAMBAH PENGELUARAN
    public function tambah_pengeluaran()
    {
        $this->form_validation->set_rules(
            'id_kategori',
            'Kategori',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'tanggal',
            'Tanggal',
            'required'
        );

        $this->form_validation->set_rules(
            'keterangan',
            'Keterangan',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'nominal',
            'Nominal',
            'required|numeric|greater_than[0]'
        );

        if ($this->form_validation->run() == FALSE) {

            $data['kategori'] = $this->Transaksi_model->get_kategori_by_jenis(
                $this->session->userdata('id_user'),
                'pengeluaran'
            );

            $this->load->view('transaksi/pengeluaran', $data);

        } else {

            $id_user = $this->session->userdata('id_user');
            $id_kategori = $this->input->post('id_kategori');

            // Pastikan kategori benar-benar kategori pengeluaran
            $kategori_valid = $this->db
                ->group_start()
                    ->where('id_user', NULL)
                    ->or_where('id_user', $id_user)
                ->group_end()
                ->where('id_kategori', $id_kategori)
                ->where('jenis', 'pengeluaran')
                ->get('kategori')
                ->row();

            if (!$kategori_valid) {
                $this->session->set_flashdata(
                    'error',
                    'Kategori tidak valid.'
                );
                redirect('transaksi/pengeluaran');
                return;
            }

            $data = array(
                'id_user' => $id_user,
                'id_kategori' => $id_kategori,
                'jenis_transaksi' => 'pengeluaran',
                'tanggal' => $this->input->post('tanggal'),
                'keterangan' => $this->input->post('keterangan', TRUE),
                'nominal' => $this->input->post('nominal')
            );

            $this->Transaksi_model->tambah_transaksi($data);

            $this->session->set_flashdata(
                'success',
                'Pengeluaran berhasil ditambahkan!'
            );

            redirect('transaksi/pengeluaran');
        }
    }

// HALAMAN RIWAYAT TRANSAKSI
public function riwayat()
{
    $id_user = $this->session->userdata('id_user');

    $keyword = $this->input->get('keyword', TRUE);
    $jenis = $this->input->get('jenis', TRUE);
    $periode = $this->input->get('periode', TRUE);

    // Validasi pilihan jenis transaksi
    if (!in_array($jenis, array('', 'pemasukan', 'pengeluaran'))) {
        $jenis = '';
    }

    // Validasi pilihan periode
    if (!in_array($periode, array(
        'semua',
        'harian',
        'mingguan',
        'bulanan',
        'tahunan'
    ))) {
        $periode = 'semua';
    }

    $data['transaksi'] = $this->Transaksi_model->get_riwayat(
        $id_user,
        $keyword,
        $jenis,
        $periode
    );

    $data['keyword'] = $keyword;
    $data['jenis'] = $jenis;
    $data['periode'] = $periode;

    $this->load->view('transaksi/riwayat', $data);
}

    // HALAMAN DAN PROSES EDIT TRANSAKSI
    public function edit($id_transaksi)
    {
        $id_user = $this->session->userdata('id_user');

        // Pastikan transaksi milik pengguna
        $transaksi = $this->Transaksi_model->get_transaksi_by_id(
            $id_transaksi,
            $id_user
        );

        if (!$transaksi) {
            show_404();
            return;
        }

        $jenis = $transaksi->jenis_transaksi;

        // Ambil kategori sesuai jenis transaksi
        $data['kategori'] = $this->Transaksi_model->get_kategori_by_jenis(
            $id_user,
            $jenis
        );

        $data['transaksi'] = $transaksi;

        // Proses ketika tombol simpan ditekan
        if ($this->input->method() == 'post') {

            $this->form_validation->set_rules(
                'id_kategori',
                'Kategori',
                'required|integer'
            );

            $this->form_validation->set_rules(
                'tanggal',
                'Tanggal',
                'required'
            );

            $this->form_validation->set_rules(
                'keterangan',
                'Keterangan',
                'required|trim'
            );

            $this->form_validation->set_rules(
                'nominal',
                'Nominal',
                'required|numeric|greater_than[0]'
            );

            if ($this->form_validation->run() == TRUE) {

                $id_kategori = $this->input->post('id_kategori');

                // Pastikan kategori sesuai jenis dan milik pengguna
                $kategori_valid = $this->db
                    ->group_start()
                        ->where('id_user', NULL)
                        ->or_where('id_user', $id_user)
                    ->group_end()
                    ->where('id_kategori', $id_kategori)
                    ->where('jenis', $jenis)
                    ->get('kategori')
                    ->row();

                if (!$kategori_valid) {

                    $this->session->set_flashdata(
                        'error',
                        'Kategori tidak valid.'
                    );

                    redirect('transaksi/edit/'.$id_transaksi);
                    return;
                }

                $update = array(
                    'id_kategori' => $id_kategori,
                    'tanggal' => $this->input->post('tanggal'),
                    'keterangan' => $this->input->post('keterangan', TRUE),
                    'nominal' => $this->input->post('nominal')
                );

                $this->Transaksi_model->update_transaksi(
                    $id_transaksi,
                    $id_user,
                    $update
                );

                $this->session->set_flashdata(
                    'success',
                    'Transaksi berhasil diperbarui!'
                );

                redirect('transaksi/riwayat');
                return;
            }
        }

        $this->load->view('transaksi/edit', $data);
    }


    // HAPUS TRANSAKSI
    public function hapus($id_transaksi)
    {
        $id_user = $this->session->userdata('id_user');

        $transaksi = $this->Transaksi_model->get_transaksi_by_id(
            $id_transaksi,
            $id_user
        );

        if (!$transaksi) {
            show_404();
            return;
        }

        $this->Transaksi_model->hapus_transaksi(
            $id_transaksi,
            $id_user
        );

        $this->session->set_flashdata(
            'success',
            'Transaksi berhasil dihapus!'
        );

        redirect('transaksi/riwayat');
    }

}