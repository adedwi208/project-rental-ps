<!DOCTYPE html>
<html>
<head>
<title>Customer Member</title>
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
    padding:12px;
    text-align:center;
    border-bottom:1px solid #334155;
}
th{
    background:#0ea5e9;
    color:#000;
}
a{
    color:#22c55e;
    text-decoration:none;
    font-weight:bold'
}
.btn-edit{
    color:#facc15'
}
.btn-delete{
    color:#dc2626;
}
</style>
</head>
<body>

<h2>Data Customer Member</h2>

<a href="<?= site_url('member') ?>">← Kembali</a>
<br><br>

<table>
<tr>
    <th>No</th>
    <th>Username</th>
    <th>No HP</th>
    <th>Member</th>
    <th>Diskon</th>
    <th>Tanggal Daftar</th>
</tr>

<?php $no=1; foreach($customers as $c): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $c->username ?></td>
    <td><?= $c->phone ?></td>
    <td><?= $c->nama_member ?></td>
    <td><?= $c->diskon ?>%</td>
    <td><?= $c->tanggal_daftar ?></td>
    <td>
    </td>
</tr>
<?php endforeach ?>
</table>

</body>
</html>
