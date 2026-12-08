<?php
$authPageTitle = "Siapkan akun administrator";
$authFooterText = "Setup pertama hanya tersedia dari komputer server.";
include __DIR__ . "/_shell-start.php";
?>
<?php if ($setupComplete) { ?>
    <div class="mb-5 inline-flex h-11 w-11 items-center justify-center rounded-full bg-emerald-100 text-lg font-semibold text-emerald-700" aria-hidden="true">✓</div>
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Setup sudah selesai</h1>
    <p class="mt-2 text-sm leading-6 text-slate-600">Akun administrator sudah dibuat. Halaman setup dikunci dan tidak dapat digunakan kembali.</p>
    <a href="login.php" class="mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-3 text-sm font-semibold text-white no-underline transition hover:bg-blue-800">Lanjut ke login</a>
<?php } else { ?>
    <div class="mb-6">
        <p class="text-xs font-semibold tracking-[.14em] text-blue-700">SETUP SATU KALI</p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Buat akun administrator</h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">Akun ini dapat menyetujui pendaftaran guru dan mengelola akses aplikasi.</p>
    </div>

    <?php if ($setupError !== "") { ?>
        <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-3 text-sm text-rose-800" role="alert">
            <?= htmlspecialchars($setupError, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php } ?>

    <?php if ($setupAllowed && $schemaReady && $hasAdmin === false) { ?>
        <form action="setup-admin.php" method="post" class="space-y-4">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
            <div>
                <label for="display_name" class="mb-2 block text-sm font-medium text-slate-700">Nama lengkap</label>
                <input id="display_name" name="display_name" type="text" value="<?= htmlspecialchars(request_string($_POST, "display_name"), ENT_QUOTES, "UTF-8") ?>" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="name" minlength="2" maxlength="80" required>
            </div>
            <div>
                <label for="username" class="mb-2 block text-sm font-medium text-slate-700">Nama pengguna</label>
                <input id="username" name="username" type="text" value="<?= htmlspecialchars(request_string($_POST, "username"), ENT_QUOTES, "UTF-8") ?>" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="username" autocapitalize="none" spellcheck="false" minlength="3" maxlength="32" pattern="[A-Za-z0-9._-]{3,32}" required>
                <p class="mt-1.5 text-xs text-slate-500">3–32 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.</p>
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Kata sandi</label>
                <div class="relative">
                    <input id="password" name="password" type="password" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 pr-12 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="new-password" minlength="12" maxlength="72" required>
                    <button type="button" class="absolute inset-y-0 right-2 inline-flex w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg data-password-visible class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                        <svg data-password-hidden class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 2-.2 2.8-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                    </button>
                </div>
                <p class="mt-1.5 text-xs text-slate-500">Gunakan 12–72 byte dan jangan gunakan sandi dari layanan lain.</p>
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Ulangi kata sandi</label>
                <div class="relative">
                    <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 pr-12 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="new-password" minlength="12" maxlength="72" required>
                    <button type="button" class="absolute inset-y-0 right-2 inline-flex w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <svg data-password-visible class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                        <svg data-password-hidden class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 2-.2 2.8-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-800">Buat akun administrator</button>
        </form>
    <?php } ?>
<?php } ?>

<div class="mt-6 border-t border-slate-100 pt-5 text-center">
    <a href="login.php" class="inline-flex text-sm font-semibold text-blue-700 no-underline hover:text-blue-900">Kembali ke login</a>
</div>
<?php include __DIR__ . "/_shell-end.php"; ?>
