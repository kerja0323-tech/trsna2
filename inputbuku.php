<?php
    include 'koneksi.php';  
        if (session_status() === PHP_SESSION_NONE) {
        session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>



<!DOCTYPE html>
<html>
<head>
    <title>Input Data Buku</title>
</head>
<body>

<h2>Input Data Buku</h2>
<div class="container" align="LEFT">
    <br>
    <form action="" method="post">      
        <table>
            <tr>
                <td>Kode Buku</td>
                <td><input class="form-control" type="text" name="kode"></td>
            </tr>
            <tr>
                <td>Judul Buku</td>
                <td><input class="form-control" type="text" name="nama" ></td>
            </tr>
                    
            <tr>
                <td>Kategori</td>
                <td><select name="kat" required>
                    <option value="">-- Pilih Kategori Buku --</option>
                    <option value="Agama dan Sastra">Agama dan Sastra</option>
                    <option value="Teknologi dan Informasi">Teknologi dan Informasi</option>
                    <option value="Novel">Novel</option>
                    <option value="Buku Pelajaran">Buku Pelajaran</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td><select name="terbit" required>
                    <option value="">-- Penerbit --</option>
                    <option value="Airlangga">Airlangga</option>
                    <option value="Gramedia">Gramedia</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Tahun Terbit</td>
                <td><input class="form-control" type="text" name="thn"></td>
            </tr>

            <tr>
             <td>
                <input type="submit" class="btn btn-primary" name="save" value="Simpan">
                <button type="button" class="btn btn-success" onclick="window.location.href='tampilbuku.php'"> Lihat Data Buku</button>
            </td>
                        
            </tr>
        </table>
    </form>
    </div>  
</body>
</html>


<?php

if(isset($_POST['save'])){

    mysqli_query($konek,"insert into buku set
    
    kode_buku = '$_POST[kode]',
    nama_buku = '$_POST[nama]',
    kategori='$_POST[kat]',
    penerbit = '$_POST[terbit]',
    tahun = '$_POST[thn]'") or die(mysqli_error($koneksi));

    echo "<script>alert('Data berhasil disimpan');</script>";
}
?>

<?php include 'footer.php'; ?>