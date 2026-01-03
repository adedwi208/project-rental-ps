<!DOCTYPE html>
<html>
<head>
<title>Master Customer</title>
<style>
body {
    font-family: Arial;
    background:#0f172a;
    color:#fff;
    margin:0;
}

.navbar {
    background:#020617;
    padding:15px;
    text-align:center;
    font-size:20px;
}

.container {
    padding:30px;
}

.toolbar {
    display:flex;
    gap:10px;
    margin-bottom:10px;
}

.btn {
    padding:10px 15px;
    text-decoration:none;
    font-weight:bold;
    border-radius:6px;
    transition:0.3s;
}

.btn-back {
    background:#E62727;
    color:#000;
}

.btn-back:hover {
    background:#16a34a;
}

.btn-add {
    background:#0ea5e9;
    color:#000;
}

.btn-add:hover {
    background:#0284c7;
}

.btn-edit {
    background:#facc15;
    color:#000;
}

.btn-delete {
    background:#dc2626;
    color:#fff;
}

table {
    width:100%;
    border-collapse:collapse;
    background:#1e293b;
}

th,td {
    padding:12px;
    border-bottom:1px solid #334155;
    text-align:center;
}

th {
    background:#0ea5e9;
    color:#000;
}

tr:hover {
    background:#334155;
}

.form-box {
    max-width:500px;
    background:#1e293b;
    padding:25px;
    border-radius:10px;
}

input {
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:5px;
    border:none;
}

button {
    padding:10px 15px;
    font-weight:bold;
    border:none;
    border-radius:5px;
    cursor:pointer;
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

<div class="navbar">Master Customer</div>

<div class="container">

    <?php if ($this->session->flashdata('success')): ?>
    <div id="notif" 
        style="background:#22c55e;padding:15px;border-radius:6px;color:#000;
        font-weight:bold;margin-bottom:20px;text-align:center;">
        <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>

<div class="toolbar">
    <a href="<?= site_url('dashboard') ?>" class="btn btn-back">← Kembali ke Dashboard</a>
    <a href="<?= site_url('customer/create') ?>" class="btn btn-add">+ Tambah Customer</a>
    <input type="text" id="searchCustomer" placeholder="Cari Nama Customer..." 
    style="width:250px;padding:8px;border-radius:6px;border:none;margin-bottom:5px;gap:10px;margin-top:5px;">
    </div>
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
        <th>Username</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php $no=1; foreach($customers as $c): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $c->username ?></td>
        <td><?= $c->phone ?></td>
        <td>
            <a href="<?= site_url('customer/edit/'.$c->id) ?>" class="btn btn-edit">Edit</a>
            <a href="<?= site_url('customer/delete/'.$c->id) ?>"
               onclick="return confirm('Hapus data?')"
               class="btn btn-delete">Hapus</a>
        </td>
    </tr>
    <?php endforeach ?>
</table>

<script>
const rows = Array.from(document.querySelectorAll("table tr")).slice(1);
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchCustomer");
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

</div>
</body>
</html>
