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
	<title>Sisten Informasi SMK Negeri 1 Gianyar</title>
</head>
<body>
	<h3>Edit Data Buku</h3>

	<?php 
	include "koneksi.php";
	$kode_buku = $_GET['kode_buku'];
	$data = mysqli_query($konek,"SELECT * FROM buku WHERE kode_buku='$kode_buku'");
	while($ambildata = mysqli_fetch_array($data)){
	?>

	<form action="updatebuku.php" method="post">		
		<table>
			<tr>
				<td>Kode Buku</td>
				<td>
					<input type="hidden" name="kode_lama" value="<?php echo $ambildata['kode_buku']; ?>">
					<input type="text" name="kode" size="20" value="<?php echo $ambildata['kode_buku']; ?>">
				</td>					
			</tr>	
			<tr>
				<td>Judul Buku</td>
				<td>
					<input type="text" name="nama" size="50" value="<?php echo $ambildata['nama_buku']; ?>">
				</td>				
			</tr>	

			<tr>
				<td>Kategori Buku </td>
				<td>
					<select name="kat">
					    <option value="Agama dan Sastra" <?= ($ambildata['kategori']=='Agama dan Sastra') ? 'selected' : ''; ?>>Agama dan Sastra</option>
					    <option value="Teknologi dan Informasi" <?= ($ambildata['kategori']=='Teknologi dan Informasi') ? 'selected' : ''; ?>>Teknologi dan Informasi</option>
					    <option value="Novel" <?= ($ambildata['kategori']=='Novel') ? 'selected' : ''; ?>>Novel</option>
					    <option value="Buku Pelajaran" <?= ($ambildata['kategori']=='Buku Pelajaran') ? 'selected' : ''; ?>>Buku Pelajaran</option>
					</select>
				</td>				
			</tr>	


			<tr>
				<td>Penerbit</td>
				<td>
					<select name="terbit">
					    <option value="Airlangga" <?= ($ambildata['penerbit']=='Airlangga') ? 'selected' : ''; ?>>Airlangga</option>
					    <option value="Gramedia" <?= ($ambildata['penerbit']=='Gramedia') ? 'selected' : ''; ?>>Gramedia</option>
					</select>
				</td>				
			</tr>	

			<tr>
                <td>Tahun Terbit</td>
                <td>
					<input type="text" name="thn" size="50" value="<?php echo $ambildata['tahun']; ?>">
				</td>
            </tr>

            <tr>
             <td>
                <input type="submit" class="btn btn-primary" name="update" value="Update">
                <button type="button" class="btn btn-success" onclick="window.location.href='tampilbuku.php'"> Lihat Data Buku</button>
            </td>
                        
            </tr>
							
		</table>
	</form>
	<?php } ?>
</body>
</html>

<?php include 'footer.php'; ?>