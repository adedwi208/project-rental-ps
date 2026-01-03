<!DOCTYPE html>
<html>
<head>
<title>Daftarkan Customer ke Member</title>
<style>
body{
    background:#0f172a;color:#fff;font-family:Arial
}
.container{
    max-width:500px;
    margin:50px auto;
    background:#1e293b;
    padding:25px;
    border-radius:10px
}
select,button{
    width:100%;
    padding:10px;
    margin-top:15px;
    border-radius:6px;
    border:none
}
button{
    background:#0ea5e9;
    font-weight:bold;
    cursor:pointer
}
button:hover{
    background:#0284c7
}
a{
    color:#22c55e;
    text-decoration:none;
    font-weight:bold}
</style>
</head>
<body>

<div class="container">
<h2>Tambah Customer ke Member</h2>

<form method="post" action="<?= site_url('member/store_customer') ?>">

<label>Customer</label>
<select name="user_id" required>
    <option value="">-- Pilih Customer --</option>
    <?php foreach($customers as $c): ?>
        <option value="<?= $c->id ?>">
            <?= $c->username ?> | <?= $c->phone ?>
        </option>
    <?php endforeach ?>
</select>

<label>Kategori Member</label>
<select name="member_category_id" required>
    <option value="">-- Pilih Member --</option>
    <?php foreach($kategori as $k): ?>
        <option value="<?= $k->id ?>">
            <?= $k->nama_member ?> (<?= $k->diskon ?>%)
        </option>
    <?php endforeach ?>
</select>

<button type="submit">Simpan</button>
</form>

<br>
<a href="<?= site_url('member') ?>">← Kembali</a>
</div>

</body>
</html>
