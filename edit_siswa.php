<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
SELECT * FROM tb_siswa
WHERE nisn='$id'
");

$data = mysqli_fetch_assoc($query);

$kelas = mysqli_query($koneksi, "SELECT * FROM tb_kelas");
$spp = mysqli_query($koneksi, "SELECT * FROM tb_spp");

if (isset($_POST['update'])) {

    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $alamat = $_POST['alamat'];
    $no_telp = $_POST['no_telp'];
    $id_spp = $_POST['id_spp'];

    mysqli_query($koneksi, "
UPDATE tb_siswa SET

nis='$nis',
nama='$nama',
id_kelas='$id_kelas',
nama_kelas='$nama_kelas',
alamat='$alamat',
no_telp='$no_telp',
id_spp='$id_spp'

WHERE nisn='$id'
");

    echo "

<script>

alert('Data siswa berhasil diubah');

document.location='data_siswa.php';

</script>";
}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Edit Siswa</title>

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

        <h2>Edit Data Siswa</h2>

        <form method="POST">

            <div class="form-group">

                <label>NISN</label>

                <input
                    type="text"
                    value="<?= $data['nisn']; ?>"
                    readonly>

            </div>

            <div class="form-group">

                <label>NIS</label>

                <input
                    type="text"
                    name="nis"
                    value="<?= $data['nis']; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Nama</label>

                <input
                    type="text"
                    name="nama"
                    value="<?= $data['nama']; ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Kelas</label>

                <select
                    name="id_kelas"
                    id="kelas">

                    <?php

                    while ($k = mysqli_fetch_assoc($kelas)) {

                        $selected = ($k['id_kelas'] == $data['id_kelas']) ? "selected" : "";

                    ?>

                        <option
                            value="<?= $k['id_kelas']; ?>"
                            data-kelas="<?= $k['nama_kelas']; ?>"
                            <?= $selected; ?>>

                            <?= $k['nama_kelas']; ?>

                        </option>

                    <?php } ?>

                </select>

                <input
                    type="hidden"
                    name="nama_kelas"
                    id="nama_kelas"
                    value="<?= $data['nama_kelas']; ?>">

                <div class="form-group">

                    <label>Alamat</label>

                    <input
                        type="text"
                        name="alamat"
                        value="<?= $data['alamat']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>No Telepon</label>

                    <input
                        type="text"
                        name="no_telp"
                        value="<?= $data['no_telp']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Tahun SPP</label>

                    <select
                        name="id_spp">

                        <?php

                        while ($s = mysqli_fetch_assoc($spp)) {

                            $pilih = ($s['id_spp'] == $data['id_spp']) ? "selected" : "";

                        ?>

                            <option
                                value="<?= $s['id_spp']; ?>"
                                <?= $pilih; ?>>

                                <?= $s['tahun']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <button
                    type="submit"
                    name="update">

                    Update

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

        function isiKelas() {

            let pilih = kelas.options[kelas.selectedIndex];

            nama.value = pilih.dataset.kelas;

        }

        kelas.addEventListener("change", isiKelas);

        window.onload = isiKelas;
    </script>

</body>

</html>