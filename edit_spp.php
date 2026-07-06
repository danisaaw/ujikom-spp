<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
SELECT * FROM tb_spp
WHERE id_spp='$id'
");

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $tahun = $_POST['tahun'];
    $nominal = $_POST['nominal'];

    mysqli_query($koneksi, "
UPDATE tb_spp SET

tahun='$tahun',
nominal='$nominal'

WHERE id_spp='$id'
");

    echo "

<script>

alert('Data SPP berhasil diubah');

document.location='data_spp.php';

</script>

";
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Edit SPP</title>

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

        input {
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

        a {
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

        <h2>Edit Data SPP</h2>

        <form method="POST">

            <label>ID SPP</label>

            <input
                type="text"
                value="<?= $data['id_spp']; ?>"
                readonly>

            <label>Tahun</label>

            <input
                type="number"
                name="tahun"
                value="<?= $data['tahun']; ?>">

            <label>Nominal</label>

            <input
                type="number"
                name="nominal"
                value="<?= $data['nominal']; ?>">

            <button
                type="submit"
                name="update">

                Update

            </button>

            <a href="data_spp.php">

                Kembali

            </a>

        </form>

    </div>

</body>

</html>