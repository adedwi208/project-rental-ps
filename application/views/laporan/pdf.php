<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Rental PS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
        }

        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            font-size: 11px;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }

        th {
            background-color: #eaeaea;
            font-weight: bold;
        }

        .total-box {
            margin-top: 15px;
            width: 100%;
        }

        .total-box td {
            border: none;
            font-size: 13px;
            font-weight: bold;
            text-align: right;
        }
    </style>
</head>
<body>

<div class="title">LAPORAN TRANSAKSI RENTAL PS</div>

<div class="periode">
    <?php
        if (!empty($_GET['tgl_awal']) && !empty($_GET['tgl_akhir'])) {
            echo "Periode Tanggal : "
                . date('d-m-Y', strtotime($_GET['tgl_awal']))
                . " s/d "
                . date('d-m-Y', strtotime($_GET['tgl_akhir']));
        } elseif (!empty($_GET['bulan_awal']) && !empty($_GET['bulan_akhir'])) {
            echo "Periode Bulan : "
                . date('F Y', strtotime($_GET['bulan_awal'].'-01'))
                . " s/d "
                . date('F Y', strtotime($_GET['bulan_akhir'].'-01'));
        } else {
            echo "Semua Periode";
        }
    ?>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>User</th>
            <th>PS</th>
            <th>Paket</th>
            <th>Member</th>
            <th>Total Bayar</th>
            <th>Tgl Rental</th>
            <th>Tgl Selesai</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($laporan)) : ?>
            <?php $no = 1; foreach ($laporan as $l) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $l->kode_transaksi ?></td>
                <td><?= $l->username ?></td>
                <td><?= $l->nama_ps ?></td>
                <td><?= $l->nama_paket ?></td>
                <td><?= $l->nama_member ?? '-' ?></td>
                <td>Rp <?= number_format($l->total_bayar, 0, ',', '.') ?></td>
                <td><?= date('d-m-Y', strtotime($l->tgl_rental)) ?></td>
                <td>
                    <?= $l->tgl_selesai
                        ? date('d-m-Y', strtotime($l->tgl_selesai))
                        : '-' ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="9">Data tidak ditemukan</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<table class="total-box">
    <tr>
        <td>
            Total Pendapatan :
            Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
        </td>
    </tr>
</table>

</body>
</html>
