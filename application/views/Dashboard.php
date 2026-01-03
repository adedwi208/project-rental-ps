<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Rental PS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            margin: 0;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #020617;
            color: #fff;
            height: 100vh;
            padding: 20px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 10px;
            border-bottom: 1px solid #0ea5e9;
            padding-bottom: 5px;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 10px 8px;
            margin: 5px 0;
            background: #1e293b;
            border-radius: 5px;
            font-weight: bold;
        }

        .sidebar a:hover {
            background: #0ea5e9;
            color: #000;
        }

        /* Main content */
        .main {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #1e293b;
            padding: 25px;
            border-radius: 10px;
            color: #fff;
        }

        .card h3 {
            margin: 0;
            font-size: 18px;
        }

        .card p {
            font-size: 28px;
            margin-top: 10px;
            font-weight: bold;
        }

        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #16a34a;
            color: #fff;
            padding: 15px 25px;
            border-radius: 5px;
            animation: fadeIn 0.5s;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

       
        .sidebar-logout {
            margin-top: auto;
        }

        .sidebar a.logout:hover {
            background: #dc2626;
            color: #fff;
        }

        .stats {
            margin-top: 40px;
        }

        .stats h2 {
            margin-bottom: 15px;
            font-size: 20px;
        }

        .chart {
            display: flex;
            align-items: flex-end;
            gap: 20px;
            height: 220px;
            background: #020617;
            padding: 20px;
            border-radius: 10px;
        }

        .bar {
            flex: 1;
            background: linear-gradient(to top, #0ea5e9, #38bdf8);
            border-radius: 8px 8px 0 0;
            position: relative;
            transition: 0.3s;
        }

        .bar:hover {
            opacity: 0.8;
        }

        .bar span {
            position: absolute;
            bottom: -30px;
            width: 100%;
            text-align: center;
            font-size: 13px;
            color: #fff;
        }

        .bar::before {
            content: attr(data-value);
            position: absolute;
            top: -30px;
            width: 100%;
            text-align: center;
            font-weight: bold;
        }


        .sidebar .menu {
            display: flex;
            flex-direction: column;
        }


        .sidebar .menu-link {
            color: #fff;
            text-decoration: none;
            padding: 10px;
            font-weight: bold;
        }


        .sidebar .submenu {
            display: none;
            flex-direction: column;
            margin-left: 15px;
            border-left: 3px solid #0ea5e9;
        }


        .sidebar .submenu a {
            padding: 8px 10px;
            color: #cbd5f5;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar .submenu a:hover {
            background: #1e293b;
            color: #22c55e;
        }


        .sidebar .menu:hover .submenu {
            display: flex;
}
</style>
</head>
<body>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="toast success">
            <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="sidebar">
        <h2>Data</h2>
        <a href="<?= site_url('ps/lihat_data') ?>">PS</a>
        <a href="<?= site_url('game/lihat_data') ?>">Game</a>
        <a href="<?= site_url('paket') ?>">Paket Rental</a>
        <a href="<?= site_url('member') ?>">Member</a>
        <a href="<?= site_url('customer') ?>">Costumer</a>

        <h2>Transaksi</h2>
        <a href="<?= site_url('transaksi') ?>">Transaksi Rental</a>
        <a href="<?= site_url('pengembalian') ?>"> Pengembalian</a>
        <a href="<?= site_url('riwayat') ?>">Riwayat Transaksi</a>
        <a href="<?= site_url('laporan') ?>">Laporan</a>


    <div class="sidebar-logout">
        <a href="<?= site_url('login/logout') ?>" class="logout">Logout</a>
    </div>

    </div>

    <div class="main">
        <div class="cards">
            <div class="card">
                <h3>Total PS</h3>
                <p><?= $total_ps ?></p>
            </div>

            <div class="card">
                <h3>Total Member</h3>
                <p><?= $total_member ?></p>
            </div>

            <div class="card">
                <h3>Total Transaksi</h3>
                <p><?= $total_rental ?></p>
            </div>

            <div class="card">
                <h3>Total Pendapatan</h3>
                <p>Rp <?= number_format($total_pendapatan) ?></p>
            </div>
        </div>
    </div>
</body>
</html>
