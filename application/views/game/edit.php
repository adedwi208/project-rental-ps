<!DOCTYPE html>
<html>
<head>
    <title>Edit Game</title>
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
            background: #facc15;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            color: #000;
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

<div class="navbar">Edit Data Game</div>

<div class="container">
    <a href="<?= site_url('game/lihat_data') ?>" class="back">← Kembali</a>

    <form action="<?= site_url('game/update/'.$game->id) ?>" method="post">
        <label>Kode Game</label>
        <input type="text" name="kode_game" value="<?= $game->kode_game ?>" required>

        <label>Nama Game</label>
        <input type="text" name="nama_game" value="<?= $game->nama_game ?>" required>

        <label>Genre</label>
        <input type="text" name="genre" value="<?= $game->genre ?>" required>


        <button type="submit">✏️ Update Game</button>
    </form>
</div>

</body>
</html>
