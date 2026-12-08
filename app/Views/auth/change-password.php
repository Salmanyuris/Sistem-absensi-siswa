<?php
$authPageTitle = "Ubah kata sandi";
$authFooterText = $isForcedChange ? "Kata sandi sementara harus diganti sebelum menggunakan aplikasi." : "Jaga kerahasiaan kata sandi akun Anda.";
include __DIR__ . "/_shell-start.php";
?>
<div class="mb-6">
    <p class="text-xs font-semibold tracking-[.14em] text-blue-700"><?= $isForcedChange ? "LANGKAH WAJIB" : "KEAMANAN AKUN" ?></p>
    <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Ubah kata sandi</h1>
    <p class="mt-2 text-sm leading-6 text-slate-500"><?= $isForcedChange ? "Administrator memberikan kata sandi sementara. Buat kata sandi pribadi untuk melanjutkan." : "Masukkan kata sandi saat ini, lalu buat kata sandi baru." ?></p>
</div>

<?php if ($changeError !== "") { ?>
    <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-3 text-sm text-rose-800" role="alert">
        <?= htmlspecialchars($changeError, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php } ?>

<form action="change-password.php" method="post" class="space-y-4">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
    <div>
        <label for="current_password" class="mb-2 block text-sm font-medium text-slate-700">Kata sandi saat ini</label>
        <div class="relative">
            <input id="current_password" name="current_password" type="password" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 pr-12 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="current-password" maxlength="72" required>
            <button type="button" class="absolute inset-y-0 right-2 inline-flex w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" data-password-toggle aria-controls="current_password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg data-password-visible class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                <svg data-password-hidden class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 2-.2 2.8-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
        </div>
    </div>
    <div>
        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Kata sandi baru</label>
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
        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Ulangi kata sandi baru</label>
        <div class="relative">
            <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-3 pr-12 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="new-password" minlength="12" maxlength="72" required>
            <button type="button" class="absolute inset-y-0 right-2 inline-flex w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg data-password-visible class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                <svg data-password-hidden class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 2-.2 2.8-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
        </div>
    </div>
    <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-800">Simpan kata sandi baru</button>
</form>

<?php if (!$isForcedChange) { ?>
    <div class="mt-6 border-t border-slate-100 pt-5 text-center">
        <a href="index.php?page=dashboard" class="inline-flex text-sm font-semibold text-blue-700 no-underline hover:text-blue-900">Kembali ke aplikasi</a>
    </div>
<?php } ?>
<?php include __DIR__ . "/_shell-end.php"; ?>
