<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Keamanan: Cek status login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'header.php'; // Berisi tag <html>, <head>, dan link CSS
include 'sidebar.php'; // Berisi navigasi samping dan dropdown menu
?>

<div class="main-content p-4">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <div>
            <h2 class="fw-bold text-primary">Dashboard Utama</h2>
            <p class="text-muted">Selamat datang kembali, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>!</p>
        </div>
        <div class="text-end">
            <span class="badge bg-success p-2">Status: Online</span>
            <p class="small text-muted mb-0"><?= date('d F Y'); ?></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="card-title mb-0">Total Buku</h6>
                        <h3 class="fw-bold mb-0">124</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-info text-white h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-info rounded-circle p-3 me-3">
                        <i class="fas fa-video fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="card-title mb-0">Konten Video</h6>
                        <h3 class="fw-bold mb-0">12</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-box bg-white text-warning rounded-circle p-3 me-3">
                        <i class="fas fa-list-ol fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="card-title mb-0">Data Array</h6>
                        <h3 class="fw-bold mb-0">Aktif</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>Informasi Proyek</h5>
                <p>Proyek ini dikembangkan untuk memenuhi tugas <strong>Junior Coder</strong> dengan mengimplementasikan:</p>
                <ul class="list-group list-group-flush">
                    [cite_start]<li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> Pemrograman Terstruktur PHP [cite: 16]</li>
                    [cite_start]<li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> Manajemen Data Array & Multimedia [cite: 29, 30]</li>
                    [cite_start]<li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> CRUD Master Buku dengan Database [cite: 27, 28]</li>
                </ul>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm text-center p-4">
                <img src="oneska.png" alt="Logo" class="img-fluid mx-auto mb-3" style="max-height: 100px;">
                <h6 class="fw-bold">SMK Negeri 1 Gianyar</h6>
                <p class="small text-muted">Unggul, Berbudaya, Berdaya Saing</p>
                <hr>
                <a href="logout.php" class="btn btn-outline-danger btn-sm w-100">Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>