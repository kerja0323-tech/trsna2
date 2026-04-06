<?php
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
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Koleksi Buku</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="main-content">
        <div class="content-header">
            <div class="judul"> 
                <h2>Koleksi Data Buku</h2>
                <p>Kelola daftar buku perpustakaan Anda dengan mudah.</p>
            </div>
            <div class="action-bar">
                <a class="tombol-tambah" href="inputbuku.php">+ Tambah Buku Baru</a>
            </div>
        </div>

        <div class="table-container">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    include 'koneksi.php';
                    $no = 1;
                    $data = mysqli_query($konek,"SELECT * FROM buku");
                    while($ambildata = mysqli_fetch_array($data)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><span class="badge-code"><?php echo $ambildata['kode_buku']; ?></span></td>
                        <td class="text-bold"><?php echo $ambildata['nama_buku']; ?></td>
                        <td><?php echo $ambildata['kategori']; ?></td>
                        <td><?php echo $ambildata['penerbit']; ?></td>
                        <td><?php echo $ambildata['tahun']; ?></td>
                        <td class="text-center">
                            <a class="btn-edit" href="editbuku.php?kode_buku=<?php echo $ambildata['kode_buku']; ?>">Edit</a>
                            <a class="btn-delete" href="hapusbuku.php?kode_buku=<?= $ambildata['kode_buku']; ?>"
                               onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    <?php 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php include 'footer.php'; ?>