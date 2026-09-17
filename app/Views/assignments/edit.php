<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="mb-6 flex items-center gap-4">
    <a href="<?= base_url('assignments') ?>" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 hover:text-slate-700 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Edit Alokasi Pekerja</h2>
        <p class="text-slate-500 text-sm mt-1">Ubah detail penugasan tenaga ahli pada proyek.</p>
    </div>
</div>

<!-- Validation Errors -->
<?php if (session()->getFlashdata('errors')): ?>
<div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 max-w-3xl">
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

<!-- Current Workload Info -->
<div class="mb-6 bg-amber-50 border border-amber-200 rounded-xl p-4 max-w-3xl">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        <div>
            <?php $currentLoad = $employeeLoads[$assignment['employee_id']] ?? ['total_workload' => 0, 'active_projects' => 0]; ?>
            <p class="text-sm font-medium text-amber-800">Beban project ini: <span class="text-lg font-bold"><?= $assignment['workload'] ?>%</span></p>
            <p class="text-xs text-amber-600 mt-0.5">Total beban pekerja saat ini: <?= $currentLoad['total_workload'] ?>% dari <?= $currentLoad['active_projects'] ?> project aktif. Nilai akan diperbarui setelah menyimpan perubahan.</p>
        </div>
    </div>
</div>

<!-- Form -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden max-w-3xl">
    <form action="<?= base_url('assignments/update/' . $assignment['id_assignment']) ?>" method="post" class="p-6 md:p-8">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="employee_id" class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Karyawan <span class="text-red-500">*</span></label>
                <select id="employee_id" name="employee_id" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                    <option value="">-- Pilih Karyawan --</option>
                    <?php foreach ($employees as $emp): ?>
                        <option value="<?= $emp['id_employee'] ?>" <?= old('employee_id', $assignment['employee_id']) == $emp['id_employee'] ? 'selected' : '' ?>>
                            <?= esc($emp['nama']) ?> (<?= esc($emp['profesi_keahlian']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="project_id" class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Proyek <span class="text-red-500">*</span></label>
                <select id="project_id" name="project_id" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                    <option value="">-- Pilih Proyek --</option>
                    <?php foreach ($projects as $proj): ?>
                        <option value="<?= $proj['id_project'] ?>" <?= old('project_id', $assignment['project_id']) == $proj['id_project'] ? 'selected' : '' ?>>
                            <?= esc($proj['nama_project']) ?> - <?= esc($proj['client']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="tanggal_assign" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Mulai Penugasan <span class="text-red-500">*</span></label>
                <input type="date" id="tanggal_assign" name="tanggal_assign" value="<?= old('tanggal_assign', $assignment['tanggal_assign']) ?>" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
            </div>

            <div>
                <label for="tanggal_deadline" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Deadline <span class="text-red-500">*</span></label>
                <input type="date" id="tanggal_deadline" name="tanggal_deadline" value="<?= old('tanggal_deadline', $assignment['tanggal_deadline']) ?>" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                <p class="text-xs text-slate-400 mt-1">Deadline penugasan pekerja pada proyek ini.</p>
            </div>

            <div>
                <label for="status_assignment" class="block text-sm font-medium text-slate-700 mb-1.5">Status Penugasan <span class="text-red-500">*</span></label>
                <select id="status_assignment" name="status_assignment" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                    <option value="aktif" <?= old('status_assignment', $assignment['status_assignment']) == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="selesai" <?= old('status_assignment', $assignment['status_assignment']) == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    <option value="batal" <?= old('status_assignment', $assignment['status_assignment']) == 'batal' ? 'selected' : '' ?>>Batal</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-6 mt-8 border-t border-slate-100">
            <a href="<?= base_url('assignments') ?>" class="px-5 py-2.5 rounded-xl text-slate-600 font-medium hover:bg-slate-100 transition-colors text-sm">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-6 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?= $this->endSection() ?>
