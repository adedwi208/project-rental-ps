<!DOCTYPE html>
<html>
<head>
    <title>Edit PS</title>
    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: #fff;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 30px;
        }
        .navbar {
            background: #020617;
            padding: 15px;
            text-align: center;
            font-size: 20px;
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
            padding: 10px 15px;
            background: #22c55e;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .back {
            display: inline-block;
            margin-bottom: 20px;
            background: #0ea5e9;
            color: #000;
            padding: 10px 15px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="navbar">Edit PS</div>

<div class="container">
    <a href="<?= site_url('ps/lihat_data') ?>" class="back">← Kembali ke Master PS</a>

    <form action="<?= site_url('ps/update/'.$ps->id) ?>" method="post">
        <label>Kode PS</label>
        <input type="text" name="kode_ps" value="<?= $ps->kode_ps ?>" required>

        <label>Nama PS</label>
        <input type="text" name="nama" value="<?= $ps->nama ?>" required>

        <label>Stok PS</label>
        <input type="text" name="stok" value="<?= $ps->stok ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="available" <?= $ps->status == 'available' ? 'selected' : '' ?>>Available</option>
            <option value="maintenance" <?= $ps->status == 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
            <option value="booked" <?= $ps->status == 'booked' ? 'selected' : '' ?>>Booked</option>
        </select>


        <button type="submit">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
