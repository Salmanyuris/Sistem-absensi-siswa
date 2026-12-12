<div class="page-intro mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h2 class="text-xl font-semibold tracking-tight text-slate-800">Absensi dengan QR</h2>
        <p class="mt-1 text-sm text-slate-500">Tampilkan QR yang diperbarui otomatis agar siswa dapat check-in dan check-out dari HP.</p>
    </div>
</div>

<?php if ($notice !== null) { ?>
    <div class="mb-5 rounded-lg border px-4 py-3 text-sm <?= $notice["type"] === "success" ? "border-emerald-200 bg-emerald-50 text-emerald-800" : "border-rose-200 bg-rose-50 text-rose-800" ?>" role="<?= $notice["type"] === "success" ? "status" : "alert" ?>">
        <?= htmlspecialchars($notice["message"], ENT_QUOTES, "UTF-8") ?>
    </div>
<?php } ?>

<div class="qr-workspace grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1.1fr)_minmax(280px,.9fr)]">
    <section
        class="panel qr-display-panel rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6"
        data-qr-session-endpoint="qr-session.php"
        data-qr-image-endpoint="qr-image.php"
        data-csrf-token="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>"
        data-token-lifetime="<?= AttendanceQr::TOKEN_LIFETIME_SECONDS ?>"
    >
        <div class="panel-heading mb-4">
            <h3 class="text-sm font-semibold text-slate-800">QR check-in dan check-out</h3>
            <p class="mt-1 text-xs leading-5 text-slate-500">Siswa memindai dengan kamera HP, lalu memasukkan NIS dan PIN pribadi. QR berlaku singkat dan berganti otomatis.</p>
        </div>

        <?php if (!$canGenerateQr) { ?>
            <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-3 text-xs leading-5 text-amber-800" role="status">
                Administrator perlu menyimpan alamat aplikasi untuk HP terlebih dahulu sebelum QR dapat dibuat.
            </div>
        <?php } ?>

        <div class="qr-preview mx-auto flex min-h-64 max-w-sm flex-col items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4 text-center">
            <img id="attendance-qr-image" class="hidden h-56 w-56 max-w-full rounded-lg bg-white p-2" alt="QR code absensi yang sedang aktif">
            <div id="attendance-qr-placeholder" class="max-w-xs text-sm text-slate-500">
                QR akan tampil di sini setelah sesi absensi dibuat.
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
            <p id="attendance-qr-status" class="min-h-5 text-xs text-slate-500" role="status" aria-live="polite">
                <?= $canGenerateQr ? "Siap membuat QR absensi." : "Simpan alamat aplikasi terlebih dahulu." ?>
            </p>
            <button
                id="attendance-qr-refresh"
                type="button"
                class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50"
                <?= $canGenerateQr ? "" : "disabled" ?>
            >Buat QR sekarang</button>
        </div>
        <div class="mt-3 border-t border-slate-100 pt-3">
            <p class="text-xs text-slate-500">Berlaku: <strong id="attendance-qr-countdown" class="font-semibold tabular-nums text-slate-700">—</strong></p>
            <a id="attendance-qr-link" class="mt-2 hidden break-all text-xs text-blue-700 underline" href="#" target="_blank" rel="noopener noreferrer">Buka halaman absensi HP</a>
        </div>
    </section>

    <div class="grid gap-5">
        <section class="panel rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h3 class="text-sm font-semibold text-slate-800">Aturan absensi</h3>
            <?php if ($settings["late_cutoff"] !== "") { ?>
                <p class="mt-2 text-sm text-slate-600">Check-in mulai pukul <strong><?= htmlspecialchars($settings["late_cutoff"], ENT_QUOTES, "UTF-8") ?></strong> akan tercatat sebagai <strong class="text-amber-700">Terlambat</strong>.</p>
            <?php } else { ?>
                <p class="mt-2 text-sm leading-6 text-amber-800">Batas terlambat belum diatur. Check-in QR sementara akan tercatat sebagai Hadir.</p>
            <?php } ?>
            <p class="mt-3 text-xs leading-5 text-slate-500">Check-in dan check-out masuk ke tanggal absensi yang sama. Check-in duplikat tidak akan menggantikan check-out.</p>
        </section>

        <?php if ($isAdmin) { ?>
            <section class="panel rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h3 class="text-sm font-semibold text-slate-800">Pengaturan QR</h3>
                <p class="mt-1 text-xs leading-5 text-slate-500">Atur alamat yang dapat dibuka HP dan waktu batas keterlambatan.</p>
                <form action="index.php?page=qr" method="post" class="mt-4 space-y-4">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                    <div>
                        <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="site-base-url">Alamat aplikasi untuk HP</label>
                        <input
                            id="site-base-url"
                            name="site_base_url"
                            type="url"
                            value="<?= htmlspecialchars($siteBaseUrl, ENT_QUOTES, "UTF-8") ?>"
                            class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                            placeholder="https://sekolah.example/absen"
                            maxlength="255"
                            required
                        >
                        <p class="mt-1.5 text-[11px] leading-5 text-slate-500">Di jaringan lokal, gunakan IP komputer yang dapat dijangkau HP (contoh: http://192.168.1.10/absen_siswa). Gunakan HTTPS untuk akses melalui internet.</p>
                    </div>
                    <div>
                        <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="late-cutoff">Batas mulai terlambat</label>
                        <input
                            id="late-cutoff"
                            name="late_cutoff"
                            type="time"
                            value="<?= htmlspecialchars($settings["late_cutoff"], ENT_QUOTES, "UTF-8") ?>"
                            class="form-control w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >
                        <p class="mt-1.5 text-[11px] leading-5 text-slate-500">Kosongkan untuk menonaktifkan penentuan Terlambat otomatis dari QR.</p>
                    </div>
                    <button type="submit" class="btn inline-flex min-h-10 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800">Simpan pengaturan</button>
                </form>
            </section>
        <?php } ?>
    </div>
</div>
