<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model', 'user_model');
    }

    public function index()
    {
        $data['success'] = $this->session->flashdata('success');
        $data['error']   = $this->session->flashdata('error');
        $this->load->view('register', $data);
    }


public function proses()
{
    $username = $this->input->post('username');
    $password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
    $phone = $this->input->post('phone');

    if ($this->user_model->cek_username($username)) {
        $this->session->set_flashdata('error', 'Username sudah terdaftar ❌');
        redirect('register');
    }

    $this->user_model->insert_user([
        'username' => $username,
        'password' => $password,
        'phone' => $phone
    ]);

    $this->session->set_flashdata('success', 'Registrasi berhasil ✅ Silakan login');
    redirect('login');
}
 
}
