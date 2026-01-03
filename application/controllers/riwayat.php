<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Riwayat_model');
    }

    public function index()
    {
        $data['riwayat'] = $this->Riwayat_model->get_completed();
        $this->load->view('riwayat/index', $data);
    }
}
