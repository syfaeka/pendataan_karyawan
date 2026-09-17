<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="mb-6 flex items-center gap-4">
    <a href="<?= base_url('assignments') ?>" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 hover:text-slate-700 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Tambah Alokasi Pekerja</h2>
        <p class="text-slate-500 text-sm mt-1">Tugaskan tenaga ahli ke proyek yang sedang berjalan.</p>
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

<!-- Info Banner -->
<div class="mb-6 bg-blue-50 border border-blue-200 rounded-xl p-4 max-w-3xl">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-blue-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div>
            <p class="text-sm font-medium text-blue-800">Beban kerja dihitung otomatis</p>
            <p class="text-xs text-blue-600 mt-0.5">Setiap project aktif menambah beban pekerja. Deadline yang makin dekat membuat beban project lebih tinggi, sehingga admin bisa melihat risiko overload.</p>
        </div>
    </div>
</div>

<!-- Form -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden max-w-3xl">
    <form action="<?= base_url('assignments/store') ?>" method="post" class="p-6 md:p-8">
        <?= csrf_field() ?>

        <?php
            $oldRows = old('assignments');
            if (empty($oldRows)) {
                $oldRows = [[
                    'project_id' => '',
                    'tanggal_assign' => date('Y-m-d'),
                    'tanggal_deadline' => '',
                    'status_assignment' => 'aktif',
                ]];
            }
        ?>

        <div class="mb-6">
            <label for="employee_id" class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Karyawan <span class="text-red-500">*</span></label>
            <select id="employee_id" name="employee_id" required
                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-slate-50/50 focus:bg-white text-sm">
                <option value="">-- Pilih Karyawan --</option>
                <?php foreach ($employees as $emp): ?>
                    <?php
                        $load = $employeeLoads[$emp['id_employee']] ?? ['total_workload' => 0, 'active_projects' => 0];
                        $loadInfo = $load['active_projects'] . ' project aktif, ' . $load['total_workload'] . '% beban';
                    ?>
                    <option value="<?= $emp['id_employee'] ?>" <?= old('employee_id') == $emp['id_employee'] ? 'selected' : '' ?>>
                        <?= esc($emp['nama']) ?> (<?= esc($emp['profesi_keahlian']) ?>) - <?= esc($loadInfo) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-semibold text-slate-800">Project yang Dialokasikan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Tambahkan lebih dari satu project untuk pekerja yang sama bila diperlukan.</p>
            </div>
            <button type="button" id="add-assignment-row" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium py-2 px-3 rounded-xl transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Project
            </button>
        </div>

        <div id="assignment-rows" class="space-y-4">
            <?php foreach ($oldRows as $idx => $row): ?>
                <div class="assignment-row border border-slate-100 rounded-xl p-4 bg-slate-50/50">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-sm font-semibold text-slate-700">Project <span class="row-number"><?= $idx + 1 ?></span></p>
                        <button type="button" class="remove-assignment-row text-xs font-medium text-red-600 hover:text-red-800 <?= count($oldRows) === 1 ? 'hidden' : '' ?>">Hapus</button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Proyek <span class="text-red-500">*</span></label>
                            <select name="assignments[<?= $idx ?>][project_id]" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
                                <option value="">-- Pilih Proyek --</option>
                                <?php foreach ($projects as $proj): ?>
                                    <option value="<?= $proj['id_project'] ?>" <?= ($row['project_id'] ?? '') == $proj['id_project'] ? 'selected' : '' ?>>
                                        <?= esc($proj['nama_project']) ?> - <?= esc($proj['client']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                            <input type="date" name="assignments[<?= $idx ?>][tanggal_assign]" value="<?= esc($row['tanggal_assign'] ?? date('Y-m-d')) ?>" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Deadline <span class="text-red-500">*</span></label>
                            <input type="date" name="assignments[<?= $idx ?>][tanggal_deadline]" value="<?= esc($row['tanggal_deadline'] ?? '') ?>" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                            <select name="assignments[<?= $idx ?>][status_assignment]" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
                                <option value="aktif" <?= ($row['status_assignment'] ?? 'aktif') == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                <option value="selesai" <?= ($row['status_assignment'] ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="batal" <?= ($row['status_assignment'] ?? '') == 'batal' ? 'selected' : '' ?>>Batal</option>
                            </select>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="flex items-center justify-end gap-3 pt-6 mt-8 border-t border-slate-100">
            <a href="<?= base_url('assignments') ?>" class="px-5 py-2.5 rounded-xl text-slate-600 font-medium hover:bg-slate-100 transition-colors text-sm">Batal</a>
            <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-6 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Simpan Penugasan
            </button>
        </div>
    </form>
</div>

<template id="assignment-row-template">
    <div class="assignment-row border border-slate-100 rounded-xl p-4 bg-slate-50/50">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-semibold text-slate-700">Project <span class="row-number"></span></p>
            <button type="button" class="remove-assignment-row text-xs font-medium text-red-600 hover:text-red-800">Hapus</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Proyek <span class="text-red-500">*</span></label>
                <select data-name="assignments[__INDEX__][project_id]" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
                    <option value="">-- Pilih Proyek --</option>
                    <?php foreach ($projects as $proj): ?>
                        <option value="<?= $proj['id_project'] ?>"><?= esc($proj['nama_project']) ?> - <?= esc($proj['client']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" data-name="assignments[__INDEX__][tanggal_assign]" value="<?= date('Y-m-d') ?>" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deadline <span class="text-red-500">*</span></label>
                <input type="date" data-name="assignments[__INDEX__][tanggal_deadline]" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                <select data-name="assignments[__INDEX__][status_assignment]" required
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 bg-white text-sm">
                    <option value="aktif">Aktif</option>
                    <option value="selesai">Selesai</option>
                    <option value="batal">Batal</option>
                </select>
            </div>
        </div>
    </div>
</template>

<script>
(() => {
    const rows = document.getElementById('assignment-rows');
    const addButton = document.getElementById('add-assignment-row');
    const template = document.getElementById('assignment-row-template');

    function refreshRows() {
        rows.querySelectorAll('.assignment-row').forEach((row, index) => {
            row.querySelector('.row-number').textContent = index + 1;
            row.querySelectorAll('[name]').forEach((input) => {
                input.name = input.name.replace(/assignments\[\d+\]/, `assignments[${index}]`);
            });
            const removeButton = row.querySelector('.remove-assignment-row');
            removeButton.classList.toggle('hidden', rows.children.length === 1);
        });
    }

    addButton.addEventListener('click', () => {
        const index = rows.children.length;
        const fragment = template.content.cloneNode(true);
        fragment.querySelectorAll('[data-name]').forEach((input) => {
            input.name = input.dataset.name.replace('__INDEX__', index);
            input.removeAttribute('data-name');
        });
        rows.appendChild(fragment);
        refreshRows();
    });

    rows.addEventListener('click', (event) => {
        if (!event.target.classList.contains('remove-assignment-row')) {
            return;
        }

        if (rows.children.length > 1) {
            event.target.closest('.assignment-row').remove();
            refreshRows();
        }
    });

    refreshRows();
})();
</script>

<?= $this->endSection() ?>
