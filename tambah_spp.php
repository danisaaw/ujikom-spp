<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $id_spp = $_POST['id_spp'];
    $tahun = $_POST['tahun'];
    $nominal = $_POST['nominal'];

    mysqli_query($koneksi, "
INSERT INTO tb_spp
VALUES(
'$id_spp',
'$tahun',
'$nominal'
)");

    echo "

<script>

alert('Data SPP berhasil ditambahkan');

document.location='data_spp.php';

</script>

";
}.

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah SPP</title>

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
            padding: 12px 20px;
            background: #6b7280;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            margin-left: 10px;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Tambah Data SPP</h2>

        <form method="POST">

            <div class="form-group">

                <label>ID SPP</label>

                <input
                    type="text"
                    name="id_spp"
                    placeholder="SPP001"
                    required>

            </div>

            <div class="form-group">

                <label>Tahun</label>

                <input
                    type="number"
                    name="tahun"
                    placeholder="2026"
                    required>

            </div>

            <div class="form-group">

                <label>Nominal</label>

                <input
                    type="number"
                    name="nominal"
                    placeholder="500000"
                    required>

            </div>

            <button
                type="submit"
                name="simpan">

                Simpan

            </button>

            <a
                href="data_spp.php"
                class="btn">

                Kembali

            </a>

        </form>

    </div>

</body>

</html>