<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Rental PS</title>
    <style>
        body{
            background:#0f172a;
            color:#fff;
            font-family:Arial;
            font-size:13px;
        }

        h2{
            margin-bottom:10px;
        }

        table{
            width:100%;
            background:#1e293b;
            border-collapse:collapse;
            margin-top:15px;
        }

        th,td{
            padding:10px;
            text-align:center;
            border-bottom:1px solid #334155;
        }

        th{
            background:#0ea5e9;
            color:#000;
        }

        .filter-box{
            background:#020617;
            padding:15px;
            border-radius:8px;
            margin-bottom:15px;
        }

        fieldset{
            border:1px solid #334155;
            margin-bottom:10px;
            padding:10px;
        }

        legend{
            padding:0 8px;
            font-weight:bold;
        }

        input, select{
            padding:7px;
            border-radius:6px;
            border:none;
        }

        button, a.btn{
            padding:8px 12px;
            border-radius:6px;
            border:none;
            cursor:pointer;
            font-weight:bold;
            text-decoration:none;
            display:inline-block;
        }

        .filter{
            background:#22c55e;
            color:#000
        }
        .pdf{
            background:#facc15;
            color:#000
        }
        .excel{
            background:#38bdf8;
            color:#000
        }
        .back{
            background:#dc2626;
            color:#fff
        }

        .total-box{
            margin-top:15px;
            text-align:right;
            font-size:15px;
            font-weight:bold;
        }
    </style>
</head>
<body>

<h2>Laporan Transaksi Rental PS</h2>

<div class="filter-box">
<form method="GET" action="">

    <fieldset>
        <legend>Filter Per Hari</legend>
        <input type="date" name="tgl_awal" value="<?= $_GET['tgl_awal'] ?? '' ?>">
        s/d
        <input type="date" name="tgl_akhir" value="<?= $_GET['tgl_akhir'] ?? '' ?>">
    </fieldset>

    <fieldset>
        <legend>Filter Per Bulan</legend>
        <input type="month" name="bulan_awal" value="<?= $_GET['bulan_awal'] ?? '' ?>">
        s/d
        <input type="month" name="bulan_akhir" value="<?= $_GET['bulan_akhir'] ?? '' ?>">
    </fieldset>

    <button type="submit" class="filter">Filter</button>

    <?php $query = http_build_query($_GET); ?>

    <a href="<?= site_url('laporan/pdf?'.$query) ?>" target="_blank" class="btn pdf">
        Cetak PDF
    </a>

    <a href="<?= site_url('laporan/excel?'.$query) ?>" class="btn excel">
        Cetak Excel
    </a>

    <a href="<?= site_url('dashboard') ?>" class="btn back">
        ← Kembali
    </a>

</form>
</div>

<table>
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>User</th>
    <th>PS</th>
    <th>Paket</th>
    <th>Member</th>
    <th>Total</th>
    <th>Tgl Rental</th>
    <th>Tgl Selesai</th>
</tr>

<?php $no=1; foreach($laporan as $l): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $l->kode_transaksi ?></td>
    <td><?= $l->username ?></td>
    <td><?= $l->nama_ps ?></td>
    <td><?= $l->nama_paket ?></td>
    <td><?= $l->nama_member ?? '-' ?></td>
    <td>Rp <?= number_format($l->total_bayar, 0, ',', '.') ?></td>
    <td><?= $l->tgl_rental ?></td>
    <td><?= $l->tgl_selesai ?></td>
</tr>
<?php endforeach; ?>
</table>

<div class="total-box">
    Total Pendapatan :
    Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
</div>
</body>
</html>
