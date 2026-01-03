<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model', 'user_model');
    }

    public function index()
    {
        $data['success'] = $this->session->flashdata('success');
        $data['error']   = $this->session->flashdata('error');
        $this->load->view('login', $data);
    }

    public function proses()
{
    $username = $this->input->post('username');
    $password = $this->input->post('password');

    $user = $this->user_model->login($username);

    if ($user && password_verify($password, $user->password)) {

        $this->session->set_userdata([
            'login'    => true,
            'user_id'  => $user->id,
            'username' => $user->username
        ]);

        redirect('dashboard');

    } else {
        $this->session->set_flashdata(
            'error',
            'Username atau password salah'
        );
        redirect('login');
    }
}



    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
