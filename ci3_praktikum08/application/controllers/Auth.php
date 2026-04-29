<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Forum_model');
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('forum');
        }
        $this->load->view('auth/login', array('title' => 'Login'));
    }

    public function proses_login()
    {
        $username = trim($this->input->post('username'));
        $password = trim($this->input->post('password'));

        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Username dan password wajib diisi.');
            redirect('auth/login');
            return;
        }

        $user = $this->Forum_model->cek_login($username, $password);

        if ($user) {
            $this->session->set_userdata(array(
                'logged_in' => TRUE,
                'user_id'   => $user->id,
                'nama_user' => $user->username,
                'role'      => $user->role,
            ));
            $this->session->set_flashdata('success', 'Selamat datang, ' . $user->username . '!');
            redirect('forum');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah.');
            redirect('auth/login');
        }
    }

    public function register()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('forum');
        }
        $this->load->view('auth/register', array('title' => 'Daftar Akun'));
    }

    public function proses_register()
    {
        $username   = trim($this->input->post('username'));
        $password   = trim($this->input->post('password'));
        $konfirmasi = trim($this->input->post('konfirmasi'));

        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Semua field wajib diisi.');
            redirect('auth/register');
            return;
        }
        if (strlen($username) < 3) {
            $this->session->set_flashdata('error', 'Username minimal 3 karakter.');
            redirect('auth/register');
            return;
        }
        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password minimal 6 karakter.');
            redirect('auth/register');
            return;
        }
        if ($password !== $konfirmasi) {
            $this->session->set_flashdata('error', 'Password dan konfirmasi tidak cocok.');
            redirect('auth/register');
            return;
        }

        $result = $this->Forum_model->register($username, $password);

        if ($result) {
            $this->session->set_flashdata('success', 'Akun berhasil dibuat! Silakan login.');
            redirect('auth/login');
        } else {
            $this->session->set_flashdata('error', 'Username sudah digunakan.');
            redirect('auth/register');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}