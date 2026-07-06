<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "
DELETE FROM tb_petugas
WHERE id_petugas='$id''
");

echo "

<script>

alert('Data petugas berhasil dihapus');

document.location='data_petugas.php';

</script>";
