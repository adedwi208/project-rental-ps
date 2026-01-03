<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Transaksi_model');
    }

    public function index()
    {
        $data['transaksi'] = $this->Transaksi_model->get_all();
        $this->load->view('transaksi/index', $data);
    }

    public function create()
    {
    $data['users'] = $this->Transaksi_model->get_users();
    $data['ps']    = $this->Transaksi_model->get_ps();
    $data['paket'] = $this->Transaksi_model->get_paket();

    $this->load->view('transaksi/create', $data);
    }

    public function store()
{
    $user_id    = (int)$this->input->post('user_id');
    $ps_id      = (int)$this->input->post('ps_id');
    $paket_id   = (int)$this->input->post('paket_id');
    $tgl_rental = $this->input->post('tgl_rental');

    if (!$user_id || !$ps_id || !$paket_id || !$tgl_rental) {
        show_error('Data transaksi tidak lengkap');
    }

    $user = $this->db->get_where('users', ['id' => $user_id])->row();
    if (!$user) show_error('User tidak ditemukan');

    $member_id = $user->member_id ?? null;

    $paket = $this->db->get_where('paket_rental', ['id' => $paket_id])->row();
    if (!$paket) show_error('Paket tidak ditemukan');

    $diskon = 0;
    if ($member_id) {
        $member = $this->db->get_where('member_category', ['id' => $member_id])->row();
        if ($member) {
            $diskon = (int)$member->diskon;
        }
    }

    $harga_awal = (int)$paket->harga;
    $potongan   = ($diskon / 100) * $harga_awal;
    $total      = $harga_awal - $potongan;

    $this->session->set_flashdata('success', 'Transaksi berhasil ditambahkan!');
    $this->db->insert('transaksi', [
        'kode_transaksi' => 'TRX-' . date('YmdHis'),
        'user_id'        => $user_id,
        'ps_id'          => $ps_id,
        'paket_id'       => $paket_id,
        'member_id'      => $member_id,
        'tgl_rental'     => date('Y-m-d H:i:s', strtotime($tgl_rental)),
        'status'         => 'ongoing',
        'total_bayar'    => $total
    ]);

    $this->db->set('stok', 'stok-1', false)
             ->where('id', $ps_id)
             ->update('ps');

    $ps = $this->db->get_where('ps', ['id' => $ps_id])->row();
    if ($ps) {
        $new_status = ($ps->stok <= 0) ? 'booked' : 'available';
        $this->db->update('ps', ['status' => $new_status], ['id' => $ps_id]);
    }

    redirect('transaksi/index');
}
    public function edit($id)
    {
        if ($this->input->post()) {
            $data = [
                'tgl_kembali' => $this->input->post('tgl_kembali'),
                'status'      => $this->input->post('status'),
                'total_bayar' => $this->input->post('total_bayar'),
                'denda'       => $this->input->post('denda')
            ];
            $this->Transaksi_model->update($id, $data);
            $this->session->set_flashdata('success', 'Data Transaksi berhasil diperbarui!');
            redirect('transaksi');
        }

        $data['trx'] = $this->Transaksi_model->get_by_id($id);
        $this->load->view('transaksi/edit', $data);
    }

    public function delete($id)
    {
        $this->Transaksi_model->delete($id);
        $this->session->set_flashdata('success', 'Data Transaksi berhasil dihapus!');
        redirect('transaksi');
    }
}
