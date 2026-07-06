<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$query = mysqli_query($koneksi, "
SELECT
tb_pembayaran.*,
tb_siswa.nama,
tb_siswa.nama_kelas,
tb_spp.tahun
FROM tb_pembayaran
JOIN tb_siswa
ON tb_pembayaran.nisn = tb_siswa.nisn
JOIN tb_spp
ON tb_pembayaran.id_spp = tb_spp.id_spp
ORDER BY tb_pembayaran.tgl_bayar DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pembayaran</title>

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
            font-size: 14px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .08);
        }

        .btn-tambah {
            display: inline-block;
            text-decoration: none;
            background: #121212;
            color: white;
            padding: 12px 18px;
            border-radius: 50px;
            margin-bottom: 20px;
            transition: .3s;
            font-weight: 500;
        }

        .btn-tambah:hover {
            background: #8d8f93;
        }

        .tabel {
            width: 100%;
            border-collapse: collapse;
        }

        .tabel thead {
            background: #1e293b;
            color: white;
        }

        .tabel th {
            padding: 15px;
            text-align: left;
            font-size: 14px;
        }

        .tabel td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        .tabel tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .tabel tbody tr:hover {
            background: #e0f2fe;
        }

        .status-lunas,
        .status-belum {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 20px;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            min-width: 130px;
        }

        .status-lunas {
            background: #16a34a;
        }

        .status-belum {
            background: #dc2626;
        }

        .btn-edit,
        .btn-hapus {

            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            color: white;
            margin-bottom: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;

        }

        .btn-edit {

            background: #121212;
            margin-right: 6px;

        }

        .btn-hapus {

            background: #ef4444;

        }

        .btn-detail {

            display: inline-block;
            padding: 8px 15px;
            border-radius: 20px;
            background: #121212;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-right: 6px;

        }

        .btn-detail:hover {

            background: #8d8f93;

        }

        @media(max-width:768px) {

            .sidebar {
                width: 220px;
            }

            .content {
                margin-left: 220px;
                width: calc(100% - 220px);
                padding: 20px;
            }

            .tabel {
                display: block;
                overflow-x: auto;
            }

        }
    </style>

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <div class="page-title">

            <h1>Data Pembayaran</h1>

            <p>Kelola seluruh transaksi pembayaran SPP siswa.</p>

        </div>

        <div class="card">

            <a href="tambah_pembayaran.php"
                class="btn-tambah">

                + Tambah Pembayaran

            </a>

            <table class="tabel">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>ID Pembayaran</th>

                        <th>Nama</th>

                        <th>Kelas</th>

                        <th>Status</th>

                        <th>Tanggal Bayar</th>

                        <th>Nominal</th>

                        <th>Jumlah Bayar</th>

                        <th>Kembalian</th>

                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($query)) {
                    ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= $row['id_pembayaran']; ?></td>

                            <td><?= $row['nama']; ?></td>

                            <td><?= $row['nama_kelas']; ?></td>

                            <td>

                                <?php
                                if ($row['status'] == "Sudah Lunas") {
                                    echo "<span class='status-lunas'>Sudah Lunas</span>";
                                } else {
                                    echo "<span class='status-belum'>Belum Lunas</span>";
                                }
                                ?>

                            </td>

                            <td><?= $row['tgl_bayar']; ?></td>

                            <td>
                                Rp <?= number_format($row['nominal_bayar'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                Rp <?= number_format($row['kembalian'], 0, ',', '.'); ?>
                            </td>

                            <td style="white-space:nowrap;">

                                <a
                                    class="btn-detail"
                                    href="detail_pembayaran.php?id=<?= $row['id_pembayaran']; ?>">
                                    Detail
                                </a>

                                <a
                                    class="btn-edit"
                                    href="edit_pembayaran.php?id=<?= $row['id_pembayaran']; ?>">
                                    Edit
                                </a>

                                <a
                                    class="btn-hapus"
                                    href="hapus_pembayaran.php?id=<?= $row['id_pembayaran']; ?>"
                                    onclick="return confirm('Yakin ingin menghapus data pembayaran ini?')">
                                    Hapus
                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>