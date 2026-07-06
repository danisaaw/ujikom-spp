<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_POST['simpan'])) {[]

    $id_petugas = $_POST['id_petugas'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama_petugas = $_POST['nama_petugas'];
    $level = $_POST['level'];

    mysqli_query($koneksi, "
INSERT INTO tb_petugas
VALUES(
'$id_petugas',
'$username',
'$password',
'$nama_petugas',
'$level'
)");

    echo "

<script>

alert('Data petugas berhasil ditambahkan');

document.location='data_petugas.php';

</script>";
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Tambah Petugas</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Poppins;
        }

        body {
            background: #f1f5f9;
        }

        .container {
            width: 700px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 500;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        button {
            background: #121212;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
        }

        button:hover {
            background: #8d8f93;
        }

        .btn {
            display: inline-block;
            background: #6b7280;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            margin-left: 10px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Tambah Data Petugas</h2>

        <form method="POST">

            <div class="form-group">

                <label>ID Petugas</label>

                <input
                    type="text"
                    name="id_petugas"
                    required>

            </div>

            <div class="form-group">

                <label>Username</label>

                <input
                    type="text"
                    name="username"
                    required>

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    required>

            </div>

            <div class="form-group">

                <label>Nama Petugas</label>

                <input
                    type="text"
                    name="nama_petugas"
                    required>

            </div>

            <div class="form-group">

                <label>Level</label>

                <select name="level">

                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                    <option value="siswa">Siswa</option>

                </select>

            </div>

            <button
                type="submit"
                name="simpan">

                Simpan

            </button>

            <a
                href="data_petugas.php"
                class="btn">

                Kembali

            </a>

        </form>

    </div>

</body>

</html>