<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Forum_model extends CI_Model {

    private $table       = 'posts';  // tabel postingan forum
    private $table_users = 'users';  // tabel user/akun

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // =============================================
    // AUTH
    // =============================================
    public function cek_login($username, $password)
    {
        $this->db->where('username', $username);
        $query = $this->db->get($this->table_users);
        $user  = $query->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return FALSE;
    }

    public function register($username, $password)
    {
        $cek = $this->db->get_where($this->table_users, array('username' => $username))->num_rows();
        if ($cek > 0) return FALSE;

        $this->db->insert($this->table_users, array(
            'username'   => $username,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'nama_user'  => $username,
            'role'       => 'user',
            'created_at' => date('Y-m-d H:i:s'),
        ));
        return $this->db->insert_id();
    }

    // =============================================
    // POSTS
    // =============================================
    public function get_all()
    {
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get($this->table);
        $posts = $query->result();

        foreach ($posts as $post) {
            $post->foto_url = $post->foto
                ? base_url('uploads/forum/' . $post->foto)
                : null;
        }

        return $posts;
    }

    public function get_by_id($id)
    {
        $query = $this->db->get_where($this->table, array('id' => $id));
        $post  = $query->row();

        if ($post) {
            $post->foto_url = $post->foto
                ? base_url('uploads/forum/' . $post->foto)
                : null;
        }

        return $post;
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function exists($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->num_rows() > 0;
    }
}
