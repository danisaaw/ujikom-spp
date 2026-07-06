<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM tb_petugas");
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Petugas</title>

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

        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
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
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody tr:hover {
            background: #e0f2fe;
        }

        .btn-edit {
            text-decoration: none;
            background: #121212;
            color: white;
            padding: 7px 12px;
            border-radius: 20px;
            margin-right: 5px;
        }

        .btn-edit:hover {
            background: #8d8f93;
        }

        .btn-hapus {
            text-decoration: none;
            background: #ef4444;
            color: white;
            padding: 7px 12px;
            border-radius: 20px;
        }

        .btn-hapus:hover {
            background: #dc2626;
        }

        .level {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            color: white;
        }

        .admin {
            background: #2563eb;
        }

        .petugas {
            background: #16a34a;
        }

        .siswa {
            background: #9333ea;
        }
    </style>

</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <div class="page-title">

            <h1>Data Petugas</h1>

            <p>Kelola data petugas dan administrator.</p>

        </div>

        <div class="card">

            <a href="tambah_petugas.php" class="btn-tambah">

                + Tambah Petugas

            </a>

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>ID Petugas</th>
                        <th>Nama Petugas</th>
                        <th>Username</th>
                        <th>Level</th>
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

                            <td><?= $row['id_petugas']; ?></td>

                            <td><?= $row['nama_petugas']; ?></td>

                            <td><?= $row['username']; ?></td>

                            <td>

                                <span class="level <?= strtolower($row['level']); ?>">

                                    <?= $row['level']; ?>

                                </span>

                            </td>

                            <td>

                                <a
                                    class="btn-edit"
                                    href="edit_petugas.php?id=<?= $row['id_petugas']; ?>">

                                    Edit

                                </a>

                                <a
                                    class="btn-hapus"
                                    href="hapus_petugas.php?id=<?= $row['id_petugas']; ?>"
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

</body>

</html>