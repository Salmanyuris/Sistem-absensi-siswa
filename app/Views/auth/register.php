<?php
$authPageTitle = "Daftar sebagai guru";
$authFooterText = "Akun guru aktif setelah disetujui administrator.";
$authCompactDesktop = true;
include __DIR__ . "/_shell-start.php";
?>
<div class="auth-heading mb-3 sm:mb-5">
    <p class="text-xs font-semibold tracking-[.14em] text-blue-700">AKUN GURU</p>
    <h1 class="mt-1 text-lg font-semibold tracking-tight text-slate-900 sm:mt-2 sm:text-2xl">Daftar akun guru</h1>
    <p class="mt-1 hidden text-sm leading-6 text-slate-500 sm:block">Isi data Anda. Akun aktif setelah disetujui admin.</p>
</div>

<?php if ($registerError !== "") { ?>
    <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-3 text-sm text-rose-800" role="alert">
        <?= htmlspecialchars($registerError, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php } ?>

<?php if ($schemaReady && $hasActiveAdmin === true) { ?>
<form action="register.php" method="post" class="auth-form space-y-2.5 sm:space-y-4">
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>"
    >
    <div>
        <label for="display_name" class="mb-1 block text-sm font-medium text-slate-700 sm:mb-2">Nama lengkap</label>
        <input
            id="display_name"
            name="display_name"
            type="text"
            value="<?= htmlspecialchars(request_string($_POST, "display_name"), ENT_QUOTES, "UTF-8") ?>"
            class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:py-3"
            autocomplete="name"
            minlength="2"
            maxlength="80"
            required
        >
    </div>
    <div>
        <label for="username" class="mb-1 block text-sm font-medium text-slate-700 sm:mb-2">Nama pengguna</label>
        <input
            id="username"
            name="username"
            type="text"
            value="<?= htmlspecialchars(request_string($_POST, "username"), ENT_QUOTES, "UTF-8") ?>"
            class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:py-3"
            autocomplete="username"
            autocapitalize="none"
            spellcheck="false"
            minlength="3"
            maxlength="32"
            pattern="[A-Za-z0-9._-]{3,32}"
            required
        >
        <p class="auth-helper mt-0.5 text-[10px] leading-4 text-slate-500 sm:mt-1.5 sm:text-xs">3–32 karakter: huruf, angka, titik, _ atau -.</p>
    </div>
    <div>
        <label for="password" class="mb-1 block text-sm font-medium text-slate-700 sm:mb-2">Kata sandi</label>
        <div class="relative">
            <input id="password" name="password" type="password" class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 pr-12 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:py-3" autocomplete="new-password" minlength="12" maxlength="72" required>
            <button type="button" class="absolute inset-y-0 right-2 inline-flex w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg data-password-visible class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                <svg data-password-hidden class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 2-.2 2.8-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
        </div>
        <p class="auth-helper mt-0.5 text-[10px] leading-4 text-slate-500 sm:mt-1.5 sm:text-xs">Minimal 12 karakter.</p>
    </div>
    <div>
        <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700 sm:mb-2">Ulangi kata sandi</label>
        <div class="relative">
            <input id="password_confirmation" name="password_confirmation" type="password" class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 pr-12 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:py-3" autocomplete="new-password" minlength="12" maxlength="72" required>
            <button type="button" class="absolute inset-y-0 right-2 inline-flex w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg data-password-visible class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                <svg data-password-hidden class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 2-.2 2.8-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
        </div>
    </div>
    <button type="submit" class="inline-flex min-h-10 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-800">Kirim pendaftaran</button>
</form>
<?php } ?>

<div class="mt-2.5 border-t border-slate-100 pt-2.5 text-center sm:mt-6 sm:pt-5">
    <p class="text-[13px] text-slate-500 sm:text-sm">Sudah punya akun?</p>
    <a href="login.php" class="mt-1.5 inline-flex text-sm font-semibold text-blue-700 no-underline hover:text-blue-900">Kembali ke login</a>
</div>
<?php include __DIR__ . "/_shell-end.php"; ?>
