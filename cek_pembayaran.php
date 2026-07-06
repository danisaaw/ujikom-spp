<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$keyword = "";

if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
}

$cari = mysqli_query($koneksi, "
SELECT
tb_pembayaran.id_pembayaran,
tb_siswa.nisn,
tb_siswa.nama,
tb_siswa.nama_kelas,
tb_pembayaran.jumlah_bulan,
tb_pembayaran.tgl_bayar,
tb_pembayaran.status

FROM tb_pembayaran

JOIN tb_siswa
ON tb_pembayaran.nisn = tb_siswa.nisn

WHERE tb_siswa.nisn LIKE '%$keyword%'
");

$lunas = mysqli_query($koneksi, "
SELECT
tb_siswa.nisn,
tb_siswa.nama,
tb_siswa.nama_kelas,
tb_pembayaran.jumlah_bulan

FROM tb_pembayaran

JOIN tb_siswa
ON tb_pembayaran.nisn = tb_siswa.nisn

WHERE tb_pembayaran.status='Sudah Lunas'
");

$belum = mysqli_query($koneksi, "
SELECT
tb_siswa.nisn,
tb_siswa.nama,
tb_siswa.nama_kelas,
tb_pembayaran.jumlah_bulan

FROM tb_pembayaran

JOIN tb_siswa
ON tb_pembayaran.nisn = tb_siswa.nisn

WHERE tb_pembayaran.status='Belum Lunas'
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width,initial-scale=1.0">

    <title>Cek Pembayaran</title>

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
            min-height: 100vh;
        }

        .content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 35px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 32px;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .page-title p {
            color: #64748b;
        }

        .top {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            align-items: flex-start;
        }

        .bottom {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            align-items: flex-start;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
            display: flex;
            flex-direction: column;
        }

        .search {
            width: 30%;
        }

        .result {
            width: 70%;
        }

        .lunas-card,
        .belum-card {
            flex: 1;
        }

        .card h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        .search input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            margin-bottom: 12px;
        }

        .search button {
            width: 100%;
            padding: 12px;
            background: #121212;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
        }

        .search button:hover {
            background: #8d8f93;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        thead {
            background: #1e293b;
            color: #fff;
        }

        th,
        td {
            padding: 13px;
            font-size: 14px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #e0f2fe;
        }
    </style>

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <div class="page-title">

            <h1>Cek Pembayaran</h1>

            <p>Informasi status pembayaran seluruh mahasiswa.</p>

        </div>

        <div class="top">

            <div class="card search">

                <h3>Cari NISN</h3>

                <form method="GET">

                    <input
                        type="text"
                        name="keyword"
                        placeholder="Masukkan NISN"
                        value="<?= $keyword; ?>">

                    <button type="submit">

                        Cek Pembayaran

                    </button>

                </form>

            </div>

            <div class="card result">

                <h3>Hasil Pencarian</h3>

                <table>

                    <thead>

                        <tr>

                            <th>ID Bayar</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Bulan</th>
                            <th>Tanggal</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if (mysqli_num_rows($cari) > 0) {

                            while ($row = mysqli_fetch_assoc($cari)) {

                        ?>

                                <tr>

                                    <td><?= $row['id_pembayaran']; ?></td>

                                    <td><?= $row['nisn']; ?></td>

                                    <td><?= $row['nama']; ?></td>

                                    <td><?= $row['nama_kelas']; ?></td>

                                    <td><?= $row['jumlah_bulan']; ?></td>

                                    <td><?= $row['tgl_bayar']; ?></td>

                                    <td><?= $row['status']; ?></td>

                                </tr>

                            <?php

                            }
                        } else {

                            ?>

                            <tr>

                                <td colspan="7">

                                    Data tidak ditemukan.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="bottom">

            <div class="card lunas-card">

                <h3>Data Siswa Sudah Lunas</h3>

                <table>

                    <thead>

                        <tr>

                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Bulan</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if (mysqli_num_rows($lunas) > 0) {

                            while ($row = mysqli_fetch_assoc($lunas)) {

                        ?>

                                <tr>

                                    <td><?= $row['nisn']; ?></td>

                                    <td><?= $row['nama']; ?></td>

                                    <td><?= $row['nama_kelas']; ?></td>

                                    <td><?= $row['jumlah_bulan']; ?></td>

                                </tr>

                            <?php

                            }
                        } else {

                            ?>

                            <tr>

                                <td colspan="4">

                                    Belum ada data siswa.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="card belum-card">

                <h3>Data Siswa Belum Lunas</h3>

                <table>

                    <thead>

                        <tr>

                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Bulan</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php

                        if (mysqli_num_rows($belum) > 0) {

                            while ($row = mysqli_fetch_assoc($belum)) {

                        ?>

                                <tr>

                                    <td><?= $row['nisn']; ?></td>

                                    <td><?= $row['nama']; ?></td>

                                    <td><?= $row['nama_kelas']; ?></td>

                                    <td><?= $row['jumlah_bulan']; ?></td>

                                </tr>

                            <?php

                            }
                        } else {

                            ?>

                            <tr>

                                <td colspan="4">

                                    Belum ada data siswa.

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>