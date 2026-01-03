<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengembalian_model extends CI_Model {

    // Ambil semua transaksi ongoing
    public function get_ongoing_transaksi() {
    
    $this->db->select('transaksi.*, users.username, ps.nama AS ps_nama, paket_rental.nama_paket, member_category.nama_member');
    $this->db->from('transaksi');
    $this->db->join('users', 'users.id = transaksi.user_id');
    $this->db->join('ps', 'ps.id = transaksi.ps_id');
    $this->db->join('paket_rental', 'paket_rental.id = transaksi.paket_id');
    $this->db->join('member_category', 'member_category.id = transaksi.member_id', 'left');
    $this->db->where('transaksi.status', 'ongoing');
    return $this->db->get()->result();
    }


    public function kembalikan($transaksi_id, $tgl_selesai)
    {
        $transaksi = $this->db->get_where('transaksi', ['id' => $transaksi_id])->row();
        if(!$transaksi) return false;

        $this->db->update('transaksi', [
            'status' => 'completed',
            'tgl_selesai' => $tgl_selesai
        ], ['id' => $transaksi_id]);

        $this->db->set('stok', 'stok+1', false)
                ->where('id', $transaksi->ps_id)
                ->update('ps');

        $ps = $this->db->get_where('ps', ['id' => $transaksi->ps_id])->row();
        if($ps && $ps->stok > 0){
            $this->db->update('ps', ['status' => 'available'], ['id' => $transaksi->ps_id]);
        }

        return true;
    }
}
