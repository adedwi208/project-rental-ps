<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Paket extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Paket_model','paket');
    }

    public function index()
    {
        $data['paket'] = $this->paket->getAll();
        $this->load->view('paket/lihat_data',$data);
    }

    public function create()
    {
        $this->load->view('paket/create');
    }

    public function store()
    {
        $data = [
            'kode_paket' => $this->input->post('kode_paket'),
            'nama_paket' => $this->input->post('nama_paket'),
            'harga'      => $this->input->post('harga')
        ];

        $this->paket->insert($data);
        $this->session->set_flashdata('success', 'Data Paket berhasil ditambahkan!');
        redirect('paket');
    }

    public function edit($id)
    {
        $data['paket'] = $this->paket->getById($id);
        $this->load->view('paket/edit',$data);
    }

    public function update($id)
    {
        $data = [
            'kode_paket' => $this->input->post('kode_paket'),
            'nama_paket' => $this->input->post('nama_paket'),
            'harga'      => $this->input->post('harga')
        ];

        $this->paket->update($id,$data);
        $this->session->set_flashdata('success', 'Data Paket berhasil diperbarui!');
        redirect('paket');
    }

    public function delete($id)
    {
        $this->paket->delete($id);
        $this->session->set_flashdata('success', 'Data Paket berhasil dihapus!');
        redirect('paket');
    }
}
