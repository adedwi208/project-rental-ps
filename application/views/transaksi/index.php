<!DOCTYPE html>
<html>
<head>
<title>Transaksi Rental PS</title>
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
a{
    padding:6px 10px;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold;
}
.edit{
    background:#facc15;
    color:#000;
}
.delete{
    background:#dc2626;
    color:#fff;
}
.add{
    background:#22c55e;
    color:#000;
}
.back{
    background:#E62727;
    color:#000
}

.back:hover{
    background:#16a34a;
}
</style>
</head>
<body>

<h2>Data Transaksi Rental PS</h2>
<?php if ($this->session->flashdata('success')): ?>
    <div id="notif" 
        style="background:#22c55e;padding:15px;border-radius:6px;color:#000;
        font-weight:bold;margin-bottom:20px;text-align:center;">
        <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>

<a href="<?= site_url('transaksi/create') ?>" class="add">+ Tambah Transaksi</a>
<a href="<?= site_url('dashboard') ?>" class="back">← Kembali</a>
<input type="text" id="searchTransaksi" placeholder="Cari Transaksi..." 
    style="width:250px;padding:10px;border-radius:6px;border:none;margin-bottom:15px;">
<br><br>

<div>
    Show 
        <select id="rowsPerPage" style="padding:6px;border-radius:6px;">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="25">25</option>
            <option value="50">50</option>
        </select>
        entries
    </div>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
<table>
<tr>
    <th>No</th>
    <th>Kode</th>
    <th>User</th>
    <th>PS</th>
    <th>Paket</th>
    <th>Member Category</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Tanggal Selesai</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach($transaksi as $t): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $t->kode_transaksi ?></td>
    <td><?= $t->username ?></td>
    <td><?= $t->nama_ps ?></td>
    <td><?= $t->nama_paket ?></td>
    <td><?= $t->nama_member ?? '-' ?></td>
    <td>Rp <?= number_format($t->total_bayar) ?></td>
    <td><?= ucfirst($t->status) ?></td>
    <td class="tgl-selesai"><?= $t->tgl_selesai ?? '' ?></td>
    <td>
        <a href="<?= site_url('transaksi/edit/'.$t->id) ?>" class="edit">Edit</a>
        <a href="<?= site_url('transaksi/delete/'.$t->id) ?>" 
           onclick="return confirm('Hapus transaksi?')" 
           class="delete">Hapus</a>
    </td>
</tr>
<?php endforeach ?>
</table>

<script>
const rows = Array.from(document.querySelectorAll("table tr")).slice(1);
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchTransaksi");
const rowsSelect = document.getElementById("rowsPerPage");

let currentPage = 1;
let rowsPerPage = 10;
let filteredRows = rows;

function displayTable(page) {
    currentPage = page;
    let start = (page - 1) * rowsPerPage;
    let end = start + rowsPerPage;

    rows.forEach(row => row.style.display = "none");

    filteredRows.slice(start, end).forEach(row => {
        row.style.display = "";
    });

    renderPagination();
}

function renderPagination() {
    pagination.innerHTML = "";
    let pageCount = Math.ceil(filteredRows.length / rowsPerPage);

    for (let i = 1; i <= pageCount; i++) {
        let btn = document.createElement("span");
        btn.innerText = i;
        btn.className = "pagination-btn" + (i === currentPage ? " active" : "");
        btn.onclick = () => displayTable(i);
        pagination.appendChild(btn);
    }
}

searchInput.addEventListener("keyup", function () {
    let keyword = this.value.toLowerCase();

    filteredRows = rows.filter(row => {
        let nama = row.cells[2].innerText.toLowerCase();
        return nama.includes(keyword);
    });

    displayTable(1);
});


rowsSelect.addEventListener("change", function () {
    rowsPerPage = parseInt(this.value);
    displayTable(1);
});


setTimeout(() => {
    let notif = document.getElementById("notif");
    if (notif) {
        notif.style.transition = "0.5s";
        notif.style.opacity = "0";
        setTimeout(() => notif.remove(), 500);
    }
}, 3000);


displayTable(1);
</script>
</body>
</html>
