<?php
$authPageTitle = isset($authPageTitle) ? $authPageTitle : "Akun";
$authFooterText = isset($authFooterText) ? $authFooterText : "Portal administrasi sekolah · SMK Warna Dunia";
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
    <link rel="stylesheet" href="assets/css/tailwind.css">
    <script src="assets/js/password-toggle.js" defer></script>
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
    <main class="mx-auto grid min-h-screen w-full max-w-7xl grid-cols-1 p-4 sm:p-6 lg:grid-cols-[1.05fr_.95fr] lg:items-center lg:gap-8 lg:p-10">
        <section class="relative hidden min-h-[680px] overflow-hidden rounded-3xl bg-blue-800 p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-14" aria-label="Informasi aplikasi">
            <div class="absolute right-[-4rem] top-[-4rem] h-64 w-64 rounded-full border-[36px] border-blue-700/70" aria-hidden="true"></div>
            <div class="absolute bottom-28 right-14 h-28 w-28 rotate-12 rounded-3xl bg-blue-700" aria-hidden="true"></div>
            <div class="relative z-10 flex items-center gap-3">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-blue-800 shadow-sm" aria-hidden="true">
                    <svg class="h-7 w-7" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4">
                        <path d="M24 14c-4-4-10-5-16-3v20c6-2 12-1 16 3M24 14c4-4 10-5 16-3v20c-6-2-12-1-16 3M24 15v19m-7-10 4 4 9-10" />
                    </svg>
                </span>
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

        <section class="mx-auto flex w-full max-w-md flex-col justify-center py-8 lg:max-w-[440px] lg:px-5">
            <a href="login.php" class="mb-6 flex items-center gap-3 text-slate-800 no-underline lg:hidden">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-blue-800 text-white" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4">
                        <path d="M24 14c-4-4-10-5-16-3v20c6-2 12-1 16 3M24 14c4-4 10-5 16-3v20c-6-2-12-1-16 3M24 15v19m-7-10 4 4 9-10" />
                    </svg>
                </span>
                <span><strong class="block text-sm font-semibold">RuangKelas</strong><small class="text-xs text-slate-500">Portal administrasi sekolah</small></span>
            </a>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
