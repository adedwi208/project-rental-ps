<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

    public function get_all()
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
            ORDER BY t.id DESC
        ")->result();
    }


    public function insert($data)
    {
        return $this->db->insert('transaksi', $data);
    }

    public function get_users()
    {
        return $this->db
            ->select('users.id, users.username, users.member_id, member_category.nama_member, member_category.diskon')
            ->from('users')
            ->join('member_category', 'member_category.id = users.member_id', 'left')
            ->get()
            ->result();
    }


    public function get_ps()
    {
    return $this->db
        ->where('stok >', 0)
        ->where('status', 'available')
        ->get('ps')
        ->result();
    }


    public function get_paket()
    {
    return $this->db->get('paket_rental')->result();
    }


    // public function get_member()
    // {
    //     return $this->db->get('member_category')->result();
    // }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('transaksi', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('transaksi');
    }

        public function get_by_id($id)
    {
        return $this->db->get_where('transaksi', ['id'=>$id])->row();
    }
}
