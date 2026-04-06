<?php
include 'koneksi.php';

$kode_lama = $_POST['kode_lama']; // PATOKAN
$kode      = $_POST['kode'];      // NILAI BARU
$judul     = $_POST['nama'];
$kate      = $_POST['kat'];
$terbit    = $_POST['terbit'];
$th        = $_POST['thn'];

$query = mysqli_query($konek,
    "UPDATE buku SET
        kode_buku='$kode',
        nama_buku='$judul',
        kategori='$kate',
        penerbit='$terbit',
        tahun='$th'
     WHERE kode_buku='$kode_lama'"
);

if ($query) {
    header("location:tampilbuku.php");
} else {
    echo "Update gagal";
}
?>
