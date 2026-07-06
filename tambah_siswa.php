<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas");
$spp = mysqli_query($koneksi, "SELECT * FROM tb_spp");

if (isset($_POST['simpan'])) {

    $nisn = $_POST['nisn'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    $id_spp = $_POST['id_spp'];

    mysqli_query($koneksi, "
INSERT INTO tb_siswa
VALUES(
'$nisn',
'$nis',
'$nama',
'$id_kelas',
'$nama_kelas',
'$alamat',
'$no_telp',
'$id_spp'
)");

    echo "

<script>

alert('Data siswa berhasil ditambahkan');

document.location='data_siswa.php';

</script>

";
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Tambah Siswa</title>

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

            width: 750px;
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

        <h2>Tambah Data Siswa</h2>

        <form method="POST">

            <div class="form-group">

                <label>NISN</label>

                <input
                    type="text"
                    name="nisn"
                    required>

            </div>

            <div class="form-group">

                <label>NIS</label>

                <input
                    type="text"
                    name="nis"
                    required>

            </div>

            <div class="form-group">

                <label>Nama Siswa</label>

                <input
                    type="text"
                    name="nama"
                    required>

            </div>

            <div class="form-group">

                <label>Kelas</label>

                <select
                    name="id_kelas"
                    id="kelas"
                    required>

                    <?php

                    mysqli_data_seek($kelas, 0);

                    while ($k = mysqli_fetch_assoc($kelas)) {

                    ?>

                        <option
                            value="<?= $k['id_kelas']; ?>"
                            data-kelas="<?= $k['nama_kelas']; ?>">

                            <?= $k['nama_kelas']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <input
                type="hidden"
                name="nama_kelas"
                id="nama_kelas">

            <div class="form-group">

                <label>Alamat</label>

                <input
                    type="text"
                    name="alamat"
                    required>

            </div>

            <div class="form-group">

                <label>No Telepon</label>

                <input
                    type="text"
                    name="no_telp"
                    required>

            </div>

            <div class="form-group">

                <label>Tahun SPP</label>

                <select
                    name="id_spp"
                    required>

                    <?php

                    while ($s = mysqli_fetch_assoc($spp)) {

                    ?>

                        <option
                            value="<?= $s['id_spp']; ?>">

                            <?= $s['tahun']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <button
                type="submit"
                name="simpan">

                Simpan

            </button>

            <a
                href="data_siswa.php"
                class="btn">

                Kembali

            </a>

        </form>

    </div>

    <script>
        const kelas = document.getElementById("kelas");
        const nama = document.getElementById("nama_kelas");

        function isiNamaKelas() {

            let pilih = kelas.options[kelas.selectedIndex];

            nama.value = pilih.dataset.kelas;

        }

        kelas.addEventListener("change", isiNamaKelas);

        window.onload = isiNamaKelas;
    </script>

</body>

</html>