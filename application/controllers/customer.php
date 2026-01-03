<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Customer_model');
    }

    public function index()
    {
        $data['customers'] = $this->Customer_model->get_all();
        $this->load->view('customer/index', $data);
    }


    public function create()
    {
        $this->load->view('customer/create');
    }

    public function store()
    {
        $data = [
            'username'   => $this->input->post('username'),
            'phone'      => $this->input->post('phone'),
            'password'   => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->Customer_model->insert($data);
        $this->session->set_flashdata('success', 'Data Customer berhasil ditambahkan!');
        redirect('customer');
    }

    public function edit($id)
    {
        $data['customer'] = $this->Customer_model->get_by_id($id);
        $this->load->view('customer/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'username' => $this->input->post('username'),
            'phone'    => $this->input->post('phone'),
        ];

        if ($this->input->post('password')) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }

        $this->Customer_model->update($id, $data);
        $this->session->set_flashdata('success', 'Data Customer berhasil diperbarui!');
        redirect('customer');
    }

    public function delete($id)
    {
        $this->Customer_model->delete($id);
        $this->session->set_flashdata('success', 'Data Customer berhasil dihapus!');
        redirect('customer');
    }
}
