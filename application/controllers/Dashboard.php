<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model', 'dashboard');
        
        // Proteksi login
        if (!$this->session->userdata('login')) {
            redirect('login');
        }
    }

    public function index()
    {
        $data['total_ps']        = $this->dashboard->total_ps();
        $data['total_member']    = $this->dashboard->total_member();
        $data['total_rental']    = $this->dashboard->total_rental();
        $data['total_pendapatan']= $this->dashboard->total_pendapatan();

        $this->load->view('dashboard', $data);
    }
}
