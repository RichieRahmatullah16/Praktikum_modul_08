<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Forum extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Forum_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('form_validation', 'upload', 'session'));
        $this->_cek_login();
    }

    // Proteksi semua halaman forum
    private function _cek_login()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    /**
     * Tampilkan semua postingan
     */
    public function index()
    {
        $data['posts'] = $this->Forum_model->get_all();
        $data['title'] = 'Forum Suaradaya';

        $this->load->view('forum/header', $data);
        $this->load->view('forum/index',  $data);
        $this->load->view('forum/footer');
    }

    /**
     * Form tulis postingan baru
     */
    public function create()
    {
        $data['title'] = 'Tulis Postingan';
        $this->load->view('forum/header', $data);
        $this->load->view('forum/create', $data);
        $this->load->view('forum/footer');
    }

    /**
     * Simpan postingan baru
     */
    public function store()
    {
        $this->form_validation->set_rules('isi_post', 'Isi Postingan', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('forum/create');
            return;
        }

        $data = array(
            'nama_user'  => $this->session->userdata('nama_user'),
            'isi_post'   => $this->input->post('isi_post'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        // Handle upload foto
        if (!empty($_FILES['foto']['name'])) {
            $upload_result = $this->_upload_foto();

            if ($upload_result['status']) {
                $data['foto'] = $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('forum/create');
                return;
            }
        }

        $post_id = $this->Forum_model->insert($data);

        if ($post_id) {
            $this->session->set_flashdata('success', 'Postingan berhasil disimpan!');
            redirect('forum');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan postingan.');
            redirect('forum/create');
        }
    }

    /**
     * Detail satu postingan
     */
    public function show($id)
    {
        $post = $this->Forum_model->get_by_id($id);

        if (!$post) {
            show_404();
            return;
        }

        $data['post']  = $post;
        $data['title'] = 'Detail Postingan';

        $this->load->view('forum/header', $data);
        $this->load->view('forum/show',   $data);
        $this->load->view('forum/footer');
    }

    /**
     * Form edit postingan
     */
    public function edit($id)
    {
        $post = $this->Forum_model->get_by_id($id);

        if (!$post) {
            show_404();
            return;
        }

        // Cek kepemilikan
        if ($post->nama_user !== $this->session->userdata('nama_user')
            && $this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Tidak punya akses untuk mengedit postingan ini.');
            redirect('forum');
            return;
        }

        $data['post']  = $post;
        $data['title'] = 'Edit Postingan';

        $this->load->view('forum/header', $data);
        $this->load->view('forum/edit',   $data);
        $this->load->view('forum/footer');
    }

    /**
     * Update postingan
     */
    public function update($id)
    {
        if (!$this->Forum_model->exists($id)) {
            show_404();
            return;
        }

        $this->form_validation->set_rules('isi_post', 'Isi Postingan', 'required|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('forum/edit/' . $id);
            return;
        }

        $data = array(
            'isi_post'   => $this->input->post('isi_post'),
            'updated_at' => date('Y-m-d H:i:s'),
        );

        // Handle upload foto baru
        if (!empty($_FILES['foto']['name'])) {
            // Hapus foto lama
            $old_post = $this->Forum_model->get_by_id($id);
            if ($old_post->foto) {
                $old_path = './uploads/forum/' . $old_post->foto;
                if (file_exists($old_path)) {
                    unlink($old_path);
                }
            }

            $upload_result = $this->_upload_foto();

            if ($upload_result['status']) {
                $data['foto'] = $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('forum/edit/' . $id);
                return;
            }
        }

        $result = $this->Forum_model->update($id, $data);

        if ($result) {
            $this->session->set_flashdata('success', 'Postingan berhasil diperbarui!');
            redirect('forum');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui postingan.');
            redirect('forum/edit/' . $id);
        }
    }

    /**
     * Hapus postingan
     */
    public function delete($id)
    {
        $post = $this->Forum_model->get_by_id($id);

        if (!$post) {
            $this->session->set_flashdata('error', 'Postingan tidak ditemukan.');
            redirect('forum');
            return;
        }

        // Cek kepemilikan
        if ($post->nama_user !== $this->session->userdata('nama_user')
            && $this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Tidak punya akses untuk menghapus postingan ini.');
            redirect('forum');
            return;
        }

        // Hapus foto dari server
        if ($post->foto) {
            $foto_path = './uploads/forum/' . $post->foto;
            if (file_exists($foto_path)) {
                unlink($foto_path);
            }
        }

        $result = $this->Forum_model->delete($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Postingan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus postingan.');
        }

        redirect('forum');
    }

    /**
     * Private: upload foto
     */
    private function _upload_foto()
    {
        $upload_path = './uploads/forum/';

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $original_name  = $_FILES['foto']['name'];
        $sanitized_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
        $file_name      = time() . '_' . $sanitized_name;

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048;
        $config['file_name']     = $file_name;
        $config['overwrite']     = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            $upload_data = $this->upload->data();
            return array('status' => TRUE, 'file_name' => $upload_data['file_name']);
        } else {
            return array('status' => FALSE, 'error' => $this->upload->display_errors('', ''));
        }
    }
}