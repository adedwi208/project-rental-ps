<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Rental PS</title>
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

        .login-box {
            background: #1e293b;
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
            color: #fff;
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: none;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #00bcd4;
            border: none;
            color: #000;
            font-weight: bold;
            cursor: pointer;
            border-radius: 5px;
        }

        button:hover {
            background: #00acc1;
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
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }

        @keyframes toastHide {
            to {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
        }
</style>
</head>
<body>

<div class="login-box">
    <h2>Login Rental PS</h2>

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


    <form method="post" action="<?= site_url('login/proses') ?>">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p style="text-align:center; margin-top:15px;">
        Belum punya akun?
        <a href="<?= site_url('register') ?>" style="color:#00e5ff;">Daftar</a>
    </p>
</div>

<script>
    setTimeout(() => {
        document.querySelectorAll('.toast').forEach(t => t.remove());
    }, 4000);
</script>
</body>
</html>
