<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="mb-6 flex items-center gap-4">
    <a href="<?= base_url('employees') ?>" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 hover:text-slate-700 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Edit Data Karyawan</h2>
        <p class="text-slate-500 text-sm mt-1">Perbarui informasi untuk: <strong><?= esc($employee['nama']) ?></strong></p>
    </div>
</div>

<!-- Validation Errors -->
<?php if (session()->getFlashdata('errors')): ?>
<div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
    <div class="flex items-center gap-2 mb-2">
        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="text-sm font-semibold text-red-700">Terdapat kesalahan pada input:</span>
    </div>
    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
            <li><?= esc($err) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Form -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <form action="<?= base_url('employees/update/' . $employee['id_employee']) ?>" method="post" class="p-6 md:p-8">
        <?= csrf_field() ?>
        
        <!-- Section 1: Informasi Pribadi -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800">Informasi Pribadi</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="no_urut" class="block text-sm font-medium text-slate-700 mb-1.5">No. Urut</label>
                    <input type="number" id="no_urut" name="no_urut" value="<?= old('no_urut', $employee['no_urut']) ?>" min="1" placeholder="Nomor urut"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="nama" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" value="<?= old('nama', $employee['nama']) ?>" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="L" <?= old('jenis_kelamin', $employee['jenis_kelamin']) == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= old('jenis_kelamin', $employee['jenis_kelamin']) == 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label for="kewarganegaraan" class="block text-sm font-medium text-slate-700 mb-1.5">Kewarganegaraan</label>
                    <input type="text" id="kewarganegaraan" name="kewarganegaraan" value="<?= old('kewarganegaraan', $employee['kewarganegaraan']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="negara_tempat_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">Negara Tempat Lahir</label>
                    <input type="text" id="negara_tempat_lahir" name="negara_tempat_lahir" value="<?= old('negara_tempat_lahir', $employee['negara_tempat_lahir']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="kabupaten_kota_tempat_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">Kabupaten/Kota Tempat Lahir</label>
                    <input type="text" id="kabupaten_kota_tempat_lahir" name="kabupaten_kota_tempat_lahir" value="<?= old('kabupaten_kota_tempat_lahir', $employee['kabupaten_kota_tempat_lahir']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= old('tanggal_lahir', $employee['tanggal_lahir']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="<?= old('email', $employee['email']) ?>" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="telepon" class="block text-sm font-medium text-slate-700 mb-1.5">No. Telepon</label>
                    <input type="text" id="telepon" name="telepon" value="<?= old('telepon', $employee['telepon']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="website" class="block text-sm font-medium text-slate-700 mb-1.5">Website</label>
                    <input type="text" id="website" name="website" value="<?= old('website', $employee['website']) ?>" placeholder="https://contoh.com"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm resize-none"><?= old('alamat', $employee['alamat']) ?></textarea>
                </div>
                <div>
                    <label for="provinsi" class="block text-sm font-medium text-slate-700 mb-1.5">Provinsi</label>
                    <input type="text" id="provinsi" name="provinsi" value="<?= old('provinsi', $employee['provinsi']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="kabupaten_kota" class="block text-sm font-medium text-slate-700 mb-1.5">Kabupaten / Kota</label>
                    <input type="text" id="kabupaten_kota" name="kabupaten_kota" value="<?= old('kabupaten_kota', $employee['kabupaten_kota']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
            </div>
        </div>

        <!-- Section 2: Identitas & Dokumen -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800">Identitas &amp; Dokumen</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="nik" class="block text-sm font-medium text-slate-700 mb-1.5">NIK / Nomor Paspor <span class="text-red-500">*</span></label>
                    <input type="text" id="nik" name="nik" value="<?= old('nik', $employee['nik']) ?>" required maxlength="30"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="npwp" class="block text-sm font-medium text-slate-700 mb-1.5">NPWP</label>
                    <input type="text" id="npwp" name="npwp" value="<?= old('npwp', $employee['npwp']) ?>" maxlength="30"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="no_bpjs_kesehatan" class="block text-sm font-medium text-slate-700 mb-1.5">No. BPJS Kesehatan</label>
                    <input type="text" id="no_bpjs_kesehatan" name="no_bpjs_kesehatan" value="<?= old('no_bpjs_kesehatan', $employee['no_bpjs_kesehatan']) ?>" maxlength="30"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="no_bpjs_ketenagakerjaan" class="block text-sm font-medium text-slate-700 mb-1.5">No. BPJS Ketenagakerjaan</label>
                    <input type="text" id="no_bpjs_ketenagakerjaan" name="no_bpjs_ketenagakerjaan" value="<?= old('no_bpjs_ketenagakerjaan', $employee['no_bpjs_ketenagakerjaan']) ?>" maxlength="30"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
            </div>
        </div>

        <!-- Section 3: Profesional & Keterampilan -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800">Profesional &amp; Keterampilan</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="profesi_keahlian" class="block text-sm font-medium text-slate-700 mb-1.5">Profesi Keahlian <span class="text-red-500">*</span></label>
                    <input type="text" id="profesi_keahlian" name="profesi_keahlian" value="<?= old('profesi_keahlian', $employee['profesi_keahlian']) ?>" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="status_kepegawaian" class="block text-sm font-medium text-slate-700 mb-1.5">Status Kepegawaian</label>
                    <select id="status_kepegawaian" name="status_kepegawaian"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Tetap" <?= old('status_kepegawaian', $employee['status_kepegawaian']) == 'Tetap' ? 'selected' : '' ?>>Tetap</option>
                        <option value="Kontrak" <?= old('status_kepegawaian', $employee['status_kepegawaian']) == 'Kontrak' ? 'selected' : '' ?>>Kontrak</option>
                        <option value="Aktif" <?= old('status_kepegawaian', $employee['status_kepegawaian']) == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="Nonaktif" <?= old('status_kepegawaian', $employee['status_kepegawaian']) == 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label for="jenis_tenaga_ahli" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Tenaga Ahli</label>
                    <input type="text" id="jenis_tenaga_ahli" name="jenis_tenaga_ahli" value="<?= old('jenis_tenaga_ahli', $employee['jenis_tenaga_ahli']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="lama_pengalaman_kerja_tahun" class="block text-sm font-medium text-slate-700 mb-1.5">Lama Pengalaman Kerja (Tahun)</label>
                    <input type="number" id="lama_pengalaman_kerja_tahun" name="lama_pengalaman_kerja_tahun" value="<?= old('lama_pengalaman_kerja_tahun', $employee['lama_pengalaman_kerja_tahun']) ?>" min="0"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div class="md:col-span-2">
                    <label for="skill" class="block text-sm font-medium text-slate-700 mb-1.5">Daftar Skill</label>
                    <textarea id="skill" name="skill" rows="2"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm resize-none"><?= old('skill', $employee['skill']) ?></textarea>
                </div>
            </div>
        </div>

        <!-- Section 4: Pendidikan & Bahasa -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800">Pendidikan &amp; Bahasa</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="pendidikan_akhir" class="block text-sm font-medium text-slate-700 mb-1.5">Pendidikan Akhir</label>
                    <select id="pendidikan_akhir" name="pendidikan_akhir"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="SMA/SMK" <?= old('pendidikan_akhir', $employee['pendidikan_akhir']) == 'SMA/SMK' ? 'selected' : '' ?>>SMA / SMK</option>
                        <option value="D3" <?= old('pendidikan_akhir', $employee['pendidikan_akhir']) == 'D3' ? 'selected' : '' ?>>Diploma III (D3)</option>
                        <option value="S1" <?= old('pendidikan_akhir', $employee['pendidikan_akhir']) == 'S1' ? 'selected' : '' ?>>Sarjana (S1)</option>
                        <option value="S2" <?= old('pendidikan_akhir', $employee['pendidikan_akhir']) == 'S2' ? 'selected' : '' ?>>Magister (S2)</option>
                        <option value="S3" <?= old('pendidikan_akhir', $employee['pendidikan_akhir']) == 'S3' ? 'selected' : '' ?>>Doktor (S3)</option>
                    </select>
                </div>
                <div>
                    <label for="pendidikan" class="block text-sm font-medium text-slate-700 mb-1.5">Pendidikan (Jurusan / Program Studi)</label>
                    <input type="text" id="pendidikan" name="pendidikan" value="<?= old('pendidikan', $employee['pendidikan']) ?>"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div class="md:col-span-2">
                    <label for="pendidikan_non_formal" class="block text-sm font-medium text-slate-700 mb-1.5">Pendidikan Non Formal</label>
                    <textarea id="pendidikan_non_formal" name="pendidikan_non_formal" rows="2"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm resize-none"><?= old('pendidikan_non_formal', $employee['pendidikan_non_formal']) ?></textarea>
                </div>
                <div>
                    <label for="bahasa_indonesia" class="block text-sm font-medium text-slate-700 mb-1.5">Bahasa Indonesia</label>
                    <select id="bahasa_indonesia" name="bahasa_indonesia"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Baik" <?= old('bahasa_indonesia', $employee['bahasa_indonesia']) == 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Cukup" <?= old('bahasa_indonesia', $employee['bahasa_indonesia']) == 'Cukup' ? 'selected' : '' ?>>Cukup</option>
                        <option value="Kurang" <?= old('bahasa_indonesia', $employee['bahasa_indonesia']) == 'Kurang' ? 'selected' : '' ?>>Kurang</option>
                    </select>
                </div>
                <div>
                    <label for="bahasa_inggris" class="block text-sm font-medium text-slate-700 mb-1.5">Bahasa Inggris</label>
                    <select id="bahasa_inggris" name="bahasa_inggris"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Baik" <?= old('bahasa_inggris', $employee['bahasa_inggris']) == 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Cukup" <?= old('bahasa_inggris', $employee['bahasa_inggris']) == 'Cukup' ? 'selected' : '' ?>>Cukup</option>
                        <option value="Kurang" <?= old('bahasa_inggris', $employee['bahasa_inggris']) == 'Kurang' ? 'selected' : '' ?>>Kurang</option>
                    </select>
                </div>
                <div>
                    <label for="bahasa_setempat" class="block text-sm font-medium text-slate-700 mb-1.5">Bahasa Setempat</label>
                    <select id="bahasa_setempat" name="bahasa_setempat"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="Baik" <?= old('bahasa_setempat', $employee['bahasa_setempat']) == 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Cukup" <?= old('bahasa_setempat', $employee['bahasa_setempat']) == 'Cukup' ? 'selected' : '' ?>>Cukup</option>
                        <option value="Kurang" <?= old('bahasa_setempat', $employee['bahasa_setempat']) == 'Kurang' ? 'selected' : '' ?>>Kurang</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
            <a href="<?= base_url('employees') ?>" class="px-5 py-2.5 rounded-xl text-slate-600 font-medium hover:bg-slate-100 transition-colors text-sm">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-6 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
