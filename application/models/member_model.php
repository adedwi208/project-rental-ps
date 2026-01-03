<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member_model extends CI_Model {

    public function get_kategori()
    {
        return $this->db->get('member_category')->result();
    }

    public function get_kategori_with_count()
    {
        $this->db->select('member_category.*, COUNT(customer_member.id) as total_customer');
        $this->db->from('member_category');
        $this->db->join('customer_member', 'customer_member.member_category_id = member_category.id', 'left');
        $this->db->group_by('member_category.id');

        return $this->db->get()->result();
    }

    public function get_kategori_by_id($id)
    {
        return $this->db->get_where('member_category', ['id'=>$id])->row();
    }

    public function get_customers($kategori_id)
    {
        $this->db->select('users.username, users.phone, customer_member.tanggal_daftar');
        $this->db->from('customer_member');
        $this->db->join('users', 'users.id = customer_member.user_id');
        $this->db->where('customer_member.member_category_id', $kategori_id);

        return $this->db->get()->result();
    }

public function get_customer_available()
{
    $this->db->select('users.id, users.username, users.phone');
    $this->db->from('users');
    $this->db->join('customer_member', 'customer_member.user_id = users.id', 'left');
    $this->db->where('customer_member.user_id IS NULL');

    return $this->db->get()->result();
}

public function add_customer_member($data)
{
    return $this->db->insert('customer_member', $data);
}

public function getById($id)
{
    return $this->db
        ->where('id', $id)
        ->get('member_category')
        ->row();
}

public function update($id, $data)
{
    return $this->db
        ->where('id', $id)
        ->update('member_category', $data);
}

public function delete($id)
{
    return $this->db
        ->where('id', $id)
        ->delete('member_category');
}

public function get_all_customer_member()
{
    return $this->db->query("
        SELECT 
            u.username, u.phone,
            m.nama_member, m.diskon,
            cm.tanggal_daftar
        FROM customer_member cm
        JOIN users u ON u.id = cm.user_id
        JOIN member_category m ON m.id = cm.member_category_id
    ")->result();
}

public function update_member($id, $data)
{
    return $this->db
        ->where('id', $id)
        ->update('customer_member', $data);
}

}
