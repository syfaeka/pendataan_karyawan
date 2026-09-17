<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Profil Saya</h2>
        <p class="text-slate-500 text-sm mt-1">Lihat dan perbarui informasi profil Anda.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 px-6 py-8 text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center text-white text-2xl font-bold border-2 border-white/30">
                <?= strtoupper(substr($employee['nama'] ?? 'U', 0, 2)) ?>
            </div>
            <h3 class="text-lg font-bold text-white mt-3"><?= esc($employee['nama']) ?></h3>
            <p class="text-blue-200 text-sm mt-1"><?= esc($employee['profesi_keahlian'] ?? '-') ?></p>
            <span class="inline-flex items-center px-2.5 py-0.5 mt-2 rounded-full text-xs font-medium bg-white/20 text-white border border-white/20">
                <?= esc($employee['status_kepegawaian'] ?? '-') ?>
            </span>
        </div>
        <div class="px-6 py-5 space-y-3">
            <div class="flex items-center gap-3 text-sm">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span class="text-slate-600"><?= esc($employee['email'] ?? '-') ?></span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                <span class="text-slate-600"><?= esc($employee['telepon'] ?? '-') ?></span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="text-slate-600"><?= esc($employee['alamat'] ?? '-') ?></span>
            </div>
        </div>
    </div>

    <!-- Detail & Edit Form -->
    <div class="lg:col-span-2 space-y-6">

        <!-- Data Pribadi (Read-only) -->
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <div>
                    <h3 class="font-semibold text-slate-800">Data Pribadi</h3>
                    <p class="text-xs text-slate-400">Data ini hanya dapat diubah oleh Admin.</p>
                </div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php
                    $readOnlyFields = [
                        'NIK' => $employee['nik'] ?? '-',
                        'NPWP' => $employee['npwp'] ?? '-',
                        'BPJS Kesehatan' => $employee['no_bpjs_kesehatan'] ?? '-',
                        'BPJS Ketenagakerjaan' => $employee['no_bpjs_ketenagakerjaan'] ?? '-',
                        'Status Kepegawaian' => $employee['status_kepegawaian'] ?? '-',
                        'Jenis Tenaga Ahli' => $employee['jenis_tenaga_ahli'] ?? '-',
                        'Jenis Kelamin' => $employee['jenis_kelamin'] ?? '-',
                        'Tanggal Lahir' => !empty($employee['tanggal_lahir']) ? date('d M Y', strtotime($employee['tanggal_lahir'])) : '-',
                        'Tempat Lahir' => $employee['kabupaten_kota_tempat_lahir'] ?? '-',
                        'Kewarganegaraan' => $employee['kewarganegaraan'] ?? '-',
                        'Pendidikan Akhir' => $employee['pendidikan_akhir'] ?? '-',
                        'Pengalaman Kerja' => (!empty($employee['lama_pengalaman_kerja_tahun']) ? $employee['lama_pengalaman_kerja_tahun'] . ' tahun' : '-'),
                    ];
                    ?>
                    <?php foreach ($readOnlyFields as $label => $value): ?>
                    <div class="bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                        <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider"><?= $label ?></p>
                        <p class="text-sm font-medium text-slate-700 mt-0.5"><?= esc($value) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Editable Fields -->
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <div>
                    <h3 class="font-semibold text-slate-800">Edit Profil</h3>
                    <p class="text-xs text-slate-400">Anda dapat memperbarui informasi kontak dan kemampuan bahasa.</p>
                </div>
            </div>
            <form action="<?= base_url('profile/update') ?>" method="post" class="p-6">
                <?= csrf_field() ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="<?= esc($employee['email'] ?? '') ?>" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Telepon</label>
                        <input type="text" name="telepon" value="<?= esc($employee['telepon'] ?? '') ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Website</label>
                        <input type="text" name="website" value="<?= esc($employee['website'] ?? '') ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Skill</label>
                        <input type="text" name="skill" value="<?= esc($employee['skill'] ?? '') ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat</label>
                        <textarea name="alamat" rows="2"
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm resize-none"><?= esc($employee['alamat'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Provinsi</label>
                        <input type="text" name="provinsi" value="<?= esc($employee['provinsi'] ?? '') ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Kabupaten/Kota</label>
                        <input type="text" name="kabupaten_kota" value="<?= esc($employee['kabupaten_kota'] ?? '') ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                    </div>

                    <!-- Language Proficiency -->
                    <div class="sm:col-span-2">
                        <p class="text-sm font-medium text-slate-700 mb-3">Kemampuan Bahasa</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Bahasa Indonesia</label>
                                <select name="bahasa_indonesia" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                                    <?php foreach (['Baik', 'Cukup', 'Kurang'] as $level): ?>
                                    <option value="<?= $level ?>" <?= ($employee['bahasa_indonesia'] ?? '') === $level ? 'selected' : '' ?>><?= $level ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Bahasa Inggris</label>
                                <select name="bahasa_inggris" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                                    <?php foreach (['Baik', 'Cukup', 'Kurang'] as $level): ?>
                                    <option value="<?= $level ?>" <?= ($employee['bahasa_inggris'] ?? '') === $level ? 'selected' : '' ?>><?= $level ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs text-slate-500 mb-1">Bahasa Setempat</label>
                                <select name="bahasa_setempat" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm">
                                    <?php foreach (['Baik', 'Cukup', 'Kurang'] as $level): ?>
                                    <option value="<?= $level ?>" <?= ($employee['bahasa_setempat'] ?? '') === $level ? 'selected' : '' ?>><?= $level ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Pendidikan Non-Formal</label>
                        <textarea name="pendidikan_non_formal" rows="2"
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm resize-none"><?= esc($employee['pendidikan_non_formal'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-6 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 hover:shadow-blue-600/30 hover:-translate-y-0.5 active:translate-y-0 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
