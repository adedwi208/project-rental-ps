<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function total_ps()
    {
        return $this->db->count_all('ps');
    }

    public function total_member()
    {
        return $this->db->count_all('users');
    }

    public function total_rental()
    {
        return $this->db->count_all('transaksi');
    }

    public function total_pendapatan()
    {
        $this->db->select_sum('total_bayar');
        return $this->db->get('transaksi')->row()->total_bayar ?? 0;
    }
}
