<?php
// Konfigurasi Identitas
$nama_website = "SMK NEGERI 1 GIANYAR";
$logo_url = "oneska.png"; 

// Struktur Menu
$menus = [
    [
        "nama" => "Dashboard",
        "icon" => "bi-house-door",
        "link" => "dashboard.php",
        "submenu" => []
    ],
    [
        "nama" => "Master book",
        "icon" => "bi-book",
        "link" => "tampilbuku.php",
        "submenu" => []
    ],
    [
        "nama" => "Konten Materi",
        "icon" => "bi-collection",
        "link" => "#",
        "submenu" => [
            ["nama" => "Video", "link" => "video.php", "icon" => "bi-play-circle"],
            ["nama" => "Array", "link" => "array.php", "icon" => "bi-code-square"]
        ]
    ],
    [
        "nama" => "Logout",
        "icon" => "bi-box-arrow-right",
        "link" => "logout.php", // Pastikan file logout.php sudah ada
        "submenu" => []
    ]
];

$hero_heading = "Selamat Datang di " . $nama_website;
$hero_subtext = "Platform belajar pemrograman dengan materi Video dan konsep Array terlengkap.";
?>

<div class="sidebar shadow">
    <div class="logo-box">
        <img src="<?php echo $logo_url; ?>" alt="Logo" class="rounded-3 mb-2" style="width: 50px;">
       <h6 class="fw-bold mb-0 text-white"><?php echo $nama_website; ?></h6>
    </div>
    
    <div class="mt-4">
        <ul class="nav flex-column">
            <?php foreach ($menus as $key => $menu): ?>
                <?php if (empty($menu['submenu'])): ?>
                    <li class="nav-item">
                        <a href="<?php echo $menu['link']; ?>" class="nav-link">
                            <i class="bi <?php echo $menu['icon']; ?> me-2"></i> <?php echo $menu['nama']; ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#sub<?php echo $key; ?>">
                            <i class="bi <?php echo $menu['icon']; ?> me-2"></i> <?php echo $menu['nama']; ?>
                        </a>
                        <div class="collapse bg-dark" id="sub<?php echo $key; ?>">
                            <ul class="nav flex-column ms-3">
                                <?php foreach ($menu['submenu'] as $sub): ?>
                                    <li class="nav-item">
                                        <a class="nav-link py-2" href="<?php echo $sub['link']; ?>">
                                            <i class="bi <?php echo $sub['icon']; ?> me-2"></i> <?php echo $sub['nama']; ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<div class="main-content">
    <header class="hero-bg text-center shadow">
        <div class="container">
            <h1 class="display-3 fw-bold"><?php echo $hero_heading; ?></h1>
            <p class="fs-5 opacity-75"><?php echo $hero_subtext; ?></p>
            <div class="mt-4">
                <a href="#materi" class="btn btn-light btn-lg px-4 fw-bold text-primary">Eksplor Sekarang</a>
            </div>
        </div>
    </header>