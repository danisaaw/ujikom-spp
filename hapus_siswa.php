<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "
DELETE FROM tb_siswa
WHERE nisn='$id'
");

echo "

<script>

alert('Data siswa berhasil dihapus');

document.location='data_siswa.php';

</script>";
