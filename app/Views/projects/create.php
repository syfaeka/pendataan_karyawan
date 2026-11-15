<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="mb-6 flex items-center gap-4">
    <a href="<?= base_url('projects') ?>" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 hover:text-slate-700 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Tambah Data Proyek</h2>
        <p class="text-slate-500 text-sm mt-1">Lengkapi informasi kontrak proyek baru.</p>
    </div>
</div>

<!-- Form -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <form action="<?= base_url('projects/store') ?>" method="post" class="p-6 md:p-8">
        <?= csrf_field() ?>

        <!-- Section: Info Proyek -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800">Informasi Proyek</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="nama_project" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Proyek <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_project" name="nama_project" value="<?= old('nama_project') ?>" required placeholder="Contoh: Pembangunan Sistem Informasi XYZ"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="client" class="block text-sm font-medium text-slate-700 mb-1.5">Klien <span class="text-red-500">*</span></label>
                    <input type="text" id="client" name="client" value="<?= old('client') ?>" required placeholder="Nama perusahaan / instansi"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="nomor_kontrak" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor Kontrak</label>
                    <input type="text" id="nomor_kontrak" name="nomor_kontrak" value="<?= old('nomor_kontrak') ?>" placeholder="SPK/001/2026"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="nilai_kontrak" class="block text-sm font-medium text-slate-700 mb-1.5">Nilai Kontrak (Rp)</label>
                    <input type="number" id="nilai_kontrak" name="nilai_kontrak" value="<?= old('nilai_kontrak') ?>" min="0" step="0.01" placeholder="0"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="kategori_pekerjaan" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Pekerjaan</label>
                    <input type="text" id="kategori_pekerjaan" name="kategori_pekerjaan" value="<?= old('kategori_pekerjaan') ?>" placeholder="Contoh: Pengembangan Software"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
            </div>
        </div>

        <!-- Section: Durasi -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800">Durasi & Jadwal</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="durasi_mulai" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Mulai</label>
                    <input type="date" id="durasi_mulai" name="durasi_mulai" value="<?= old('durasi_mulai') ?>" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="durasi_akhir" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Selesai</label>
                    <input type="date" id="durasi_akhir" name="durasi_akhir" value="<?= old('durasi_akhir') ?>" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                </div>
                <div>
                    <label for="durasi" class="block text-sm font-medium text-slate-700 mb-1.5">Durasi (Hari)</label>
                    <input type="number" id="durasi" value="<?= old('durasi') ?>" min="1" placeholder="Terhitung otomatis" readonly
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-slate-500 cursor-not-allowed text-sm">
                    <p class="text-xs text-slate-400 mt-1">Dihitung inklusif: tanggal yang sama = 1 hari.</p>
                </div>
            </div>
        </div>

        <!-- Section: Uraian -->
        <div class="mb-8">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-base font-semibold text-slate-800">Uraian Pekerjaan</h3>
            </div>
            <div class="grid grid-cols-1 gap-5">
                <div>
                    <label for="uraian_pekerjaan" class="block text-sm font-medium text-slate-700 mb-1.5">Uraian Pekerjaan</label>
                    <textarea id="uraian_pekerjaan" name="uraian_pekerjaan" rows="3" placeholder="Deskripsi pekerjaan yang dilakukan..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm resize-none"><?= old('uraian_pekerjaan') ?></textarea>
                </div>
                <div>
                    <label for="ruang_lingkup_pekerjaan" class="block text-sm font-medium text-slate-700 mb-1.5">Ruang Lingkup Pekerjaan</label>
                    <textarea id="ruang_lingkup_pekerjaan" name="ruang_lingkup_pekerjaan" rows="3" placeholder="Scope dan batasan pekerjaan..."
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm resize-none"><?= old('ruang_lingkup_pekerjaan') ?></textarea>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
            <a href="<?= base_url('projects') ?>" class="px-5 py-2.5 rounded-xl text-slate-600 font-medium hover:bg-slate-100 transition-colors text-sm">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-6 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Simpan Data
            </button>
        </div>
    </form>
</div>

<script>
    (() => {
        const start = document.getElementById('durasi_mulai');
        const end = document.getElementById('durasi_akhir');
        const duration = document.getElementById('durasi');
        const updateDuration = () => {
            if (!start.value || !end.value) return duration.value = '';
            const startDate = new Date(`${start.value}T00:00:00`);
            const endDate = new Date(`${end.value}T00:00:00`);
            const days = Math.round((endDate - startDate) / 86400000) + 1;
            duration.value = days >= 1 ? days : '';
        };
        start.addEventListener('change', updateDuration);
        end.addEventListener('change', updateDuration);
        updateDuration();
    })();
</script>

<?= $this->endSection() ?>
