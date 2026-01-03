<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
    }


    public function index()
{
    $filter = $this->_getFilter();

    $data['laporan'] = $this->Laporan_model->get_laporan($filter);
    $data['total_pendapatan'] = $this->Laporan_model->get_total_pendapatan($filter);

    $this->load->view('laporan/index', $data);
}

private function _getFilter()
{
    return [
        'tgl_awal'    => $this->input->get('tgl_awal'),
        'tgl_akhir'   => $this->input->get('tgl_akhir'),
        'bulan_awal'  => $this->input->get('bulan_awal'),
        'bulan_akhir' => $this->input->get('bulan_akhir'),
    ];
}


    // ================= PDF =================
    public function pdf()
{
    $filter = $this->_getFilter();

    $data['laporan'] = $this->Laporan_model->get_laporan($filter);
    $data['total_pendapatan'] = $this->Laporan_model->get_total_pendapatan($filter);

    $html = $this->load->view('laporan/pdf', $data, true);

    require_once APPPATH.'third_party/dompdf/autoload.inc.php';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("laporan-transaksi.pdf", ['Attachment' => false]);
}


    // ================= EXCEL =================
    public function excel()
{
    $filter = $this->_getFilter();

    $data  = $this->Laporan_model->get_laporan($filter);
    $total = $this->Laporan_model->get_total_pendapatan($filter);

    header("Content-Type: text/csv; charset=UTF-8");
    header("Content-Disposition: attachment; filename=laporan_transaksi.csv");

    echo "\xEF\xBB\xBF";
    $out = fopen("php://output", "w");

    fputcsv($out, [
        'Kode', 'User', 'PS', 'Paket', 'Member',
        'Total', 'Tgl Rental', 'Tgl Selesai'
    ], ';');

    foreach ($data as $d) {
        fputcsv($out, [
            $d->kode_transaksi,
            $d->username,
            $d->nama_ps,
            $d->nama_paket,
            $d->nama_member ?? '-',
            number_format($d->total_bayar, 0, ',', '.'),
            date('d-m-Y', strtotime($d->tgl_rental)),
            $d->tgl_selesai ? date('d-m-Y', strtotime($d->tgl_selesai)) : '-'
        ], ';');
    }

    fputcsv($out, [], ';');
    fputcsv($out, ['', '', '', '', 'TOTAL', number_format($total, 0, ',', '.')], ';');

    fclose($out);
    exit;
}
}
