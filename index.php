<?php
require_once __DIR__ . "/app-helpers.php";
auth_require_authenticated();

$pageTitles = array(
    'dashboard' => 'Dashboard',
    'home' => 'Absensi',
    'qr' => 'QR absensi',
    'data' => 'Data siswa',
    'detail' => 'Detail siswa',
    'tambah' => 'Tambah siswa',
    'rekap' => 'Rekap absensi',
    'access' => 'Manajemen akses',
    'activity' => 'Log aktivitas',
    'profile' => 'Pengaturan profil',
);
$requestedPage = isset($_GET['page']) && is_string($_GET['page']) ? $_GET['page'] : 'dashboard';
$page = isset($pageTitles[$requestedPage]) ? $requestedPage : 'dashboard';
if ($page === 'access') {
    require_once __DIR__ . "/app/Controllers/AccessController.php";
    $accessController = new AccessController();
    $accessController->handlePost();
}
if ($page === 'profile') {
    require_once __DIR__ . "/app/Controllers/ProfileController.php";
    $profileController = new ProfileController();
    $profileController->handlePost();
}
if ($page === 'activity') {
    require_once __DIR__ . "/app/Controllers/ActivityController.php";
    $activityController = new ActivityController();
}
if ($page === 'qr') {
    require_once __DIR__ . "/app/Controllers/AttendanceQrController.php";
    $attendanceQrController = new AttendanceQrController();
    $attendanceQrController->handleAdminPost();
}
$currentUser = auth_current_user();
$roleLabel = $currentUser["role"] === "admin" ? "Administrator" : "Guru";
$profileTitle = isset($currentUser["job_title"]) && $currentUser["job_title"] !== ""
    ? $currentUser["job_title"]
    : $roleLabel;
$avatarLabel = preg_match('/^./us', $currentUser["display_name"], $avatarMatch) ? $avatarMatch[0] : "U";
$profilePhotoUrl = auth_profile_photo_url(
    isset($currentUser["profile_photo"]) ? $currentUser["profile_photo"] : ""
);
$csrfToken = csrf_token();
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
    <link rel="icon" type="image/png" href="assets/images/logo-biru.png">
    <link rel="icon" type="image/png" href="assets/images/logo-putih.png" media="(prefers-color-scheme: dark)">
    <link rel="stylesheet" href="assets/css/tailwind.css">
    <script src="assets/js/anime.min.js" defer></script>
    <script src="assets/js/app.js" defer></script>
    <?php if ($page === 'qr') { ?>
        <script src="assets/js/attendance-qr.js" defer></script>
    <?php } ?>
</head>

<body>
    <div class="app-shell">
        <aside class="sidebar" id="primary-sidebar">
            <div class="sidebar-head mb-9 flex min-w-0 items-center gap-2">
                <a class="brand flex min-w-0 flex-1 items-center gap-3 px-1.5 text-white no-underline hover:text-white" href="index.php?page=home">
                    <span class="brand-mark inline-flex h-[42px] w-[42px] flex-none items-center justify-center">
                        <img src="assets/images/logo-putih.png" alt="" width="42" height="34" class="h-[34px] w-[42px] object-contain">
                    </span>
                    <span class="brand-copy min-w-0 whitespace-nowrap">
                        <strong class="block font-semibold tracking-tight">RuangKelas</strong>
                        <small class="mt-1 block text-[11px] text-slate-400">Portal sekolah</small>
                    </span>
                </a>
                <button class="sidebar-collapse-toggle inline-flex h-9 w-8 flex-none items-center justify-center rounded-lg border border-white/10 bg-white/5 text-slate-300 transition hover:bg-white/10 hover:text-white focus-visible:outline-white" type="button" aria-controls="primary-sidebar" aria-expanded="true" aria-label="Ciutkan sidebar" title="Ciutkan sidebar">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m14.5 5-7 7 7 7" />
                    </svg>
                </button>
            </div>

            <p class="nav-caption mb-3 px-2 text-[10px] font-semibold tracking-[.16em] text-slate-400">MENU</p>
            <nav class="side-nav grid gap-1.5" id="primary-navigation" aria-label="Navigasi utama">
                <a class="<?= $page === 'dashboard' ? 'active' : '' ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-medium text-slate-300 no-underline transition duration-200 hover:bg-white/[.07] hover:text-white focus-visible:outline-white <?= $page === 'dashboard' ? 'bg-white/10 text-white' : '' ?>" href="index.php?page=dashboard" aria-label="Dashboard" data-tooltip="Dashboard" <?= $page === 'dashboard' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon inline-flex h-6 w-6 flex-none items-center justify-center text-slate-400 transition-colors group-hover:text-white" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" />
                        </svg>
                    </span><span class="nav-label">Dashboard</span>
                </a>
                <a class="<?= $page === 'home' ? 'active' : '' ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-medium text-slate-300 no-underline transition duration-200 hover:bg-white/[.07] hover:text-white focus-visible:outline-white <?= $page === 'home' ? 'bg-white/10 text-white' : '' ?>" href="index.php?page=home" aria-label="Absensi" data-tooltip="Absensi" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon inline-flex h-6 w-6 flex-none items-center justify-center text-slate-400 transition-colors" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M7 3v3m10-3v3M4 9h16M6 5h12a2 2 0 0 1 2 2v12H4V7a2 2 0 0 1 2-2Z" />
                            <path d="m9 15 2 2 4-4" />
                        </svg>
                    </span><span class="nav-label">Absensi</span>
                </a>
                <a class="<?= $page === 'qr' ? 'active' : '' ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-medium text-slate-300 no-underline transition duration-200 hover:bg-white/[.07] hover:text-white focus-visible:outline-white <?= $page === 'qr' ? 'bg-white/10 text-white' : '' ?>" href="index.php?page=qr" aria-label="QR absensi" data-tooltip="QR absensi" <?= $page === 'qr' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon inline-flex h-6 w-6 flex-none items-center justify-center text-slate-400 transition-colors" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h2v2h-2zM18 14h2v2h-2zM14 18h2v2h-2zM18 18h2v2h-2z" />
                        </svg>
                    </span><span class="nav-label">QR absensi</span>
                </a>
                <a class="<?= in_array($page, array('data', 'detail'), true) ? 'active' : '' ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-medium text-slate-300 no-underline transition duration-200 hover:bg-white/[.07] hover:text-white focus-visible:outline-white <?= in_array($page, array('data', 'detail'), true) ? 'bg-white/10 text-white' : '' ?>" href="index.php?page=data" aria-label="Data siswa" data-tooltip="Data siswa" <?= in_array($page, array('data', 'detail'), true) ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon inline-flex h-6 w-6 flex-none items-center justify-center text-slate-400 transition-colors" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20" />
                            <circle cx="10" cy="8" r="3.5" />
                            <path d="M16 4.8a3.5 3.5 0 0 1 0 6.4M17 15h.5a3.5 3.5 0 0 1 3.5 3.5V20" />
                        </svg>
                    </span><span class="nav-label">Data siswa</span>
                </a>
                <a class="<?= $page === 'rekap' ? 'active' : '' ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-medium text-slate-300 no-underline transition duration-200 hover:bg-white/[.07] hover:text-white focus-visible:outline-white <?= $page === 'rekap' ? 'bg-white/10 text-white' : '' ?>" href="index.php?page=rekap" aria-label="Rekap absensi" data-tooltip="Rekap absensi" <?= $page === 'rekap' ? 'aria-current="page"' : '' ?>>
                    <span class="nav-icon inline-flex h-6 w-6 flex-none items-center justify-center text-slate-400 transition-colors" aria-hidden="true">
                        <svg viewBox="0 0 24 24" focusable="false">
                            <path d="M6 3h8l4 4v14H6a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                            <path d="M14 3v5h5M8 17v-3m4 3v-5m4 5v-7" />
                        </svg>
                    </span><span class="nav-label">Rekap absensi</span>
                </a>
                <?php if ($currentUser["role"] === "admin") { ?>
                    <a class="<?= $page === 'access' ? 'active' : '' ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-medium text-slate-300 no-underline transition duration-200 hover:bg-white/[.07] hover:text-white focus-visible:outline-white <?= $page === 'access' ? 'bg-white/10 text-white' : '' ?>" href="index.php?page=access" aria-label="Manajemen akses" data-tooltip="Manajemen akses" <?= $page === 'access' ? 'aria-current="page"' : '' ?>>
                        <span class="nav-icon inline-flex h-6 w-6 flex-none items-center justify-center text-slate-400 transition-colors" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20" />
                                <circle cx="10" cy="8" r="3.5" />
                                <path d="M17 8v6m-3-3h6" />
                            </svg>
                        </span><span class="nav-label">Manajemen akses</span>
                    </a>
                    <a class="<?= $page === 'activity' ? 'active' : '' ?> flex min-h-11 items-center gap-3 rounded-xl px-3 text-[13px] font-medium text-slate-300 no-underline transition duration-200 hover:bg-white/[.07] hover:text-white focus-visible:outline-white <?= $page === 'activity' ? 'bg-white/10 text-white' : '' ?>" href="index.php?page=activity" aria-label="Log aktivitas" data-tooltip="Log aktivitas" <?= $page === 'activity' ? 'aria-current="page"' : '' ?>>
                        <span class="nav-icon inline-flex h-6 w-6 flex-none items-center justify-center text-slate-400 transition-colors" aria-hidden="true">
                            <svg viewBox="0 0 24 24" focusable="false">
                                <path d="M4 5h16M4 12h16M4 19h16" />
                                <circle cx="7" cy="5" r="1" /><circle cx="7" cy="12" r="1" /><circle cx="7" cy="19" r="1" />
                            </svg>
                        </span><span class="nav-label">Log aktivitas</span>
                    </a>
                <?php } ?>
            </nav>

            <div class="sidebar-note mt-auto flex items-center gap-3 border-t border-white/10 px-2 pt-4">
                <span class="note-dot h-2 w-2 flex-none rounded-full bg-emerald-400 ring-4 ring-emerald-400/10"></span>
                <div class="min-w-0">
                    <strong class="block truncate text-[11px] font-semibold">SMK Warna Dunia</strong>
                    <small class="mt-1 block text-[10px] text-slate-400">Sistem informasi sekolah</small>
                </div>
            </div>
        </aside>
        <button class="sidebar-backdrop" type="button" aria-label="Tutup menu navigasi" hidden></button>

        <main class="main-content">
            <header class="topbar flex min-h-[72px] items-center justify-between gap-2 border-b border-slate-200 bg-white px-3 py-3 sm:min-h-[88px] sm:px-6 sm:py-4 lg:px-9">
                <div class="topbar-heading flex min-w-0 items-center gap-2 sm:gap-3">
                    <button class="menu-toggle hidden h-10 w-10 flex-none flex-col items-center justify-center gap-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50" type="button" aria-controls="primary-sidebar" aria-expanded="false" aria-label="Buka menu navigasi">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <div class="min-w-0">
                        <span class="eyebrow hidden text-[9px] font-semibold tracking-[.16em] text-slate-400 sm:block">MANAJEMEN SEKOLAH</span>
                        <h1 class="mt-1 truncate text-base font-semibold tracking-tight text-slate-800 sm:text-lg"><?= htmlspecialchars($pageTitles[$page], ENT_QUOTES, 'UTF-8') ?></h1>
                    </div>
                </div>
                <div class="profile-menu relative flex-none">
                    <button class="profile-trigger inline-flex min-h-10 items-center gap-2 rounded-xl border border-transparent px-1.5 py-1 text-left transition hover:border-slate-200 hover:bg-slate-50" type="button" aria-label="Buka menu profil" aria-controls="profile-menu-panel" aria-expanded="false" aria-haspopup="true">
                        <span class="profile-avatar inline-flex h-8 w-8 flex-none items-center justify-center overflow-hidden rounded-full bg-blue-50 text-sm font-semibold text-blue-700 sm:h-9 sm:w-9">
                            <?php if ($profilePhotoUrl !== "") { ?>
                                <img src="<?= htmlspecialchars($profilePhotoUrl, ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($currentUser["display_name"], ENT_QUOTES, "UTF-8") ?>" class="h-full w-full object-cover">
                            <?php } else { ?>
                                <span role="img" aria-label="<?= htmlspecialchars($currentUser["display_name"], ENT_QUOTES, "UTF-8") ?>"><?= htmlspecialchars($avatarLabel, ENT_QUOTES, "UTF-8") ?></span>
                            <?php } ?>
                        </span>
                        <span class="hidden min-w-0 sm:block"><strong class="block max-w-32 truncate text-[11px] font-semibold text-slate-700"><?= htmlspecialchars($currentUser["display_name"], ENT_QUOTES, "UTF-8") ?></strong><small class="mt-0.5 block max-w-32 truncate text-[10px] text-slate-400"><?= htmlspecialchars($profileTitle, ENT_QUOTES, "UTF-8") ?></small></span>
                        <svg class="profile-chevron h-4 w-4 flex-none text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div class="profile-menu-panel absolute right-0 top-[calc(100%+0.5rem)] z-50 w-64 max-w-[calc(100vw-1.5rem)] overflow-hidden rounded-xl border border-slate-200 bg-white p-2 shadow-xl" id="profile-menu-panel" hidden>
                        <div class="border-b border-slate-100 px-3 py-2.5">
                            <p class="text-[10px] font-semibold tracking-[.12em] text-slate-400">AKUN AKTIF</p>
                            <strong class="mt-1 block truncate text-sm font-semibold text-slate-800"><?= htmlspecialchars($currentUser["display_name"], ENT_QUOTES, "UTF-8") ?></strong>
                            <small class="mt-0.5 block text-xs text-slate-500"><?= htmlspecialchars($roleLabel, ENT_QUOTES, "UTF-8") ?></small>
                            <?php if (isset($currentUser["job_title"]) && $currentUser["job_title"] !== "") { ?>
                                <small class="mt-0.5 block truncate text-xs text-slate-500"><?= htmlspecialchars($currentUser["job_title"], ENT_QUOTES, "UTF-8") ?></small>
                            <?php } ?>
                        </div>
                        <a href="index.php?page=profile" class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 text-slate-700 no-underline transition hover:bg-blue-50 hover:text-blue-800">
                            <svg class="h-5 w-5 flex-none text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M5 20v-1a7 7 0 0 1 14 0v1"/></svg>
                            <span><strong class="block text-xs font-semibold">Pengaturan profil</strong><small class="text-[10px] text-slate-500">Nama, foto, dan jabatan</small></span>
                        </a>
                        <a href="change-password.php" class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-slate-700 no-underline transition hover:bg-blue-50 hover:text-blue-800">
                            <svg class="h-5 w-5 flex-none text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/></svg>
                            <span><strong class="block text-xs font-semibold">Ubah kata sandi</strong><small class="text-[10px] text-slate-500">Keamanan akun</small></span>
                        </a>
                        <?php if ($currentUser["role"] === "admin") { ?>
                            <a href="index.php?page=access" class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-slate-700 no-underline transition hover:bg-blue-50 hover:text-blue-800">
                                <svg class="h-5 w-5 flex-none text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20"/><circle cx="10" cy="8" r="3.5"/><path d="M17 8v6m-3-3h6"/></svg>
                                <span><strong class="block text-xs font-semibold">Manajemen akses</strong><small class="text-[10px] text-slate-500">Kelola akun guru</small></span>
                            </a>
                        <?php } ?>
                        <div class="my-1 border-t border-slate-100"></div>
                        <form action="logout.php" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                            <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-rose-700 transition hover:bg-rose-50">
                                <svg class="h-5 w-5 flex-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                                <span class="text-xs font-semibold">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <section class="content-area mx-auto w-full max-w-[1440px] px-4 py-6 sm:px-6 lg:px-9 lg:py-8">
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
                    case 'access':
                        $accessController->index();
                        break;
                    case 'profile':
                        $profileController->index();
                        break;
                    case 'activity':
                        $activityController->index();
                        break;
                    case 'qr':
                        $attendanceQrController->adminIndex();
                        break;
                    case 'home':
                    default:
                        include "home.php";
                        break;
                }
                ?>
            </section>

            <footer class="app-footer mx-auto w-full max-w-[1440px] px-4 pb-6 text-center text-[11px] text-slate-400 sm:px-6 lg:px-9">© <?= date('Y') ?> SMK Warna Dunia <span class="px-1">·</span> Sistem Absensi</footer>
        </main>
    </div>
</body>

</html>
