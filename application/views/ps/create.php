<!DOCTYPE html>
<html>
<head>
    <title>Tambah PS</title>
    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: #fff;
            margin: 0;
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
        form {
            background: #1e293b;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: none;
        }
        button {
            background: #22c55e;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .back {
            background: #0ea5e9;
            color: #000;
            padding: 10px 15px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="navbar">Tambah Data PS</div>

<div class="container">
    <a href="<?= site_url('ps/lihat_data') ?>" class="back">← Kembali</a>

    <form action="<?= site_url('ps/store') ?>" method="post">
        <label>Kode PS</label>
        <input type="text" name="kode_ps" required>

        <label>Nama PS</label>
        <input type="text" name="nama" required>

        <label>Stok PS</label>
        <input type="text" name="stok" required>

        <label>Status</label>
        <select name="status" required>
            <option value="available">Available</option>
            <option value="maintenance">Maintenance</option>
            <option value="booked">Booked</option>
        </select>

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>
