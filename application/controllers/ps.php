<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ps extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ps_model', 'ps');
    }

    public function lihat_data()
    {
        $data['ps'] = $this->ps->get_all_ps();
        $this->load->view('ps/lihat_data', $data);
    }

    public function edit($id)
    {
        $data['ps'] = $this->ps->getById($id);
        $this->load->view('ps/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'kode_ps' => $this->input->post('kode_ps'),
            'nama' => $this->input->post('nama'),
            'stok' => $this->input->post('stok'),
            'status' => $this->input->post('status'),
        ];
        $this->ps->update($id, $data);
        $this->session->set_flashdata('success', 'Data PS berhasil diperbarui!');
        redirect('ps/lihat_data');
    }

    public function delete($id)
    {
        $this->ps->delete($id); 
        $this->session->set_flashdata('success', 'Data PS berhasil dihapus!');
        redirect('ps/lihat_data');
    }

    public function create()
    {
        $this->load->view('ps/create');
    }

    public function store()
    {
    $data = [
        'kode_ps' => $this->input->post('kode_ps'),
        'nama' => $this->input->post('nama'),
        'stok' => $this->input->post('stok'),
        'status' => $this->input->post('status')
    ];

        $this->ps->insert($data);
        $this->session->set_flashdata('success', 'Data PS berhasil ditambahkan!');
        redirect('ps/lihat_data');
    }
}
