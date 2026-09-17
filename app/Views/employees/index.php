<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Data Karyawan</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola seluruh data pekerja ahli dan staf.</p>
    </div>
    <a href="<?= base_url('employees/create') ?>" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 hover:shadow-blue-600/30 hover:-translate-y-0.5 active:translate-y-0 text-sm shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Karyawan
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100">
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">#</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Karyawan</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Profesi / Keahlian</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="6" class="py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <p class="text-slate-500 font-medium">Belum ada data karyawan</p>
                                <p class="text-sm text-slate-400 mt-1">Klik tombol "Tambah Karyawan" untuk menambahkan data.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $i => $emp): ?>
                    <tr class="hover:bg-slate-50/70 transition-colors group">
                        <td class="py-3.5 px-6 text-sm text-slate-400"><?= $i + 1 ?></td>
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold shrink-0">
                                    <?= strtoupper(substr($emp['nama'], 0, 2)) ?>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-700"><?= esc($emp['nama']) ?></p>
                                    <p class="text-xs text-slate-400">NIK: <?= esc($emp['nik'] ?? '-') ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-sm text-slate-600"><?= esc($emp['profesi_keahlian'] ?? '-') ?></td>
                        <td class="py-3.5 px-6 text-sm text-slate-600"><?= esc($emp['email'] ?? '-') ?></td>
                        <td class="py-3.5 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium <?= ($emp['status_kepegawaian'] ?? '') === 'Nonaktif' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' ?>">
                                <?= esc($emp['status_kepegawaian'] ?? 'Aktif') ?>
                            </span>
                        </td>
                        <td class="py-3.5 px-6 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <a href="<?= base_url('employees/edit/' . $emp['id_employee']) ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit
                                </a>
                                <form action="<?= base_url('employees/delete/' . $emp['id_employee']) ?>" method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus data karyawan ini? Akun login yang terhubung juga akan terhapus.');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
