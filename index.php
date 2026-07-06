<?php

session_start();

include 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$lunas = mysqli_fetch_assoc(mysqli_query($koneksi, "
SELECT COUNT(*) AS total
FROM tb_pembayaran
WHERE status='Sudah Lunas'
"));

$belum = mysqli_fetch_assoc(mysqli_query($koneksi, "
SELECT COUNT(*) AS total
FROM tb_pembayaran
WHERE status='Belum Lunas'
"));

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            background: #f1f5f9;
        }

        .content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 35px;
        }

        .content h1 {
            color: #121212;
            font-size: 32px;
            margin-bottom: 8px;
        }

        .welcome {
            color: #64748b;
            margin-bottom: 25px;
            font-size: 15px;
        }

        .dashboard-card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            margin-bottom: 25px;
        }

        .dashboard-card h3 {
            font-size: 22px;
            color: #166534;
            margin-bottom: 12px;
        }

        .dashboard-card p {
            color: #64748b;
            line-height: 1.8;
            font-size: 15px;
        }

        .info-box {
            display: flex;
            gap: 20px;
        }

        .box {
            flex: 1;
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            border-top: 6px solid #166534;
            transition: .3s;
        }

        .box:hover {
            transform: translateY(-5px);
        }

        .box h4 {
            font-size: 18px;
            color: #166534;
            margin-bottom: 12px;
        }

        .box h2 {
            font-size: 48px;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .box p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }
    </style>

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <h1>Dashboard</h1>

        <p class="welcome">
            Selamat datang,
            <b><?= $_SESSION['nama_petugas']; ?></b>
        </p>

        <div class="info-box">

            <div class="box">

                <h4>Sudah Lunas</h4>

                <h2><?= $lunas['total']; ?></h2>

                <p>Total siswa yang telah melakukan pembayaran SPP.</p>

            </div>

            <div class="box">

                <h4>Belum Lunas</h4>

                <h2><?= $belum['total']; ?></h2>

                <p>Total siswa yang belum melakukan pembayaran SPP.</p>

            </div>

        </div>

    </div>

</body>

</html>