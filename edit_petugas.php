<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
SELECT * FROM tb_petugas
WHERE id_petugas='$id'
");

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $nama = $_POST['nama_petugas'];
    $level = $_POST['level'];

    mysqli_query($koneksi, "
UPDATE tb_petugas SET

username='$username',
password='$password',
nama_petugas='$nama',
level='$level'

WHERE id_petugas='$id'
");

    echo "

<script>

alert('Data petugas berhasil diubah');

document.location='data_petugas.php';

</script>";
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Edit Petugas</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            font-family: Poppins;
        }

        .container {
            width: 700px;
            margin: 40px auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
        }

        input,
        select {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        button {
            background: #121212;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 50px;
        }

        .btn {
            background: #6b7280;
            padding: 12px 20px;
            border-radius: 50px;
            color: white;
            text-decoration: none;
            margin-left: 10px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Edit Data Petugas</h2>

        <form method="POST">

            <label>ID Petugas</label>

            <input
                type="text"
                value="<?= $data['id_petugas']; ?>"
                readonly>

            <label>Username</label>

            <input
                type="text"
                name="username"
                value="<?= $data['username']; ?>">

            <label>Password</label>

            <input
                type="text"
                name="password"
                value="<?= $data['password']; ?>">

            <label>Nama Petugas</label>

            <input
                type="text"
                name="nama_petugas"
                value="<?= $data['nama_petugas']; ?>">

            <label>Level</label>

            <select name="level">

                <option value="admin" <?= $data['level'] == "admin" ? "selected" : ""; ?>>Admin</option>

                <option value="petugas" <?= $data['level'] == "petugas" ? "selected" : ""; ?>>Petugas</option>

                <option value="siswa" <?= $data['level'] == "siswa" ? "selected" : ""; ?>>Siswa</option>

            </select>

            <button
                type="submit"
                name="update">

                Update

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