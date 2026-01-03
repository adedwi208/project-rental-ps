<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Riwayat_model extends CI_Model {

    public function get_completed()
    {
        return $this->db->query("
            SELECT 
                t.*,
                u.username,
                ps.nama AS nama_ps,
                p.nama_paket,
                mc.nama_member
            FROM transaksi t
            JOIN users u ON u.id = t.user_id
            JOIN ps ON ps.id = t.ps_id
            JOIN paket_rental p ON p.id = t.paket_id
            LEFT JOIN member_category mc ON mc.id = t.member_id
            WHERE t.status = 'completed'
            ORDER BY t.tgl_selesai DESC
        ")->result();
    }
}
