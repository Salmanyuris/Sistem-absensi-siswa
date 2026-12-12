<section class="panel edit-card inline-form-card mx-auto w-full max-w-2xl rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
    <div class="mb-6">
        <h1 class="text-xl font-semibold tracking-tight text-slate-800">Tambah siswa</h1>
        <p class="edit-subtitle mt-1 text-sm text-slate-500">Masukkan informasi dasar siswa baru.</p>
    </div>
    <form action="proses-tambah.php" method="post" class="space-y-4">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8") ?>">
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nis">NIS</label>
            <input id="nis" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nis" placeholder="Masukkan NIS" required>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="nama">Nama siswa</label>
            <input id="nama" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="kelas">Kelas</label>
            <input id="kelas" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="kelas" maxlength="30" placeholder="Contoh: XI RPL 1" required>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="attendance_pin">PIN absensi (opsional)</label>
            <input id="attendance_pin" type="password" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm tracking-[.25em] text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="attendance_pin" inputmode="numeric" pattern="[0-9]{6}" minlength="6" maxlength="6" autocomplete="new-password" placeholder="6 digit">
            <p class="mt-1 text-[11px] leading-5 text-slate-500">Buat PIN lalu bagikan secara pribadi kepada siswa.</p>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="alamat">Alamat</label>
            <input id="alamat" type="text" class="form-control w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="alamat" placeholder="Masukkan alamat" required>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="jenis_kelamin">Jenis kelamin</label>
            <select id="jenis_kelamin" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="jenis_kelamin" required>
                <option value="">Pilih jenis kelamin</option>
                <option value="pria">Pria</option>
                <option value="wanita">Wanita</option>
            </select>
        </div>
        <div>
            <label class="form-label mb-1.5 block text-xs font-medium text-slate-700" for="agama">Agama</label>
            <select id="agama" class="form-select w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" name="agama" required>
                <option value="">Pilih agama</option>
                <option value="islam">Islam</option>
                <option value="kristen">Kristen</option>
                <option value="budha">Budha</option>
                <option value="katholik">Katholik</option>
            </select>
        </div>
        <div class="edit-actions flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="index.php?page=data" class="btn btn-light inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-medium text-slate-600 no-underline transition hover:bg-slate-50">Batal</a>
            <button type="submit" class="btn inline-flex min-h-10 items-center justify-center rounded-lg bg-blue-700 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-800" name="simpan" value="simpan">Simpan siswa</button>
        </div>
    </form>
</section>
