<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengembalian extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pengembalian_model');
    }

    public function index() {
        $data['transaksi'] = $this->Pengembalian_model->get_ongoing_transaksi();
        $this->load->view('pengembalian/index', $data);
    }

    public function kembalikan($id)
    {
        $this->load->model('Pengembalian_model');

        $tgl_selesai = date('Y-m-d H:i:s');

        $success = $this->Pengembalian_model->kembalikan($id, $tgl_selesai);

        echo json_encode([
            'success' => $success,
            'tgl_selesai' => $tgl_selesai
        ]);
    }


}
