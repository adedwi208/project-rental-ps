<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function get_laporan($f = [])
{
    $this->db->select("
        t.kode_transaksi,
        u.username,
        ps.nama AS nama_ps,
        p.nama_paket,
        mc.nama_member,
        t.total_bayar,
        t.tgl_rental,
        t.tgl_selesai
    ");
    $this->db->from('transaksi t');
    $this->db->join('users u', 'u.id = t.user_id');
    $this->db->join('ps', 'ps.id = t.ps_id');
    $this->db->join('paket_rental p', 'p.id = t.paket_id');
    $this->db->join('member_category mc', 'mc.id = t.member_id', 'left');
    $this->db->where('t.status', 'completed');

    if (!empty($f['tgl_awal']) && !empty($f['tgl_akhir'])) {
        $this->db->where('DATE(t.tgl_rental) >=', $f['tgl_awal']);
        $this->db->where('DATE(t.tgl_rental) <=', $f['tgl_akhir']);
    }

    elseif (!empty($f['bulan_awal']) && !empty($f['bulan_akhir'])) {
        $this->db->where(
            'DATE_FORMAT(t.tgl_rental, "%Y-%m") >=',
            $f['bulan_awal']
        );
        $this->db->where(
            'DATE_FORMAT(t.tgl_rental, "%Y-%m") <=',
            $f['bulan_akhir']
        );
    }

    $this->db->order_by('t.tgl_selesai', 'DESC');
    return $this->db->get()->result();
}

    public function get_total_pendapatan($f = [])
{
    $this->db->select_sum('total_bayar');
    $this->db->where('status', 'completed');

    if (!empty($f['tgl_awal']) && !empty($f['tgl_akhir'])) {
        $this->db->where('DATE(tgl_rental) >=', $f['tgl_awal']);
        $this->db->where('DATE(tgl_rental) <=', $f['tgl_akhir']);
    }
    elseif (!empty($f['bulan_awal']) && !empty($f['bulan_akhir'])) {
        $this->db->where(
            'DATE_FORMAT(tgl_rental, "%Y-%m") >=',
            $f['bulan_awal']
        );
        $this->db->where(
            'DATE_FORMAT(tgl_rental, "%Y-%m") <=',
            $f['bulan_akhir']
        );
    }

    return $this->db->get('transaksi')->row()->total_bayar ?? 0;
}

}
