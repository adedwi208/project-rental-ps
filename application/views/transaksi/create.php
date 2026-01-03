<!DOCTYPE html>
<html>
<head>
<title>Tambah Transaksi</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Arial
}
form{
    background:#1e293b;
    padding:25px;
    border-radius:10px;
    width:400px;
    margin:auto
}
select,button{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:none
}
button{
    background:#22c55e;
    font-weight:bold
}
.select {
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:none
}

input{
    width:95%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:none
}
</style>
</head>
<body>

<h2 align="center">Tambah Transaksi Rental PS</h2>

<a href="<?= site_url('transaksi/index') ?>" class="back">← Kembali</a>

<form action="<?= site_url('transaksi/store') ?>" method="post">

    <label>Customer</label>
    <select name="user_id" id="user_id" required>
    <option value="">-- Pilih Customer --</option>
    <?php foreach($users as $u): ?>
        <option
            value="<?= $u->id ?>"
            data-member="<?= $u->nama_member ?? 'Tidak Member' ?>"
            data-diskon="<?= $u->diskon ?? 0 ?>"
        >
            <?= $u->username ?>
        </option>
    <?php endforeach ?>
    </select>




    <label>Playstation</label>
    <select name="ps_id" required>
        <option value="">-- Pilih PS --</option>
        <?php foreach($ps as $p): ?>
            <option value="<?= $p->id ?>">
                <?= $p->nama ?>
            </option>
        <?php endforeach ?>
    </select>

    <label>Paket Rental</label>
    <select name="paket_id" id="paket_id" required>
    <option value="">-- Pilih Paket --</option>
    <?php foreach($paket as $pk): ?>
        <option 
            value="<?= $pk->id ?>"
            data-harga="<?= $pk->harga ?>"
        >
            <?= $pk->nama_paket ?>
        </option>
    <?php endforeach ?>
    </select>




    <label>Member Category</label>
    <input type="text" id="member_info" value="Anda bukan member" readonly>
    <input type="hidden" name="member_id" id="member_id">




    <label>Total Harga</label>
    <input type="text" id="total_harga_preview" readonly>

    <label>Tanggal Rental</label>
    <input type="datetime-local" name="tgl_rental" required>


    <button type="submit">Simpan</button>
</form>

<script>
document.getElementById('paket_id').addEventListener('change', updateMemberAndTotal);
document.getElementById('user_id').addEventListener('change', updateMemberAndTotal);

function updateMemberAndTotal() {
    const paket = document.querySelector('#paket_id option:checked');
    const user  = document.querySelector('#user_id option:checked');

    if (!paket || !user) return;

    const memberName = user.dataset.member;
    const memberInput = document.getElementById('member_info');
    const memberIdInput = document.getElementById('member_id');

    if (memberName) {
        memberInput.value = memberName;
        memberIdInput.value = user.value;
    } else {
        memberInput.value = 'Anda bukan member';
        memberIdInput.value = '';
    }

    const harga  = parseInt(paket.dataset.harga || 0);
    const diskon = parseInt(user.dataset.diskon || 0);

    let total = harga;
    if (diskon > 0) {
        total = harga - (harga * diskon / 100);
    }

    document.getElementById('total_harga_preview').value =
        'Rp ' + total.toLocaleString('id-ID');
}
</script>
</body>
</html>
