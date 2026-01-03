
<!DOCTYPE html>
<html>
<head>
<title>Edit Transaksi</title>
<style>
body{
    background:#0f172a;
    color:#fff;
    font-family:Arial;
}
form{
    background:#1e293b;
    padding:25px;
    border-radius:10px;
    width:400px;
    margin:auto;
}
select,input,button{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:none;
}
button{
    background:#22c55e;
    font-weight:bold;}
</style>
</head>
<body>
    <h2>Edit Transaksi</h2>

<form method="post">
    <label>Tanggal Kembali</label>
    <input type="datetime-local" name="tgl_kembali">

    <label>Status</label>
    <select name="status">
        <option value="ongoing">Ongoing</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
    </select>

    <input name="total_bayar" placeholder="Total Bayar">
    <input name="denda" placeholder="Denda">

    <button type="submit">Update</button>
</form>
</body>
</html>
