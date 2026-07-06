<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT
tb_siswa.*,
tb_kelas.nama_kelas,
tb_spp.tahun
FROM tb_siswa
JOIN tb_kelas ON tb_siswa.id_kelas=tb_kelas.id_kelas
JOIN tb_spp ON tb_siswa.id_spp=tb_spp.id_spp");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>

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
            color: #1e293b;
            margin-bottom: 5px;
        }

        .page-title p {
            color: #64748b;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .btn-tambah {
            display: inline-block;
            text-decoration: none;
            background: #121212;
            color: white;
            padding: 12px 18px;
            border-radius: 50px;
            margin-bottom: 20px;
        }

        .btn-tambah:hover {
            background: #8d8f93;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #1e293b;
            color: white;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #e0f2fe;
        }

        .btn-edit {
            background: #121212;
            color: white;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 20px;
        }

        .btn-hapus {
            background: #ef4444;
            color: white;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 20px;
            margin-left: 10px;
        }

        .tabel {
            overflow: auto;
        }
    </style>

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <div class="page-title">

            <h1>Data Siswa</h1>

            <p>Kelola data siswa.</p>

        </div>

        <div class="card">

            <a href="tambah_siswa.php" class="btn-tambah">

                + Tambah Siswa

            </a>

            <div class="tabel">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>NISN</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Tahun SPP</th>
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

                                <td><?= $row['nisn']; ?></td>

                                <td><?= $row['nis']; ?></td>

                                <td><?= $row['nama']; ?></td>

                                <td><?= $row['nama_kelas']; ?></td>

                                <td><?= $row['alamat']; ?></td>

                                <td><?= $row['no_telp']; ?></td>

                                <td><?= $row['tahun']; ?></td>

                                <td>

                                    <a
                                        class="btn-edit"
                                        href="edit_siswa.php?id=<?= $row['nisn']; ?>">
                                        Edit
                                    </a>

                                    <a
                                        class="btn-hapus"
                                        href="hapus_siswa.php?id=<?= $row['nisn']; ?>"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </a>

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