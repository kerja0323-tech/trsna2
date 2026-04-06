<?php
include 'koneksi.php';

// menyimpan data id kedalam variabel
$kode_buku   = $_GET['kode_buku'];

// queri atau perintah menghapus data dari tabel
mysqli_query($konek,"delete from buku where kode_buku='$kode_buku'");


// mengalihkan ke halaman index.php
header("location:tampilbuku.php");
?>
