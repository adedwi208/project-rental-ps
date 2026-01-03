<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Member_model');
    }

    public function index()
    {
        $data['kategori'] = $this->Member_model->get_kategori_with_count();
        $this->load->view('member/index', $data);
    }

    public function detail($id)
    {
        $data['kategori'] = $this->Member_model->get_kategori_by_id($id);
        $data['customers'] = $this->Member_model->get_customers($id);

        $this->load->view('member/detail', $data);
    }

    public function add_customer()
{
    $data['kategori'] = $this->Member_model->get_kategori();
    $data['customers'] = $this->Member_model->get_customer_available();

    $this->load->view('member/add_customer', $data);
}

public function store_customer()
{
    $data = [
        'user_id' => $this->input->post('user_id'),
        'member_category_id' => $this->input->post('member_category_id'),
        'tanggal_daftar' => date('Y-m-d')
    ];

    $this->Member_model->add_customer_member($data);
    $this->session->set_flashdata('success', 'Data Customer berhasil ditambahkan!');
    redirect('member');
}

public function edit($id)
{
    $data['member'] = $this->Member_model->getById($id);
    $this->load->view('member/edit', $data);
}

public function update($id)
{
    $data = [
        'nama_member' => $this->input->post('nama_member'),
        'diskon'      => $this->input->post('diskon'),
        'benefit'     => $this->input->post('benefit')
    ];

    $this->Member_model->update($id, $data);
    $this->session->set_flashdata('success', 'Data Kategori berhasil diperbarui!');
    redirect('member');
}

public function delete($id)
{
    $this->Member_model->delete($id);
    $this->session->set_flashdata('success', 'Data Kategori berhasil dihapus!');
    redirect('member');
}

public function customer()
{
    $data['customers'] = $this->Member_model->get_all_customer_member();
    $this->load->view('member/detail', $data);
}


}
