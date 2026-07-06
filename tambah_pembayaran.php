<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$siswa = mysqli_query($koneksi, "
SELECT
tb_siswa.*,
tb_kelas.nama_kelas,
tb_spp.nominal,
tb_spp.id_spp
FROM tb_siswa
JOIN tb_kelas
ON tb_siswa.id_kelas=tb_kelas.id_kelas
JOIN tb_spp
ON tb_siswa.id_spp=tb_spp.id_spp
");

if (isset($_POST['simpan'])) {

    $id_pembayaran = $_POST['id_pembayaran'];
    $nisn = $_POST['nisn'];
    $tgl_bayar = $_POST['tgl_bayar'];
    $tgl_terakhir = $_POST['tgl_terakhir'];
    $batas = $_POST['batas'];
    $jumlah_bulan = $_POST['jumlah_bulan'];
    $id_spp = $_POST['id_spp'];
    $nominal = $_POST['nominal'];
    $jumlah_bayar = $_POST['jumlah_bayar'];

    if ($jumlah_bayar >= $nominal) {

        $status = "Sudah Lunas";
        $kembalian = $jumlah_bayar - $nominal;
    } else {

        $status = "Belum Lunas";
        $kembalian = 0;
    }

    mysqli_query($koneksi, "INSERT INTO tb_pembayaran VALUES(

'$id_pembayaran',
'$status',
'$nisn',
'$tgl_bayar',
'$tgl_terakhir',
'$batas',
'$jumlah_bulan',
'$id_spp',
'$nominal',
'$jumlah_bayar',
'$kembalian'

)");

    echo "

<script>

alert('Pembayaran berhasil disimpan');

document.location='data_pembayaran.php';

</script>

";
}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pembayaran</title>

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
            margin-bottom: 7px;
            font-weight: 500;

        }

        input,
        select {

            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;

        }

        input:focus,
        select:focus {

            border-color: #2563eb;

        }

        button {

            background: #121212;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 50px;
            cursor: pointer;
            font-size: 15px;

        }

        button:hover {

            background: #8d8f93;

        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Tambah Pembayaran</h2>

        <form method="POST">

            <div class="form-group">

                <label>ID Pembayaran</label>

                <input
                    type="text"
                    name="id_pembayaran"
                    placeholder="Contoh : BYR001"
                    required>

            </div>

            <div class="form-group">

                <label>Pilih Siswa</label>

                <select
                    name="nisn"
                    id="siswa"
                    required>

                    <?php

                    while ($row = mysqli_fetch_assoc($siswa)) {

                    ?>

                        <option
                            value="<?= $row['nisn']; ?>"
                            data-id="<?= $row['id_spp']; ?>"
                            data-nama="<?= $row['nama']; ?>"
                            data-kelas="<?= $row['nama_kelas']; ?>"
                            data-nominal="<?= $row['nominal']; ?>">

                            <?= $row['nisn']; ?> - <?= $row['nama']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="form-group">

                <label>Nama Siswa</label>

                <input
                    type="text"
                    id="nama"
                    readonly>

            </div>

            <div class="form-group">

                <label>Kelas</label>

                <input
                    type="text"
                    id="kelas"
                    readonly>

            </div>

            <div class="form-group">

                <label>Tanggal Bayar</label>

                <input
                    type="date"
                    name="tgl_bayar"
                    value="<?= date('Y-m-d'); ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Tanggal Terakhir Bayar</label>

                <input
                    type="date"
                    name="tgl_terakhir"
                    required>

            </div>

            <div class="form-group">

                <label>Batas Pembayaran</label>

                <input
                    type="date"
                    name="batas"
                    required>

            </div>

            <div class="form-group">

                <label>Jumlah Bulan</label>

                <input
                    type="text"
                    name="jumlah_bulan"
                    placeholder="Contoh : 1 Bulan"
                    required>

            </div>

            <input
                type="hidden"
                name="id_spp"
                id="id_spp">

            <div class="form-group">

                <label>Nominal SPP</label>

                <input
                    type="number"
                    name="nominal"
                    id="nominal"
                    readonly>

            </div>

            <div class="form-group">

                <label>Jumlah Bayar</label>

                <input
                    type="number"
                    name="jumlah_bayar"
                    id="jumlah_bayar"
                    required>

            </div>

            <div class="form-group">

                <label>Kembalian</label>

                <input
                    type="text"
                    id="kembalian"
                    readonly>

            </div>

            <button
                type="submit"
                name="simpan">

                Simpan Pembayaran

            </button>

        </form>

    </div>

    <script>
        const siswa = document.getElementById("siswa");
        const nama = document.getElementById("nama");
        const kelas = document.getElementById("kelas");
        const nominal = document.getElementById("nominal");
        const id_spp = document.getElementById("id_spp");
        const jumlah = document.getElementById("jumlah_bayar");
        const kembalian = document.getElementById("kembalian");

        function tampilData() {

            let pilih = siswa.options[siswa.selectedIndex];

            nama.value = pilih.dataset.nama;
            kelas.value = pilih.dataset.kelas;
            nominal.value = pilih.dataset.nominal;
            id_spp.value = pilih.dataset.id;

            hitung();

        }

        function hitung() {

            let bayar = parseInt(jumlah.value) || 0;
            let spp = parseInt(nominal.value) || 0;

            if (bayar >= spp) {

                kembalian.value = "Rp " + (bayar - spp).toLocaleString('id-ID');

            } else {

                kembalian.value = "Rp 0";

            }

        }

        siswa.addEventListener("change", tampilData);

        jumlah.addEventListener("keyup", hitung);

        jumlah.addEventListener("change", hitung);

        window.onload = tampilData;
    </script>

</body>

</html>