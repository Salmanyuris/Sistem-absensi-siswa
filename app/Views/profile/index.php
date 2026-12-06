<div class="mx-auto max-w-5xl">
    <div class="mb-6">
        <p class="text-xs font-semibold tracking-[.14em] text-blue-700">AKUN ANDA</p>
        <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl">Pengaturan profil</h2>
        <p class="mt-1 text-sm text-slate-500">Perbarui informasi yang ditampilkan di aplikasi.</p>
    </div>

    <?php if ($notice !== null) { ?>
        <div class="mb-5 rounded-xl border <?= $notice["type"] === "success" ? "border-emerald-200 bg-emerald-50 text-emerald-800" : "border-rose-200 bg-rose-50 text-rose-800" ?> px-4 py-3 text-sm" role="<?= $notice["type"] === "success" ? "status" : "alert" ?>">
            <?= htmlspecialchars($notice["message"], ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php } ?>

    <div class="grid gap-5 lg:grid-cols-[minmax(0,1.5fr)_minmax(16rem,.8fr)]">
        <form action="index.php?page=profile" method="post" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">

            <div class="mb-6 flex items-center gap-4">
                <div class="inline-flex h-20 w-20 flex-none items-center justify-center overflow-hidden rounded-full bg-blue-50 text-2xl font-semibold text-blue-700" aria-label="Foto profil saat ini">
                    <?php if ($profilePhotoUrl !== "") { ?>
                        <img src="<?= htmlspecialchars($profilePhotoUrl, ENT_QUOTES, "UTF-8") ?>" alt="Foto profil <?= htmlspecialchars($currentUser["display_name"], ENT_QUOTES, "UTF-8") ?>" class="h-full w-full object-cover">
                    <?php } else { ?>
                        <?= htmlspecialchars(preg_match('/^./us', $currentUser["display_name"], $avatarMatch) ? $avatarMatch[0] : "U", ENT_QUOTES, "UTF-8") ?>
                    <?php } ?>
                </div>
                <div class="min-w-0">
                    <h3 class="font-semibold text-slate-900">Foto profil</h3>
                    <p class="mt-1 text-xs leading-5 text-slate-500">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    <label for="profile_photo" class="mt-2 inline-flex min-h-9 cursor-pointer items-center rounded-lg border border-slate-300 px-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                        Pilih foto
                    </label>
                    <input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                    <p id="profile-photo-filename" class="mt-1 max-w-full break-all text-[11px] text-slate-500" aria-live="polite">Belum ada foto baru dipilih.</p>
                </div>
            </div>

            <?php if ($profilePhotoUrl !== "") { ?>
                <label class="mb-5 flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_photo" value="1" class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-600">
                    Hapus foto profil saat ini
                </label>
            <?php } ?>

            <div class="space-y-4">
                <div>
                    <label for="display_name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama lengkap</label>
                    <input id="display_name" name="display_name" type="text" value="<?= htmlspecialchars($currentUser["display_name"], ENT_QUOTES, "UTF-8") ?>" class="min-h-11 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="name" minlength="2" maxlength="80" required>
                </div>
                <div>
                    <label for="job_title" class="mb-1.5 block text-sm font-medium text-slate-700">Jabatan di sekolah <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="job_title" name="job_title" type="text" value="<?= htmlspecialchars(isset($currentUser["job_title"]) ? $currentUser["job_title"] : "", ENT_QUOTES, "UTF-8") ?>" class="min-h-11 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100" autocomplete="organization-title" maxlength="80" placeholder="Contoh: Wali Kelas VII A">
                </div>
            </div>

            <button type="submit" class="mt-6 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-800 sm:w-auto">
                Simpan perubahan
            </button>
        </form>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <h3 class="font-semibold text-slate-900">Informasi akun</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-slate-500">Nama pengguna</dt>
                        <dd class="mt-0.5 break-all font-medium text-slate-800"><?= htmlspecialchars($currentUser["username"], ENT_QUOTES, "UTF-8") ?></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-slate-500">Jenis akun</dt>
                        <dd class="mt-0.5 font-medium text-slate-800"><?= htmlspecialchars($roleLabel, ENT_QUOTES, "UTF-8") ?></dd>
                    </div>
                </dl>
                <p class="mt-4 border-t border-slate-100 pt-3 text-xs leading-5 text-slate-500">Jenis akun dikelola administrator dan tidak dapat diubah dari pengaturan profil.</p>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <h3 class="font-semibold text-slate-900">Keamanan akun</h3>
                <p class="mt-1 text-sm leading-5 text-slate-500">Gunakan kata sandi yang kuat dan berbeda dari akun lainnya.</p>
                <a href="change-password.php" class="mt-4 inline-flex min-h-10 w-full items-center justify-center rounded-lg border border-slate-300 px-3 text-sm font-semibold text-slate-700 no-underline transition hover:bg-slate-50">
                    Ubah kata sandi
                </a>
            </section>
        </aside>
    </div>
</div>
