<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Rental PS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: #1e293b;
            padding: 30px;
            width: 380px;
            border-radius: 10px;
            color: #fff;
        }
        h2 { text-align: center; margin-bottom: 20px; }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border-radius: 10px;
            border: none;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #00bcd4;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }
        .link {
            text-align: center;
            margin-top: 15px;
        }
        .link a {
            color: #38bdf8;
            text-decoration: none;
        }

        .toast {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(-20px);
            min-width: 280px;
            padding: 14px 20px;
            border-radius: 6px;
            text-align: center;
            font-weight: bold;
            z-index: 9999;
            opacity: 0;
            animation: toastShow 0.4s ease forwards, toastHide 0.4s ease forwards 3s;
        }

        .toast.success {
            background: #1a73e8;
            color: #fff;
        }

        .toast.error {
            background: #d93025;
            color: #fff;
        }

        @keyframes toastShow {
            to { opacity: 1; transform: translateX(-50%) translateY(0); }
        }

        @keyframes toastHide {
            to { opacity: 0; transform: translateX(-50%) translateY(-20px); }
        }
</style>
</head>
<body>

<div class="box">
    <h2>Register Akun</h2>

    <?php if (!empty($success)) : ?>
    <div class="toast success show">
        <?= $success ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($error)) : ?>
    <div class="toast error show">
        <?= $error ?>
    </div>
    <?php endif; ?>

    <form action="<?= site_url('register/proses') ?>" method="post">

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="text" name="phone" placeholder="Nomor HP" required>


        <button type="submit">Daftar</button>

    </form>
    <div class="link">
        Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a>
    </div>
</div>
</body>
</html>
