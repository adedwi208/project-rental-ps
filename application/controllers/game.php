<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Game extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Game_model', 'game');
    }

    public function lihat_data()
    {
        $data['game'] = $this->game->get_all();
        $this->load->view('game/lihat_data', $data);
    }

    public function create()
    {
        $this->load->view('game/create');
    }

    public function store()
    {
        $data = [
            'kode_game' => $this->input->post('kode_game'),
            'nama_game' => $this->input->post('nama_game'),
            'genre' => $this->input->post('genre'),
        ];

        $this->game->insert($data);
        $this->session->set_flashdata('success', 'Data PS berhasil ditambahkan!');
        redirect('game/lihat_data');
    }

    public function edit($id)
    {
        $data['game'] = $this->game->getById($id);
        $this->load->view('game/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'kode_game' => $this->input->post('kode_game'),
            'nama_game' => $this->input->post('nama_game'),
            'genre' => $this->input->post('genre'),
        ];

        $this->game->update($id, $data);
        $this->session->set_flashdata('success', 'Data Game berhasil diperbarui!');
        redirect('game/lihat_data');
    }

    public function delete($id)
    {
        $this->game->delete($id);
        $this->session->set_flashdata('success', 'Data PS berhasil dihapus!');
        redirect('game/lihat_data');
    }
}
