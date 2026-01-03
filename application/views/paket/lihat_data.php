<!DOCTYPE html>
<html>
<head>
<title>Master Paket Rental</title>
<style>
body{
    font-family:Arial;
    background:#0f172a;
    color:#fff;
    margin:0;
}
.navbar{
    background:#020617;
    padding:15px;
    text-align:center;
    font-size:20px;
}
.container{
    padding:30px;
}
.toolbar{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}
.btn{
    padding:10px 15px;
    text-decoration:none;
    font-weight:bold;
    border-radius:5px;
}
.btn-back{
    background:#E62727;
    color:#000;
}
.btn-add{
    background:#0ea5e9;
    color:#000;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
}
th,td{
    padding:12px;
    border-bottom:1px solid #334155;
    text-align:center;
}
th{
    background:#0ea5e9;
    color:#000;
}
tr:hover{
    background:#334155;
}

.btn-back:hover{
    background:#16a34a;
}

.pagination-btn {
    display:inline-block;
    margin:3px;
    padding:8px 12px;
    background:#0ea5e9;
    color:#000;
    font-weight:bold;
    border-radius:5px;
    cursor:pointer;
}

.pagination-btn.active {
    background:#22c55e;
}
</style>
</head>
<body>

<div class="navbar">Master Paket Rental</div>

<div class="container">
    <?php if ($this->session->flashdata('success')): ?>
    <div id="notif" 
        style="background:#22c55e;padding:15px;border-radius:6px;color:#000;
        font-weight:bold;margin-bottom:20px;text-align:center;">
        <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>
    <div class="toolbar">
        <a href="<?= site_url('dashboard') ?>" class="btn btn-back">←Kembali Ke Dashboard</a>
        <a href="<?= site_url('paket/create') ?>" class="btn btn-add">+ Tambah Paket</a>
        <input type="text" id="searchPaket" placeholder="Cari Nama Paket..." 
        style="width:250px;padding:10px;border-radius:6px;border:none;margin-bottom:15px;">
    </div>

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
    <th>ID</th>
    <th>Kode Paket</th>
    <th>Paketan</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php foreach($paket as $p): ?>
<tr>
    <td><?= $p->id ?></td>
    <td><?= $p->kode_paket ?></td>
    <td><?= $p->nama_paket ?></td>
    <td>Rp <?= number_format($p->harga) ?></td>
    <td>
        <a href="<?= site_url('paket/edit/'.$p->id) ?>" style="background:#facc15;padding:5px 10px;border-radius:5px;color:#000">Edit</a>
        <a href="<?= site_url('paket/delete/'.$p->id) ?>"
           onclick="return confirm('Hapus data?')"
           style="background:#dc2626;padding:5px 10px;border-radius:5px;color:#fff">Hapus</a>
    </td>
</tr>
<?php endforeach ?>
</table>

</div>

<script>
const rows = Array.from(document.querySelectorAll("table tr")).slice(1);
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchPaket");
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
        let nama = row.cells[1].innerText.toLowerCase();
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
