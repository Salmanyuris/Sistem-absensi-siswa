<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
    <div>
        <p class="text-[10px] font-semibold tracking-[.16em] text-blue-700">PENGATURAN ADMINISTRATOR</p>
        <h2 class="mt-1 text-xl font-semibold tracking-tight text-slate-900">Manajemen akses</h2>
        <p class="mt-1 text-sm text-slate-500">Setujui pendaftaran guru dan atur status serta peran akun.</p>
    </div>
</div>

<?php if ($notice !== null) { ?>
    <div class="mb-5 rounded-lg border px-4 py-3 text-sm <?= $notice["type"] === "success" ? "border-emerald-200 bg-emerald-50 text-emerald-800" : "border-rose-200 bg-rose-50 text-rose-800" ?>" role="<?= $notice["type"] === "success" ? "status" : "alert" ?>">
        <p><?= htmlspecialchars($notice["message"], ENT_QUOTES, "UTF-8") ?></p>
        <?php if (isset($notice["temporary_password"])) { ?>
            <div class="mt-3 rounded-lg border border-emerald-200 bg-white px-3 py-3">
                <p class="text-xs font-medium text-slate-600">Kata sandi sementara untuk <?= htmlspecialchars($notice["display_name"], ENT_QUOTES, "UTF-8") ?> (hanya ditampilkan sekali):</p>
                <code class="mt-2 block select-all break-all text-base font-semibold tracking-wide text-slate-900"><?= htmlspecialchars($notice["temporary_password"], ENT_QUOTES, "UTF-8") ?></code>
                <p class="mt-2 text-xs text-slate-500">Bagikan secara pribadi. Guru wajib menggantinya saat masuk.</p>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><span class="text-xs text-slate-500">Akun aktif</span><strong class="mt-1 block text-2xl font-semibold tabular-nums text-emerald-700"><?= $counts["active"] ?></strong></div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><span class="text-xs text-slate-500">Menunggu persetujuan</span><strong class="mt-1 block text-2xl font-semibold tabular-nums text-amber-600"><?= $counts["pending"] ?></strong></div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><span class="text-xs text-slate-500">Dinonaktifkan</span><strong class="mt-1 block text-2xl font-semibold tabular-nums text-slate-700"><?= $counts["disabled"] ?></strong></div>
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><span class="text-xs text-slate-500">Ditolak</span><strong class="mt-1 block text-2xl font-semibold tabular-nums text-rose-700"><?= $counts["rejected"] ?></strong></div>
</div>

<section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
        <div>
            <h3 class="text-sm font-semibold text-slate-800">Akun pengguna</h3>
            <p class="mt-1 text-xs text-slate-500">Akun admin terakhir tidak dapat dinonaktifkan atau diturunkan perannya.</p>
        </div>
        <a href="register.php" class="inline-flex min-h-9 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 no-underline transition hover:bg-slate-50">Lihat halaman pendaftaran</a>
    </div>
    <div class="table-responsive overflow-x-auto">
        <table class="mobile-card-table w-full min-w-[820px] border-collapse text-left text-xs text-slate-600">
            <thead>
                <tr class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-500">
                    <th scope="col" class="px-5 py-3">Nama / pengguna</th>
                    <th scope="col" class="px-4 py-3">Peran</th>
                    <th scope="col" class="px-4 py-3">Status</th>
                    <th scope="col" class="px-5 py-3 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (count($users) === 0) { ?>
                    <tr class="mobile-empty-row"><td colspan="4" class="px-5 py-10 text-center text-sm text-slate-500">Belum ada akun pengguna.</td></tr>
                <?php } ?>
                <?php foreach ($users as $user) { ?>
                    <?php
                    $isCurrentUser = (int) $user["id"] === (int) $currentUserId;
                    $statusLabels = array("pending" => "Menunggu", "active" => "Aktif", "disabled" => "Nonaktif", "rejected" => "Ditolak");
                    $statusClasses = array("pending" => "bg-amber-50 text-amber-700", "active" => "bg-emerald-50 text-emerald-700", "disabled" => "bg-slate-100 text-slate-600", "rejected" => "bg-rose-50 text-rose-700");
                    ?>
                    <tr class="align-top hover:bg-slate-50/70">
                        <td data-label="Nama / pengguna" class="px-5 py-4">
                            <strong class="block font-semibold text-slate-800"><?= htmlspecialchars($user["display_name"], ENT_QUOTES, "UTF-8") ?><?= $isCurrentUser ? " (Anda)" : "" ?></strong>
                            <span class="mt-1 block text-slate-500">@<?= htmlspecialchars($user["username"], ENT_QUOTES, "UTF-8") ?></span>
                        </td>
                        <td data-label="Peran" class="px-4 py-4"><?= $user["role"] === "admin" ? "Superadmin" : "Guru" ?></td>
                        <td data-label="Status" class="px-4 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold <?= $statusClasses[$user["status"]] ?>"><?= $statusLabels[$user["status"]] ?></span></td>
                        <td data-label="Tindakan" class="px-5 py-3">
                            <?php if ($user["status"] === "pending") { ?>
                                <div class="flex justify-end gap-2">
                                    <form action="index.php?page=access" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user["id"] ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button class="inline-flex min-h-8 items-center rounded-md bg-emerald-700 px-3 text-[11px] font-semibold text-white hover:bg-emerald-800" type="submit">Setujui</button>
                                    </form>
                                    <form action="index.php?page=access" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user["id"] ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button class="inline-flex min-h-8 items-center rounded-md border border-rose-200 bg-white px-3 text-[11px] font-semibold text-rose-700 hover:bg-rose-50" type="submit">Tolak</button>
                                    </form>
                                </div>
                            <?php } elseif ($user["status"] === "active" && !$isCurrentUser) { ?>
                                <div class="flex flex-wrap justify-end gap-2">
                                    <form action="index.php?page=access" method="post" class="flex items-center gap-1.5">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user["id"] ?>">
                                        <input type="hidden" name="action" value="change_role">
                                        <label class="sr-only" for="role-<?= (int) $user["id"] ?>">Peran <?= htmlspecialchars($user["display_name"], ENT_QUOTES, "UTF-8") ?></label>
                                        <select id="role-<?= (int) $user["id"] ?>" name="role" class="min-h-8 rounded-md border border-slate-200 bg-white px-2 text-[11px] text-slate-700">
                                            <option value="teacher" <?= $user["role"] === "teacher" ? "selected" : "" ?>>Guru</option>
                                            <option value="admin" <?= $user["role"] === "admin" ? "selected" : "" ?>>Superadmin</option>
                                        </select>
                                        <button class="inline-flex min-h-8 items-center rounded-md border border-slate-200 bg-white px-2.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-50" type="submit">Simpan</button>
                                    </form>
                                    <form action="index.php?page=access" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user["id"] ?>">
                                        <input type="hidden" name="action" value="reset_password">
                                        <button class="inline-flex min-h-8 items-center rounded-md border border-blue-200 bg-blue-50 px-2.5 text-[11px] font-semibold text-blue-700 hover:bg-blue-100" type="submit">Reset sandi</button>
                                    </form>
                                    <form action="index.php?page=access" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user["id"] ?>">
                                        <input type="hidden" name="action" value="deactivate">
                                        <button class="inline-flex min-h-8 items-center rounded-md border border-rose-200 bg-white px-2.5 text-[11px] font-semibold text-rose-700 hover:bg-rose-50" type="submit">Nonaktifkan</button>
                                    </form>
                                </div>
                            <?php } elseif (in_array($user["status"], array("disabled", "rejected"), true) && !$isCurrentUser) { ?>
                                <div class="flex justify-end">
                                    <form action="index.php?page=access" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, "UTF-8") ?>">
                                        <input type="hidden" name="user_id" value="<?= (int) $user["id"] ?>">
                                        <input type="hidden" name="action" value="activate">
                                        <button class="inline-flex min-h-8 items-center rounded-md border border-emerald-200 bg-white px-3 text-[11px] font-semibold text-emerald-700 hover:bg-emerald-50" type="submit">Aktifkan</button>
                                    </form>
                                </div>
                            <?php } else { ?>
                                <p class="text-right text-[11px] text-slate-400"><?= $isCurrentUser ? "Akun Anda" : "—" ?></p>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>
