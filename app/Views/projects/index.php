<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Data Proyek</h2>
        <p class="text-slate-500 text-sm mt-1">Kelola seluruh kontrak proyek yang sedang berjalan.</p>
    </div>
    <a href="<?= base_url('projects/create') ?>" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 hover:shadow-blue-600/30 hover:-translate-y-0.5 active:translate-y-0 text-sm shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Proyek
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100">
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">#</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Proyek</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Klien</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Durasi</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Progres</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($projects)): ?>
                    <tr>
                        <td colspan="6" class="py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                </div>
                                <p class="text-slate-500 font-medium">Belum ada data proyek</p>
                                <p class="text-sm text-slate-400 mt-1">Klik tombol "Tambah Proyek" untuk menambahkan data.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($projects as $i => $proj): ?>
                    <?php $projectProgress = $progressMap[$proj['id_project']] ?? 0; ?>
                    <tr class="hover:bg-slate-50/70 transition-colors group">
                        <td class="py-3.5 px-6 text-sm text-slate-400"><?= $i + 1 ?></td>
                        <td class="py-3.5 px-6">
                            <div>
                                <p class="text-sm font-medium text-slate-700"><?= esc($proj['nama_project']) ?></p>
                                <p class="text-xs text-slate-400"><?= esc($proj['kategori_pekerjaan'] ?? 'Belum dikategorikan') ?></p>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-sm text-slate-600"><?= esc($proj['client'] ?? '-') ?></td>
                        <td class="py-3.5 px-6 text-sm text-slate-600">
                            <?php if ($proj['durasi_mulai'] && $proj['durasi_akhir']): ?>
                                <span class="text-xs"><?= date('d M Y', strtotime($proj['durasi_mulai'])) ?></span><br>
                                <span class="text-xs text-slate-400">s/d <?= date('d M Y', strtotime($proj['durasi_akhir'])) ?></span>
                                <span class="text-xs text-slate-500 block mt-1"><?= $proj['durasi'] ?> hari</span>
                            <?php else: ?>
                                <span class="text-xs text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-2 bg-slate-100 rounded-full max-w-[80px]">
                                    <div class="h-full rounded-full <?= ($projectProgress >= 100) ? 'bg-emerald-500' : 'bg-blue-500' ?>" style="width: <?= min($projectProgress, 100) ?>%"></div>
                                </div>
                                <span class="text-xs font-medium text-slate-600"><?= rtrim(rtrim(number_format($projectProgress, 2, '.', ''), '0'), '.') ?>%</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-6 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <a href="<?= base_url('projects/edit/' . $proj['id_project']) ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit
                                </a>
                                <form action="<?= base_url('projects/delete/' . $proj['id_project']) ?>" method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus proyek ini?');">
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
