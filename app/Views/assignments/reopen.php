<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex items-center gap-4">
    <a href="<?= base_url('assignments') ?>" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">←</a>
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Buka Kembali Penugasan</h2>
        <p class="text-slate-500 text-sm mt-1">Aktifkan kembali tugas yang sebelumnya telah diselesaikan.</p>
    </div>
</div>

<div class="max-w-2xl bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="p-6 bg-amber-50 border-b border-amber-100">
        <p class="font-semibold text-amber-800"><?= esc($employee['nama'] ?? '-') ?> · <?= esc($project['nama_project'] ?? '-') ?></p>
        <p class="text-sm text-amber-700 mt-1">Riwayat laporan selesai tetap disimpan. Catatan di bawah menjadi progres terbaru setelah tugas dibuka kembali.</p>
    </div>
    <form action="<?= base_url('assignments/reopen/' . $assignment['id_assignment']) ?>" method="post" class="p-6 space-y-5">
        <?= csrf_field() ?>
        <div>
            <label for="persentase" class="block text-sm font-medium text-slate-700 mb-1.5">Progres setelah dibuka kembali <span class="text-red-500">*</span></label>
            <div class="relative">
                <input id="persentase" type="number" name="persentase" value="<?= old('persentase') ?>" min="0" max="99" required class="w-full px-4 py-2.5 pr-10 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm">
                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">%</span>
            </div>
        </div>
        <div>
            <label for="alasan" class="block text-sm font-medium text-slate-700 mb-1.5">Alasan dibuka kembali <span class="text-red-500">*</span></label>
            <textarea id="alasan" name="alasan" rows="4" required maxlength="1000" placeholder="Jelaskan pekerjaan yang masih perlu dilengkapi..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm resize-none"><?= old('alasan') ?></textarea>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="<?= base_url('assignments') ?>" class="px-5 py-2.5 rounded-xl text-slate-600 font-medium hover:bg-slate-100 text-sm">Batal</a>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-medium text-sm">Buka Kembali Tugas</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
