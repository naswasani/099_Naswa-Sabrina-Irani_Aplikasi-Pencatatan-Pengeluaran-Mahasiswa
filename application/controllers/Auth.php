<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    // Halaman awal autentikasi
    public function index()
    {
        redirect('auth/login');
    }

    // REGISTRASI
    public function register()
    {
        if ($this->session->userdata('id_user')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {

            $this->form_validation->set_rules(
                'nama_lengkap', 'Nama Lengkap',
                'required|trim|max_length[100]'
            );

            $this->form_validation->set_rules(
    'username',
    'Username',
    'required|trim|min_length[3]|max_length[50]|alpha_numeric|is_unique[users.username]',
    array(
        'is_unique' => 'Username sudah digunakan. Silakan gunakan username lain.'
    )
);

            $this->form_validation->set_rules(
                'password', 'Password',
                'required|min_length[6]'
            );

            $this->form_validation->set_rules(
                'konfirmasi_password', 'Konfirmasi Password',
                'required|matches[password]'
            );

            $this->form_validation->set_rules(
                'umur', 'Umur',
                'required|integer|greater_than[0]|less_than[121]'
            );

            $this->form_validation->set_rules(
                'jenis_kelamin', 'Jenis Kelamin',
                'required|in_list[Laki-laki,Perempuan]'
            );

            $this->form_validation->set_rules(
                'universitas', 'Universitas',
                'trim|max_length[150]'
            );

            if ($this->form_validation->run() == TRUE) {

                $data = array(
                    'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
                    'username' => $this->input->post('username', TRUE),
                    'password' => password_hash(
                        $this->input->post('password'),
                        PASSWORD_DEFAULT
                    ),
                    'umur' => $this->input->post('umur'),
                    'jenis_kelamin' => $this->input->post('jenis_kelamin', TRUE),
                    'universitas' => $this->input->post('universitas', TRUE) ?: NULL,
                    'created_at' => date('Y-m-d H:i:s')
                );

                $this->User_model->registrasi($data);

                $this->session->set_flashdata(
                    'success',
                    'Registrasi berhasil! Silakan login.'
                );

                redirect('auth/login');
            }
        }

        $this->load->view('auth/index', array(
    'mode' => 'register'
));
    }

    // LOGIN
    public function login()
    {
        if ($this->session->userdata('id_user')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {

            $this->form_validation->set_rules(
                'username', 'Username',
                'required|trim'
            );

            $this->form_validation->set_rules(
                'password', 'Password',
                'required'
            );

            if ($this->form_validation->run() == TRUE) {

                $username = $this->input->post('username', TRUE);
                $password = $this->input->post('password');

                $user = $this->User_model->get_user($username);

                if ($user && password_verify($password, $user->password)) {

                    $session_data = array(
                        'id_user' => $user->id_user,
                        'nama_lengkap' => $user->nama_lengkap,
                        'username' => $user->username
                    );

                    $this->session->set_userdata($session_data);

                    redirect('dashboard');

                } else {

                    $this->session->set_flashdata(
                        'error',
                        'Username atau password salah.'
                    );

                    redirect('auth/login');
                }
            }
        }

        $this->load->view('auth/index', array(
    'mode' => 'login'
));
    }

    // LOGOUT
    public function logout()
    {
        $this->session->sess_destroy();

        redirect('auth/login');
    }
}