<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$data = mysqli_query($koneksi, "SELECT * FROM tb_kelas");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas</title>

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

        .page-title h1 {
            color: #1e293b;
            margin-bottom: 5px;
        }

        .page-title p {
            color: #64748b;
            margin-bottom: 25px;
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
            padding: 7px 14px;
            border-radius: 20px;
            margin-right: 12px;
        }

        .btn-hapus {
            text-decoration: none;
            background: #ef4444;
            color: white;
            padding: 7px 12px;
            border-radius: 20px;
        }
    </style>
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <div class="page-title">
            <h1>Data Kelas</h1>
            <p>Kelola data kelas siswa.</p>
        </div>

        <div class="card">

            <a href="tambah_kelas.php" class="btn-tambah">
                + Tambah Kelas
            </a>

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>ID Kelas</th>
                        <th>Nama Kelas</th>
                        <th>Kompetensi Keahlian</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while ($row = mysqli_fetch_assoc($data)) {
                    ?>

                        <tr>

                            <td><?= $no++; ?></td>
                            <td><?= $row['id_kelas']; ?></td>
                            <td><?= $row['nama_kelas']; ?></td>
                            <td><?= $row['komp_keahlian']; ?></td>

                            <td>

                                <a class="btn-edit"
                                    href="edit_kelas.php?id=<?= $row['id_kelas']; ?>">
                                    Edit
                                </a>

                                <a class="btn-hapus"
                                    href="hapus_kelas.php?id=<?= $row['id_kelas']; ?>"
                                    onclick="return confirm('Yakin ingin menghapus data?')">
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