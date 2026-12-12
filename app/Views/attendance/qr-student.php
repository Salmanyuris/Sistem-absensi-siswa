<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Absensi siswa | RuangKelas</title>
    <link rel="icon" type="image/png" href="assets/images/logo-biru.png">
    <link rel="stylesheet" href="assets/css/tailwind.css">
</head>
<body class="min-h-screen bg-slate-50 px-3 py-5 font-sans text-slate-800 antialiased sm:px-6 sm:py-8">
    <main class="mx-auto flex min-h-[calc(100svh-2.5rem)] w-full max-w-md items-center justify-center sm:min-h-[calc(100svh-4rem)]">
        <section class="w-full rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <a href="login.php" class="mb-5 flex items-center gap-2 text-slate-800 no-underline">
                <img src="assets/images/logo-biru.png" alt="" width="40" height="31" class="h-8 w-10 object-contain">
                <span>
                    <strong class="block text-sm font-semibold">RuangKelas</strong>
                    <small class="text-xs text-slate-500">Absensi siswa</small>
                </span>
            </a>

            <div class="mb-5">
                <p class="text-[10px] font-semibold tracking-[.16em] text-blue-700">ABSENSI MANDIRI</p>
                <h1 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Check-in / check-out</h1>
                <p class="mt-1 text-sm leading-6 text-slate-500"><?= htmlspecialchars(date("l, d F Y"), ENT_QUOTES, "UTF-8") ?></p>
            </div>

            <?php if ($notice !== null) { ?>
                <div class="mb-5 rounded-lg border px-3 py-3 text-sm leading-6 <?= !empty($notice["success"]) ? "border-emerald-200 bg-emerald-50 text-emerald-800" : "border-amber-200 bg-amber-50 text-amber-900" ?>" role="<?= !empty($notice["success"]) ? "status" : "alert" ?>">
                    <strong class="block font-semibold"><?= !empty($notice["success"]) ? "Absensi tercatat" : "Perlu diperiksa" ?></strong>
                    <span><?= htmlspecialchars($notice["message"], ENT_QUOTES, "UTF-8") ?></span>
                    <?php if (!empty($notice["success"])) { ?>
                        <span class="mt-1 block text-xs">
                            <?= htmlspecialchars($notice["name"], ENT_QUOTES, "UTF-8") ?>
                            <?php if (isset($notice["class"]) && $notice["class"] !== "") { ?>
                                · Kelas <?= htmlspecialchars($notice["class"], ENT_QUOTES, "UTF-8") ?>
                            <?php } ?>
                            · <?= htmlspecialchars($notice["time"], ENT_QUOTES, "UTF-8") ?>
                            <?php if (isset($notice["status"])) { ?>
                                · <?= htmlspecialchars($notice["status"], ENT_QUOTES, "UTF-8") ?>
                            <?php } ?>
                        </span>
                    <?php } ?>
                </div>
            <?php } ?>

            <?php if ($tokenIsValid && ($notice === null || empty($notice["success"]))) { ?>
                <form action="absen-mandiri.php" method="post" class="space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES, "UTF-8") ?>">
                    <div>
                        <label for="student-nis" class="mb-1.5 block text-xs font-medium text-slate-700">NIS</label>
                        <input
                            id="student-nis"
                            name="nis"
                            type="text"
                            inputmode="numeric"
                            autocomplete="username"
                            pattern="[0-9]+"
                            maxlength="10"
                            class="w-full rounded-lg border border-slate-300 px-3 py-3 text-base text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            placeholder="Masukkan NIS"
                            required
                        >
                    </div>
                    <div>
                        <label for="student-pin" class="mb-1.5 block text-xs font-medium text-slate-700">PIN absensi</label>
                        <input
                            id="student-pin"
                            name="pin"
                            type="password"
                            inputmode="numeric"
                            autocomplete="current-password"
                            pattern="[0-9]{6}"
                            minlength="6"
                            maxlength="6"
                            class="w-full rounded-lg border border-slate-300 px-3 py-3 text-base tracking-[.3em] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            placeholder="6 digit"
                            required
                        >
                        <p class="mt-1.5 text-[11px] leading-5 text-slate-500">PIN diberikan oleh guru. Jangan bagikan kepada orang lain.</p>
                    </div>
                    <div class="grid grid-cols-1 gap-2 pt-1 sm:grid-cols-2">
                        <button type="submit" name="action" value="checkin" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">Check-in</button>
                        <button type="submit" name="action" value="checkout" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Check-out</button>
                    </div>
                </form>
            <?php } elseif (!$tokenIsValid && $notice === null) { ?>
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-3 text-sm leading-6 text-amber-900" role="status">QR ini tidak aktif. Minta guru menampilkan QR terbaru, lalu pindai kembali.</p>
            <?php } elseif ($tokenIsValid && $notice !== null && !empty($notice["success"])) { ?>
                <p class="text-center text-xs leading-5 text-slate-500">Untuk mencatat tindakan berikutnya, pindai QR aktif lagi.</p>
            <?php } ?>

            <p class="mt-6 border-t border-slate-100 pt-4 text-center text-[11px] leading-5 text-slate-400">Data absensi tersimpan langsung ke sistem sekolah.</p>
        </section>
    </main>
</body>
</html>
