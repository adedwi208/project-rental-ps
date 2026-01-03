<!DOCTYPE html>
<html>
<head>
    <title>Master PS</title>
    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            margin: 0;
            padding: 0;
            color: #fff;
        }

        .navbar {
            background: #020617;
            padding: 15px;
            text-align: center;
            font-size: 20px;
        }

        .container {
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e293b;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #334155;
            text-align: center;
        }

        th {
            background: #0ea5e9;
            color: #000;
        }

        tr:hover {
            background: #334155;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            background: #E62727;
            color: #000;
            padding: 10px 15px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }

        .back:hover{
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

<div class="navbar">Master Data PS</div>

<div class="container">

    <?php if ($this->session->flashdata('success')): ?>
    <div id="notif" 
        style="background:#22c55e;padding:15px;border-radius:6px;color:#000;
        font-weight:bold;margin-bottom:20px;text-align:center;">
        <?= $this->session->flashdata('success') ?>
    </div>
    <?php endif; ?>


    <a href="<?= site_url('dashboard') ?>" class="back">← Kembali ke Dashboard</a>
    
    <a href="<?= site_url('ps/create') ?>" 
        style="background:#0ea5e9;color:#000;padding:10px 15px;
        text-decoration:none;font-weight:bold;border-radius:5px;
        display:inline-block;margin-bottom:15px;">
        + Tambah PS
    </a>

    <input type="text" id="searchPS" placeholder="Cari Nama PS..." 
    style="width:250px;padding:10px;border-radius:6px;border:none;margin-bottom:15px;">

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
            <th>Kode PS</th>
            <th>Nama</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php if (!empty($ps)) : ?>
            <?php $no = 1; foreach ($ps as $row) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->kode_ps ?></td>
                    <td><?= $row->nama ?></td>
                    <td><?= $row->stok ?></td>
                    <td><?= ucfirst($row->status) ?></td>
                    <td>
                    <a href="<?= site_url('ps/edit/'.$row->id) ?>" style="background:#facc15;padding:5px 10px;border-radius:5px;color:#000;text-decoration:none;font-weight:bold;">Edit</a>
                    <a href="<?= site_url('ps/delete/'.$row->id) ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" style="background:#dc2626;padding:5px 10px;border-radius:5px;color:#fff;text-decoration:none;font-weight:bold;">Hapus</a>
                </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="5">Data PS kosong</td>
            </tr>
        <?php endif; ?>
    </table>
    <!-- <div id="pagination" style="margin-top:20px;text-align:center;"></div> -->



</div>

<script>
const rows = Array.from(document.querySelectorAll("table tr")).slice(1);
const pagination = document.getElementById("pagination");
const searchInput = document.getElementById("searchPS");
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
