<!DOCTYPE html>
<html>
<head>
<title>Riwayat Transaksi</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Arial;
}
table{
    width:100%;
    background:#1e293b;
    border-collapse:collapse;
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
.back{
    background:#E62727;
    color:#000;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
}
.back:hover{
    background:#16a34a;
}
</style>
</head>
<body>

<h2>Riwayat Transaksi Rental PS</h2>

<a href="<?= site_url('dashboard') ?>" class="back">← Kembali</a>
<br><br>

<table>
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>User</th>
    <th>PS</th>
    <th>Paket</th>
    <th>Member</th>
    <th>Total Bayar</th>
    <th>Tanggal Rental</th>
    <th>Tanggal Selesai</th>
</tr>

<?php if(!empty($riwayat)): ?>
<?php $no=1; foreach($riwayat as $r): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $r->kode_transaksi ?></td>
    <td><?= $r->username ?></td>
    <td><?= $r->nama_ps ?></td>
    <td><?= $r->nama_paket ?></td>
    <td><?= $r->nama_member ?? '-' ?></td>
    <td>Rp <?= number_format($r->total_bayar) ?></td>
    <td><?= $r->tgl_rental ?></td>
    <td><?= $r->tgl_selesai ?></td>
</tr>
<?php endforeach ?>
<?php else: ?>
<tr>
    <td colspan="9" style="text-align:center">Belum ada riwayat transaksi</td>
</tr>
<?php endif; ?>

</table>

</body>
</html>
