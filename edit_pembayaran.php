<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "
SELECT
tb_pembayaran.*,
tb_siswa.nama,
tb_siswa.nama_kelas,
tb_spp.nominal
FROM tb_pembayaran
JOIN tb_siswa
ON tb_pembayaran.nisn = tb_siswa.nisn
JOIN tb_spp
ON tb_pembayaran.id_spp = tb_spp.id_spp
WHERE id_pembayaran='$id'
");

$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {

    $status = $_POST['status'];
    $tgl_bayar = $_POST['tgl_bayar'];
    $tgl_terakhir = $_POST['tgl_terakhir'];
    $batas = $_POST['batas'];
    $jumlah_bulan = $_POST['jumlah_bulan'];
    $jumlah_bayar = $_POST['jumlah_bayar'];

    $nominal = $row['nominal_bayar'];

    if ($jumlah_bayar >= $nominal) {

        $status = "Sudah Lunas";
        $kembalian = $jumlah_bayar - $nominal;
    } else {

        $status = "Belum Lunas";
        $kembalian = 0;
    }

    mysqli_query($koneksi, "
UPDATE tb_pembayaran SET

status='$status',
tgl_bayar='$tgl_bayar',
tgl_terakhir_bayar='$tgl_terakhir',
batas_pembayaran='$batas',
jumlah_bulan='$jumlah_bulan',
jumlah_bayar='$jumlah_bayar',
kembalian='$kembalian'

WHERE id_pembayaran='$id'
");

    echo "

<script>

alert('Data pembayaran berhasil diubah');

document.location='data_pembayaran.php';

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

    <title>Edit Pembayaran</title>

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

            width: 800px;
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

            margin-bottom: 18px;

        }

        label {

            display: block;
            margin-bottom: 6px;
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
            padding: 12px 25px;
            border-radius: 50px;
            cursor: pointer;

        }

        button:hover {
            background: #8d8f93;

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

        <h2>Edit Pembayaran</h2>

        <form method="POST">

            <div class="form-group">

                <label>Nama Siswa</label>

                <input
                    type="text"
                    value="<?= $row['nama']; ?>"
                    readonly>

            </div>

            <div class="form-group">

                <label>Kelas</label>

                <input
                    type="text"
                    value="<?= $row['nama_kelas']; ?>"
                    readonly>

            </div>

            <div class="form-group">

                <label>Nominal SPP</label>

                <input
                    type="text"
                    value="<?= $row['nominal_bayar']; ?>"
                    readonly>

            </div>

            <div class="form-group">

                <label>Tanggal Bayar</label>

                <input
                    type="date"
                    name="tgl_bayar"
                    value="<?= $row['tgl_bayar']; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Tanggal Terakhir Bayar</label>

                <input
                    type="date"
                    name="tgl_terakhir"
                    value="<?= $row['tgl_terakhir_bayar']; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Batas Pembayaran</label>

                <input
                    type="date"
                    name="batas"
                    value="<?= $row['batas_pembayaran']; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Jumlah Bulan</label>

                <input
                    type="text"
                    name="jumlah_bulan"
                    value="<?= $row['jumlah_bulan']; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Jumlah Bayar</label>

                <input
                    type="number"
                    name="jumlah_bayar"
                    id="jumlah_bayar"
                    value="<?= $row['jumlah_bayar']; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Kembalian</label>

                <input
                    type="text"
                    id="kembalian"
                    value="Rp <?= number_format($row['kembalian'], 0, ',', '.'); ?>"
                    readonly>

            </div>

            <button
                type="submit"
                name="update">

                Update Pembayaran

            </button>

            <a
                href="data_pembayaran.php"
                class="btn">

                Kembali

            </a>

        </form>

    </div>

    <script>
        const bayar = document.getElementById("jumlah_bayar");
        const kembali = document.getElementById("kembalian");

        const nominal = <?= $row['nominal_bayar']; ?>;

        function hitungKembalian() {

            let jumlah = parseInt(bayar.value) || 0;

            if (jumlah >= nominal) {

                kembali.value = "Rp " + (jumlah - nominal).toLocaleString('id-ID');

            } else {

                kembali.value = "Rp 0";

            }

        }

        bayar.addEventListener("keyup", hitungKembalian);

        bayar.addEventListener("change", hitungKembalian);
    </script>

</body>

</html>