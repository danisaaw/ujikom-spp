<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $id_kelas = $_POST['id_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $komp_keahlian = $_POST['komp_keahlian'];

    mysqli_query($koneksi, "
INSERT INTO tb_kelas
VALUES(
'$id_kelas',
'$nama_kelas',
'$komp_keahlian'
)
");

    echo "

<script>

alert('Data kelas berhasil ditambahkan');

document.location='data_kelas.php';

</script>

";
}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Tambah Kelas</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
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

        h2 {

            margin-bottom: 25px;
            color: #1e293b;

        }

        .form-group {

            margin-bottom: 20px;

        }

        label {

            display: block;
            margin-bottom: 8px;
            font-weight: 500;

        }

        input {

            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;

        }

        button {

            background: #121212;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 50px;
            cursor: pointer;

        }

        button:hover {

            background: #8d8f93;

        }

        .btn-kembali {

            display: inline-block;
            padding: 10px 22px;
            background: #6b7280;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            margin-left: 12px;

        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Tambah Data Kelas</h2>

        <form method="POST">

            <div class="form-group">

                <label>ID Kelas</label>

                <input
                    type="text"
                    name="id_kelas"
                    placeholder="Contoh : K01"
                    required>

            </div>

            <div class="form-group">

                <label>Nama Kelas</label>

                <input
                    type="text"
                    name="nama_kelas"
                    placeholder="Contoh : TPLP01"
                    required>

            </div>

            <div class="form-group">

                <label>Kompetensi Keahlian</label>

                <input
                    type="text"
                    name="komp_keahlian"
                    placeholder="Contoh : Pemrograman"
                    required>

            </div>

            <button
                type="submit"
                name="simpan">

                Simpan

            </button>

            <a
                href="data_kelas.php"
                class="btn-kembali">

                Kembali

            </a>

        </form>

    </div>

</body>

</html>
