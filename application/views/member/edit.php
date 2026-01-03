<!DOCTYPE html>
<html>
<head>
<title>Edit Paket</title>
<style>
        body{
            font-family:Arial;
            background:#0f172a;
            color:#fff;
        }
        .navbar{
            background:#020617;
            padding:15px;
            text-align:center;
        }
        form{
            background:#1e293b;
            padding:20px;
            border-radius:10px;
            max-width:400px;
            margin:30px auto;
        }
        input{
            width:100%;
            padding:10px;
            margin:10px 0;
            border-radius:5px;
            border:none;
        }
        button{
            background:#22c55e;
            padding:10px 15px;
            border:none;
            border-radius:5px;
            font-weight:bold;
        }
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
            box-sizing: border-box;
            border: none;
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

<div class="navbar">Edit Paket Rental</div>
<div class="container">
    <a href="<?= site_url('member') ?>" class="back">← Kembali</a>

<form action="<?= site_url('member/update/'.$member->id) ?>" method="post">
    <input type="text" name="nama_member" value="<?= $member->nama_member ?>" required>
    <input type="text" name="diskon" value="<?= $member->diskon ?>" required>
    <input type="text" name="benefit" value="<?= $member->benefit ?>" required>
    <button type="submit">Update</button>
</form>

</body>
</html>
