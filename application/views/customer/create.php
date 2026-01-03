<!DOCTYPE html>
<html>
<head>
<title>Tambah Customer</title>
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
    margin-bottom:20px;
}

.btn {
    padding:10px 15px;
    text-decoration:none;
    font-weight:bold;
    border-radius:6px;
    transition:0.3s;
}

.btn-back {
    background:#22c55e;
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

/* FORM */
.form-box {
    max-width:500px;
    background:#1e293b;
    padding:30px;
    border-radius:10px;
    margin: 0 auto;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.form-box h3 {
    margin-bottom:20px;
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
</style>

</head>
<body>

<div class="navbar">Tambah Customer</div>

<div class="container">

<div class="toolbar">
    <a href="<?= site_url('customer') ?>" class="btn btn-back">← Kembali</a>
</div>

<div class="form-box">
<form method="post" action="<?= site_url('customer/store') ?>">
    <input type="text" name="username" placeholder="Username" required>
    <input type="text" name="phone" placeholder="phone" required>
    <input type="password" name="password" placeholder="Password" required>

    <button style="background:#0ea5e9;color:#000">Simpan</button>
</form>
</div>

</div>
</body>
</html>
