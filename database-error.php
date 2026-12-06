<div class="database-notice flex items-start gap-4 rounded-xl border border-amber-200 bg-amber-50 p-5 text-amber-950">
    <span class="database-notice-icon inline-flex h-9 w-9 flex-none items-center justify-center rounded-full bg-amber-100 text-lg font-semibold text-amber-700">!</span>
    <div>
        <h2 class="font-semibold">Database belum siap</h2>
        <p class="mt-1 text-sm text-amber-900">Data aplikasi belum bisa dimuat. Pastikan MySQL aktif dan database <strong>absensi</strong> beserta tabelnya sudah tersedia.</p>
        <?php if (isset($databaseError) && $databaseError !== '') { ?>
            <small class="mt-2 block text-xs text-amber-800">Koneksi database: <?= htmlspecialchars($databaseError, ENT_QUOTES, 'UTF-8') ?></small>
        <?php } ?>
    </div>
</div>
