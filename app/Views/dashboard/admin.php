<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Kendala Alert Banner -->
<?php if (!empty($kendalaList)): ?>
<div class="mb-6 bg-red-50 rounded-2xl border border-red-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-red-100 flex items-center gap-2">
        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
        <h3 class="font-semibold text-red-800">Perhatian! <?= count($kendalaList) ?> tugas mengalami kendala</h3>
    </div>
    <div class="divide-y divide-red-100">
        <?php foreach ($kendalaList as $kendala): ?>
        <div class="px-6 py-3 flex items-center justify-between gap-4 hover:bg-red-100/30 transition-colors">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-red-800"><?= esc($kendala['employee_name']) ?></span>
                    <span class="text-xs text-red-400">•</span>
                    <span class="text-sm text-red-700"><?= esc($kendala['nama_project']) ?></span>
                </div>
                <p class="text-xs text-red-600 mt-0.5 truncate"><?= esc($kendala['komentar_kendala'] ?? 'Kendala tanpa keterangan') ?></p>
            </div>
            <form action="<?= base_url('dashboard/kendala/' . $kendala['id_progress'] . '/selesai') ?>" method="post" class="flex items-center gap-2 shrink-0">
                <?= csrf_field() ?>
                <input type="text" name="catatan_penanganan" required maxlength="1000" placeholder="Catatan penanganan"
                    class="w-44 px-3 py-1.5 text-xs rounded-lg border border-red-200 bg-white focus:ring-2 focus:ring-red-500/20 focus:border-red-500 outline-none">
                <button type="submit" class="px-3 py-1.5 text-xs font-medium rounded-lg bg-red-600 hover:bg-red-700 text-white transition-colors">Tandai Selesai</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
    <!-- Total Karyawan -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-blue-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Total Karyawan</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $totalEmployees ?></h3>
                <p class="text-xs text-slate-400 mt-1">Tenaga ahli terdaftar</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
        </div>
    </div>
    
    <!-- Total Proyek Aktif -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-emerald-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Proyek Aktif</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $activeProjects ?></h3>
                <p class="text-xs text-slate-400 mt-1">Dari <?= $totalProjects ?> total proyek</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
        </div>
    </div>
    
    <!-- Klien Aktif -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-indigo-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Klien Aktif</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $totalClients ?></h3>
                <p class="text-xs text-slate-400 mt-1">Instansi / perusahaan</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>
    </div>
    
    <!-- Utilitas -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-amber-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Utilitas</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $utilization ?>%</h3>
                <p class="text-xs text-slate-400 mt-1">Karyawan ter-alokasi</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 group-hover:bg-amber-100 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
            </div>
        </div>
    </div>
</div>

<!-- Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Employee Workload Tracking (wide) -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-slate-800">Tracking Beban Kerja Karyawan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Penugasan aktif terbaru</p>
            </div>
            <a href="<?= base_url('assignments') ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs text-slate-500 font-medium">
                        <th class="text-left py-3 px-6">#</th>
                        <th class="text-left py-3 px-6">Karyawan</th>
                        <th class="text-left py-3 px-6">Proyek</th>
                        <th class="text-left py-3 px-6">Beban Project</th>
                        <th class="text-left py-3 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if (empty($activeAssignments)): ?>
                        <tr><td colspan="5" class="text-center py-10 text-sm text-slate-400">Belum ada penugasan aktif.</td></tr>
                    <?php else: ?>
                        <?php foreach ($activeAssignments as $i => $asgn): ?>
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3 px-6 text-sm text-slate-400"><?= $i + 1 ?></td>
                            <td class="py-3 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold shrink-0">
                                        <?= strtoupper(substr($asgn['employee_name'], 0, 2)) ?>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-slate-700"><?= esc($asgn['employee_name']) ?></p>
                                        <p class="text-xs text-slate-400"><?= esc($asgn['profesi_keahlian'] ?? '-') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-6 text-sm text-slate-600"><?= esc($asgn['nama_project']) ?></td>
                            <td class="py-3 px-6">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 h-2 bg-slate-100 rounded-full max-w-[80px]">
                                        <div class="h-full rounded-full <?= $asgn['workload'] >= 40 ? 'bg-red-500' : ($asgn['workload'] >= 30 ? 'bg-amber-500' : 'bg-emerald-500') ?>" style="width: <?= min($asgn['workload'], 100) ?>%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-slate-600"><?= $asgn['workload'] ?>%</span>
                                </div>
                            </td>
                            <td class="py-3 px-6">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right sidebar: Recent Projects -->
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-slate-800">Proyek Terbaru</h3>
                <p class="text-xs text-slate-400 mt-0.5">5 proyek terakhir</p>
            </div>
            <a href="<?= base_url('projects') ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat</a>
        </div>
        <div class="divide-y divide-slate-50">
            <?php if (empty($recentProjects)): ?>
                <div class="p-6 text-center text-sm text-slate-400">Belum ada proyek.</div>
            <?php else: ?>
                <?php foreach ($recentProjects as $proj): ?>
                <div class="px-6 py-4 hover:bg-slate-50/70 transition-colors">
                    <div class="flex items-start gap-3">
                        <div class="w-2 h-2 rounded-full mt-1.5 shrink-0 <?= ($proj['calculated_progress'] >= 100) ? 'bg-emerald-500' : (($proj['calculated_progress'] > 0) ? 'bg-blue-500' : 'bg-slate-300') ?>"></div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-slate-700 truncate"><?= esc($proj['nama_project']) ?></p>
                            <p class="text-xs text-slate-400 truncate"><?= esc($proj['client'] ?? 'Belum ada klien') ?></p>
                            <div class="mt-2 flex items-center gap-2">
                                <div class="flex-1 h-1.5 bg-slate-100 rounded-full">
                                    <div class="h-full rounded-full bg-blue-500" style="width: <?= min($proj['calculated_progress'], 100) ?>%"></div>
                                </div>
                                <span class="text-[11px] font-medium text-slate-500"><?= rtrim(rtrim(number_format($proj['calculated_progress'], 2, '.', ''), '0'), '.') ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
    <a href="<?= base_url('employees/create') ?>" class="group bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:border-blue-200 transition-all duration-300 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Tambah Karyawan</p>
            <p class="text-xs text-slate-400">Daftarkan tenaga ahli baru</p>
        </div>
    </a>
    <a href="<?= base_url('projects/create') ?>" class="group bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:border-emerald-200 transition-all duration-300 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Buat Proyek Baru</p>
            <p class="text-xs text-slate-400">Tambahkan kontrak proyek</p>
        </div>
    </a>
    <a href="<?= base_url('assignments') ?>" class="group bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:border-indigo-200 transition-all duration-300 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Alokasi Pekerja</p>
            <p class="text-xs text-slate-400">Atur penugasan proyek</p>
        </div>
    </a>
</div>

<?= $this->endSection() ?>
