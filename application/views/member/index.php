<!DOCTYPE html>
<html>
<head>
<title>Kategori Member</title>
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
a.btn{
    padding:6px 10px;
    border-radius:5px;
    text-decoration:none;
    font-weight:bold
}
.btn-view{
    background:#38bdf8;
    color:#000;
}
.btn-edit{
    background:#facc15;
    color:#000;
}
.btn-delete{
    background:#dc2626;
    color:#fff;
}
.btn-back{
    background:#E62727;
    color:#000;
}
.toolbar{
    display:flex;gap:10px;margin-bottom:20px;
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

<h2>Master Kategori Member</h2>

    <?php if ($this->session->flashdata('success')): ?>
    <div id="notif" 
        style="background:#22c55e;padding:15px;border-radius:6px;color:#000;
        font-weight:bold;margin-bottom:20px;text-align:center;">
        <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>

<div class="toolbar">

    

    <a href="<?= site_url('member/customer') ?>" class="btn btn-view">
        📋 Data Customer Member
    </a>

    <a href="<?= site_url('member/add_customer') ?>" class="btn btn-edit">
        + Tambah Customer Member
    </a>

    <a href="<?= site_url('dashboard') ?>" class="btn btn-back">
        ← Kembali Ke Dashboard
    </a>

    <input type="text" id="searchMember" placeholder="Cari Nama ..." 
    >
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
    <th>No</th>
    <th>Kategori Member</th>
    <th>Diskon</th>
    <th>Benefit</th>
    <th>Jumlah Customer</th>
    <th>Aksi</th>
</tr>

<?php $no=1; foreach($kategori as $k): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $k->nama_member ?></td>
    <td><?= $k->diskon ?>%</td>
    <td><?= $k->benefit ?></td>
    <td><?= $k->total_customer ?></td>
    <td>

        <a href="<?= site_url('member/edit/'.$k->id) ?>"
           class="btn btn-edit">Edit</a>

        <a href="<?= site_url('member/delete/'.$k->id) ?>"
           onclick="return confirm('Hapus kategori ini?')"
           class="btn btn-delete">Hapus</a>
    </td>
</tr>
<?php endforeach ?>
</table>

<script>
const rows = Array.from(document.querySelectorAll("table tr")).slice(1);
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchMember");
const rowsSelect = document.getElementById("rowsPerPage");

let currentPage = 1;
let rowsPerPage = 10;
let filteredRows = rows;

// Render table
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

// Pagination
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

// Search
searchInput.addEventListener("keyup", function () {
    let keyword = this.value.toLowerCase();

    filteredRows = rows.filter(row => {
        let nama = row.cells[1].innerText.toLowerCase();
        return nama.includes(keyword);
    });

    displayTable(1);
});

// Change rows per page
rowsSelect.addEventListener("change", function () {
    rowsPerPage = parseInt(this.value);
    displayTable(1);
});

// Auto hide notif
setTimeout(() => {
    let notif = document.getElementById("notif");
    if (notif) {
        notif.style.transition = "0.5s";
        notif.style.opacity = "0";
        setTimeout(() => notif.remove(), 500);
    }
}, 3000);

// Init
displayTable(1);
</script>

</body>
</html>
