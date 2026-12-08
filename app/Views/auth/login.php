<?php
$authPageTitle = "Masuk";
$authFooterText = "Akses khusus guru dan administrator · SMK Warna Dunia";
include __DIR__ . "/_shell-start.php";
?>
<div class="auth-heading mb-3 sm:mb-6">
    <p class="text-xs font-semibold tracking-[.14em] text-blue-700">SELAMAT DATANG</p>
    <h1 class="mt-1 text-lg font-semibold tracking-tight text-slate-900 sm:mt-2 sm:text-2xl">Masuk ke akun Anda</h1>
    <p class="mt-1 hidden text-sm leading-6 text-slate-500 sm:block">Gunakan akun guru atau administrator untuk melanjutkan.</p>
</div>

<?php if ($loginSuccess !== "") { ?>
    <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-3 text-sm text-emerald-800" role="status">
        <?= htmlspecialchars($loginSuccess, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php } ?>
<?php if ($loginError !== "") { ?>
    <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-3.5 py-3 text-sm text-rose-800" role="alert">
        <?= htmlspecialchars($loginError, ENT_QUOTES, "UTF-8") ?>
    </div>
<?php } ?>

<form action="login.php" method="post" class="auth-form space-y-3 sm:space-y-5">
    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>"
    >
    <div>
        <label for="username" class="mb-1.5 block text-sm font-medium text-slate-700 sm:mb-2">Nama pengguna</label>
        <input
            id="username"
            name="username"
            type="text"
            value="<?= htmlspecialchars(request_string($_POST, "username"), ENT_QUOTES, "UTF-8") ?>"
            class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:py-3"
            autocomplete="username"
            autocapitalize="none"
            spellcheck="false"
            maxlength="32"
            required
        >
    </div>
    <div>
        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700 sm:mb-2">Kata sandi</label>
        <div class="relative">
            <input
                id="password"
                name="password"
                type="password"
                class="min-h-10 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 pr-12 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100 sm:py-3"
                autocomplete="current-password"
                maxlength="72"
                required
            >
            <button type="button" class="absolute inset-y-0 right-2 inline-flex w-9 items-center justify-center rounded-md text-slate-500 hover:bg-slate-100 hover:text-slate-800" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                <svg data-password-visible class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M2.5 12s3.2-6 9.5-6 9.5 6 9.5 6-3.2 6-9.5 6-9.5-6-9.5-6Z"/>
                    <circle cx="12" cy="12" r="2.5"/>
                </svg>
                <svg data-password-hidden class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.3 0 9.5 6 9.5 6a15 15 0 0 1-3 3.6M6.2 6.3C3.8 7.8 2.5 12 2.5 12s3.2 6 9.5 6c1 0 2-.2 2.8-.5"/>
                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                </svg>
            </button>
        </div>
    </div>
    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-800 focus-visible:outline-blue-400 disabled:cursor-not-allowed disabled:opacity-60" <?= !$schemaReady || $hasAdmin !== true ? "disabled" : "" ?>>
        Masuk ke aplikasi
    </button>
</form>

<?php if ($showRegisterLink) { ?>
    <div class="mt-3 border-t border-slate-100 pt-2.5 text-center sm:mt-6 sm:pt-5">
        <p class="text-[13px] text-slate-500 sm:text-sm">Guru belum memiliki akun?</p>
        <a href="register.php" class="mt-1.5 inline-flex text-sm font-semibold text-blue-700 no-underline hover:text-blue-900">Daftar sebagai guru</a>
    </div>
<?php } elseif ($showSetupLink) { ?>
    <div class="mt-3 border-t border-slate-100 pt-2.5 text-center sm:mt-6 sm:pt-5">
        <p class="text-xs text-slate-500">Belum ada akun administrator?</p>
        <a href="setup-admin.php" class="mt-2 inline-flex text-sm font-semibold text-blue-700 no-underline hover:text-blue-900">Siapkan akun pertama</a>
    </div>
<?php } ?>
<?php include __DIR__ . "/_shell-end.php"; ?>
