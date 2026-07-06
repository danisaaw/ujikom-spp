<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
SELECT
tb_pembayaran.*,
tb_siswa.nama,
tb_siswa.nama_kelas,
tb_spp.tahun

FROM tb_pembayaran

JOIN tb_siswa
ON tb_pembayaran.nisn=tb_siswa.nisn

JOIN tb_spp
ON tb_pembayaran.id_spp=tb_spp.id_spp

WHERE id_pembayaran='$id'
");

$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Detail Pembayaran</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Poppins, sans-serif;
        }

        body {
            background: #f1f5f9;
        }

        .content {
            margin-left: 250px;
            padding: 35px;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            max-width: 700px;
            width: 100%;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        td:first-child {
            font-weight: 600;
            width: 220px;
        }

        .btn {

            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #121212;
            color: #fff;
            text-decoration: none;
            border-radius: 50px;

        }
    </style>

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <div class="card">

            <h2 style="margin-bottom:20px;">Detail Pembayaran</h2>

            <table>

                <tr>
                    <td>ID Pembayaran</td>
                    <td><?= $data['id_pembayaran']; ?></td>
                </tr>

                <tr>
                    <td>Nama</td>
                    <td><?= $data['nama']; ?></td>
                </tr>

                <tr>
                    <td>Kelas</td>
                    <td><?= $data['nama_kelas']; ?></td>
                </tr>

                <tr>
                    <td>Tahun SPP</td>
                    <td><?= $data['tahun']; ?></td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td><?= $data['status']; ?></td>
                </tr>

                <tr>
                    <td>Tanggal Bayar</td>
                    <td><?= $data['tgl_bayar']; ?></td>
                </tr>

                <tr>
                    <td>Tanggal Terakhir Bayar</td>
                    <td><?= $data['tgl_terakhir_bayar']; ?></td>
                </tr>

                <tr>
                    <td>Batas Pembayaran</td>
                    <td><?= $data['batas_pembayaran']; ?></td>
                </tr>

                <tr>
                    <td>Jumlah Bulan</td>
                    <td><?= $data['jumlah_bulan']; ?></td>
                </tr>

                <tr>
                    <td>Nominal Bayar</td>
                    <td>Rp <?= number_format($data['nominal_bayar'], 0, ",", "."); ?></td>
                </tr>

                <tr>
                    <td>Jumlah Bayar</td>
                    <td>Rp <?= number_format($data['jumlah_bayar'], 0, ",", "."); ?></td>
                </tr>

                <tr>
                    <td>Kembalian</td>
                    <td>Rp <?= number_format($data['kembalian'], 0, ",", "."); ?></td>
                </tr>

            </table>

            <a
                href="data_pembayaran.php"
                class="btn">

                Kembali

            </a>

        </div>

    </div>

</body>

</html>