<?php

include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "
DELETE FROM tb_spp
WHERE id_spp='$id'
");

echo "

<script>

alert('Data berhasil dihapus');

document.location='data_spp.php';

</script>

";
