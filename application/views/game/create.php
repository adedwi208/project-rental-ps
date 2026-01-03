<!DOCTYPE html>
<html>
<head>
    <title>Tambah Game</title>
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
            padding: 25px;
            border-radius: 10px;
            max-width: 500px;
            margin: auto;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: none;
            margin-top: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px;
            width: 100%;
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

<div class="navbar">Tambah Data Game</div>

<div class="container">
    <a href="<?= site_url('game/lihat_data') ?>" class="back">← Kembali</a>

    <form action="<?= site_url('game/store') ?>" method="post">
        <label>Kode Game</label>
        <input type="text" name="kode_game" placeholder="G001" required>

        <label>Nama Game</label>
        <input type="text" name="nama_game" placeholder="FIFA 24" required>

        <label>Genre</label>
        <input type="text" name="genre" placeholder="Sport / Action" required>


        <button type="submit">💾 Simpan Game</button>
    </form>
</div>

</body>
</html>
