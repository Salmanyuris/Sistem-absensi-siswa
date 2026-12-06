<?php
$authPageTitle = isset($authPageTitle) ? $authPageTitle : "Akun";
$authFooterText = isset($authFooterText) ? $authFooterText : "Portal administrasi sekolah · SMK Warna Dunia";
$authCompactDesktop = isset($authCompactDesktop) && $authCompactDesktop === true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= htmlspecialchars($authPageTitle, ENT_QUOTES, "UTF-8") ?> | RuangKelas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/images/logo-biru.png">
    <link rel="icon" type="image/png" href="assets/images/logo-putih.png" media="(prefers-color-scheme: dark)">
    <link rel="stylesheet" href="assets/css/tailwind.css">
    <script src="assets/js/anime.min.js" defer></script>
    <script src="assets/js/password-toggle.js" defer></script>
    <script src="assets/js/auth-transition.js" defer></script>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
    <main class="auth-page <?= $authCompactDesktop ? "auth-page-register" : "" ?> relative isolate mx-auto grid min-h-screen w-full max-w-7xl grid-cols-1 px-3 py-1 sm:p-6 lg:grid-cols-[1.05fr_.95fr] lg:items-center lg:gap-8 lg:p-10">
        <div class="auth-background-art pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
            <span class="auth-accent-ring"></span>
            <span class="auth-accent-square"></span>
            <span class="auth-accent-dot"></span>
            <span class="auth-accent-outline"></span>
        </div>
        <section class="auth-visual-panel relative z-10 hidden min-h-[680px] overflow-hidden rounded-3xl bg-blue-800 p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-14" aria-label="Informasi aplikasi">
            <div class="absolute right-[-4rem] top-[-4rem] h-64 w-64 rounded-full border-[36px] border-blue-700/70" aria-hidden="true"></div>
            <div class="absolute bottom-28 right-14 h-28 w-28 rotate-12 rounded-3xl bg-blue-700" aria-hidden="true"></div>
            <div class="auth-desktop-brand relative z-10 flex items-center gap-3">
                <img src="assets/images/logo-putih.png" alt="" width="58" height="46" class="h-[46px] w-[58px] flex-none object-contain" aria-hidden="true">
                <span>
                    <strong class="block text-base font-semibold tracking-tight">RuangKelas</strong>
                    <small class="mt-0.5 block text-xs text-blue-100">Portal administrasi sekolah</small>
                </span>
            </div>
            <div class="relative z-10 max-w-lg">
                <p class="mb-4 text-xs font-semibold tracking-[.18em] text-blue-200">SMK WARNA DUNIA</p>
                <h1 class="text-4xl font-semibold leading-tight tracking-tight xl:text-5xl">Kelola kehadiran dengan lebih mudah.</h1>
                <p class="mt-5 max-w-md text-sm leading-6 text-blue-100">Satu tempat untuk mencatat absensi, melihat perkembangan kehadiran, dan mengelola informasi siswa.</p>
                <div class="mt-10 flex items-center gap-3">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-700 text-sm font-semibold">01</span>
                    <span class="text-xs leading-5 text-blue-100">Data tersusun rapi.<br>Informasi mudah ditemukan.</span>
                </div>
            </div>
            <p class="relative z-10 text-xs text-blue-200">Sistem Absensi Siswa <span class="px-1">·</span> <?= date("Y") ?></p>
        </section>

        <section class="auth-panel relative z-10 mx-auto flex w-full max-w-md flex-col justify-center py-1 sm:py-8 lg:max-w-[440px] lg:px-5">
            <a href="login.php" class="auth-brand mb-2 flex items-center gap-2 text-slate-800 no-underline sm:mb-6 sm:gap-3 lg:hidden">
                <img src="assets/images/logo-hitam.png" alt="" width="40" height="31" class="h-8 w-10 flex-none object-contain" aria-hidden="true">
                <span><strong class="block text-sm font-semibold">RuangKelas</strong><small class="text-xs text-slate-500">Portal administrasi sekolah</small></span>
            </a>
            <div class="auth-card rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-8">
