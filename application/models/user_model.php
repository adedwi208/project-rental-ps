<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function cek_username($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('users')
            ->row();
    }

    public function insert_user($data)
    {
        return $this->db->insert('users', $data);
    }

    public function login($username)
    {
        return $this->db
            ->where('username', $username)
            ->get('users')
            ->row();
    }
}
