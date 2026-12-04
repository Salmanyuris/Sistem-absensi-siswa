<?php
$pageTitles = array(
    'dashboard' => 'Dashboard',
    'home' => 'Absensi',
    'data' => 'Data siswa',
    'detail' => 'Detail siswa',
    'tambah' => 'Tambah siswa',
    'rekap' => 'Rekap absensi',
);
$requestedPage = isset($_GET['page']) && is_string($_GET['page']) ? $_GET['page'] : 'home';
$page = isset($pageTitles[$requestedPage]) ? $requestedPage : 'home';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitles[$page], ENT_QUOTES, 'UTF-8') ?> | Absensi Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="assets/js/app.js" defer></script>
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar" id="primary-sidebar">
            <div class="sidebar-head">
                <a class="brand" href="index.php?page=home">
                    <span class="brand-mark">
                        <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">
                            <path d="M24 14c-4-4-10-5-16-3v20c6-2 12-1 16 3" />
                            <path d="M24 14c4-4 10-5 16-3v20c-6-2-12-1-16 3" />
                            <path d="M24 15v19" />
                            <path d="m17 24 4 4 9-10" class="brand-mark-check" />
                        </svg>
                    </span>
                    <span class="brand-copy">
                        <strong>RuangKelas</strong>
                        <small>Portal sekolah</small>
                    </span>
                </a>
                <button class="sidebar-collapse-toggle" type="button" aria-controls="primary-sidebar" aria-expanded="true" aria-label="Ciutkan sidebar" title="Ciutkan sidebar">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m14.5 5-7 7 7 7" />
                    </svg>
                </button>
            </div>

            <p class="nav-caption">MENU UTAMA</p>
            <nav class="side-nav" id="primary-navigation" aria-label="Navigasi utama">
                <a class="<?= $page === 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard" aria-label="Dashboard" data-tooltip="Dashboard">
                    <span class="nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" />
                        </svg>
                    </span><span class="nav-label">Dashboard</span>
                </a>
                <a class="<?= $page === 'home' ? 'active' : '' ?>" href="index.php?page=home" aria-label="Absensi" data-tooltip="Absensi">
                    <span class="nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M7 3v3m10-3v3M4 9h16M6 5h12a2 2 0 0 1 2 2v12H4V7a2 2 0 0 1 2-2Z" />
                            <path d="m9 15 2 2 4-4" />
                        </svg>
                    </span><span class="nav-label">Absensi</span>
                </a>
                <a class="<?= in_array($page, array('data', 'detail'), true) ? 'active' : '' ?>" href="index.php?page=data" aria-label="Data siswa" data-tooltip="Data siswa">
                    <span class="nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20" />
                            <circle cx="10" cy="8" r="3.5" />
                            <path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M17 15h.5a3.5 3.5 0 0 1 3.5 3.5V20" />
                        </svg>
                    </span><span class="nav-label">Data siswa</span>
                </a>
                <a class="<?= $page === 'rekap' ? 'active' : '' ?>" href="index.php?page=rekap" aria-label="Rekap absensi" data-tooltip="Rekap absensi">
                    <span class="nav-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M6 3h8l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                            <path d="M14 3v5h5M8 17v-3m4 3v-5m4 5v-7" />
                        </svg>
                    </span><span class="nav-label">Rekap absensi</span>
                </a>
            </nav>

            <div class="sidebar-note">
                <span class="note-dot"></span>
                <div>
                    <strong>SMK Warna Dunia</strong>
                    <small>Sistem informasi sekolah</small>
                </div>
            </div>
        </aside>
        <button class="sidebar-backdrop" type="button" aria-label="Tutup menu navigasi" hidden></button>

        <main class="main-content">
            <header class="topbar">
                <div class="topbar-heading">
                    <button class="menu-toggle" type="button" aria-controls="primary-sidebar" aria-expanded="false" aria-label="Buka menu navigasi">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <div>
                        <span class="eyebrow">MANAJEMEN SEKOLAH</span>
                        <h1><?= htmlspecialchars($pageTitles[$page], ENT_QUOTES, 'UTF-8') ?></h1>
                    </div>
                </div>
                <div class="profile-chip">
                    <span class="profile-avatar">A</span>
                    <span><strong>Administrator</strong><small>Panel sekolah</small></span>
                </div>
            </header>

            <section class="content-area">
                <?php
                switch ($page) {
                    case 'dashboard':
                        include "dashboard.php";
                        break;
                    case 'data':
                        include "data.php";
                        break;
                    case 'detail':
                        include "detail-siswa.php";
                        break;
                    case 'tambah':
                        include "form-tambah.php";
                        break;
                    case 'rekap':
                        include "rekap.php";
                        break;
                    case 'home':
                    default:
                        include "home.php";
                        break;
                }
                ?>
            </section>

            <footer class="app-footer">© <?= date('Y') ?> SMK Warna Dunia <span>•</span> Sistem Absensi</footer>
        </main>
    </div>
</body>

</html>
