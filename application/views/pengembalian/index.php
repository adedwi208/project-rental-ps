<!DOCTYPE html>
<html>
<head>
<title>Pengembalian PS</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Arial;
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

input, select{
    padding:8px;
    border-radius:6px;
    border:none;
}

.btn{
    padding:8px 12px;
    border-radius:6px;
    font-weight:bold;
    text-decoration:none;
    border:none;
    cursor:pointer;
    margin-right:5px;
}

.back{ 
    background:#dc2626;
    color:#fff; 
}
.back:hover{ 
    background:#b91c1c; 
}

.return{
    background:#22c55e;
    color:#000;
}

.return:hover{
    background:#16a34a;
}

.notif{
    background:#22c55e;
    padding:15px;
    border-radius:6px;
    color:#000;
    font-weight:bold;
    margin-bottom:20px;
    text-align:center;
}
</style>
</head>
<body>

<h2>Transaksi Pengembalian PS</h2>

<?php if ($this->session->flashdata('success')): ?>
<div id="notif" class="notif">
    <?= $this->session->flashdata('success') ?>
</div>
<?php endif; ?>

<a href="<?= site_url('dashboard') ?>" class="btn back">← Kembali</a>

<input type="text" id="searchPengembalian" placeholder="Cari Customer..."
    style="width:250px;margin-left:10px">

<br><br>

<div>
    Show 
    <select id="rowsPerPage">
        <option value="5">5</option>
        <option value="10" selected>10</option>
        <option value="25">25</option>
        <option value="50">50</option>
    </select>
    entries
</div>

<table>
<thead>
<tr>
    <th>Kode</th>
    <th>Customer</th>
    <th>PS</th>
    <th>Paket</th>
    <th>Total Bayar</th>
    <th>Tanggal Rental</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php if(!empty($transaksi)): ?>
<?php foreach($transaksi as $t): ?>
<tr>
    <td><?= $t->kode_transaksi ?></td>
    <td><?= $t->username ?></td>
    <td><?= $t->ps_nama ?></td>
    <td><?= $t->nama_paket ?></td>
    <td>Rp <?= number_format($t->total_bayar,0,',','.') ?></td>
    <td><?= $t->tgl_rental ?></td>
    <td>
        <?php if($t->status == 'ongoing'): ?>
        <button class="btn return return-btn" data-id="<?= $t->id ?>">
            Kembalikan
        </button>
        <?php else: ?>
        -
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="7">Tidak ada transaksi</td>
</tr>
<?php endif; ?>
</tbody>
</table>

<script>
document.querySelectorAll('.return-btn').forEach(btn => {
    btn.addEventListener('click', function(){
        const id = this.dataset.id;
        if(confirm('Apakah PS sudah dikembalikan?')){
            fetch('<?= site_url("pengembalian/kembalikan") ?>/' + id, {
                method: 'POST'
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    btn.closest('td').innerHTML = '-';
                    alert('PS berhasil dikembalikan');
                }else{
                    alert('Gagal mengembalikan PS');
                }
            });
        }
    });
});

const rows = Array.from(document.querySelectorAll("tbody tr"));
const searchInput = document.getElementById("searchPengembalian");
const rowsSelect = document.getElementById("rowsPerPage");

let currentPage = 1;
let rowsPerPage = 10;
let filteredRows = rows;

function displayTable(page){
    currentPage = page;
    let start = (page - 1) * rowsPerPage;
    let end = start + rowsPerPage;

    rows.forEach(r => r.style.display = "none");
    filteredRows.slice(start,end).forEach(r => r.style.display = "");
}

searchInput.addEventListener("keyup", function(){
    let keyword = this.value.toLowerCase();
    filteredRows = rows.filter(row =>
        row.cells[1].innerText.toLowerCase().includes(keyword)
    );
    displayTable(1);
});

rowsSelect.addEventListener("change", function(){
    rowsPerPage = parseInt(this.value);
    displayTable(1);
});

setTimeout(() => {
    let notif = document.getElementById("notif");
    if(notif){
        notif.style.opacity = "0";
        setTimeout(() => notif.remove(), 500);
    }
}, 3000);

displayTable(1);
</script>

</body>
</html>
