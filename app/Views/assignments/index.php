<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Alokasi Pekerja</h2>
        <p class="text-slate-500 text-sm mt-1">Atur pemerataan project agar beban kerja pekerja tetap masuk akal.</p>
    </div>
    <a href="<?= base_url('assignments/create') ?>" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-5 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 hover:shadow-blue-600/30 hover:-translate-y-0.5 active:translate-y-0 text-sm shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Alokasi
    </a>
</div>

<!-- Search & Filter Bar -->
<div class="bg-white rounded-2xl border border-slate-100 p-4 mb-4">
    <form method="get" action="<?= base_url('assignments') ?>" class="flex flex-col lg:flex-row gap-3">
        <!-- Search -->
        <div class="relative flex-1">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input type="text" name="search" value="<?= esc($searchKeyword) ?>" placeholder="Cari nama karyawan, proyek, atau client..."
                class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-slate-50/50 focus:bg-white">
        </div>

        <!-- Filter by Project -->
        <div class="min-w-[220px]">
            <select name="project" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-slate-50/50 focus:bg-white">
                <option value="">Semua Proyek</option>
                <?php foreach ($allProjects as $proj): ?>
                    <option value="<?= $proj['id_project'] ?>" <?= $filterProject == $proj['id_project'] ? 'selected' : '' ?>>
                        <?= esc($proj['nama_project']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Filter by Status -->
        <div class="min-w-[160px]">
            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm bg-slate-50/50 focus:bg-white">
                <option value="">Semua Status</option>
                <option value="aktif" <?= $filterStatus === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="selesai" <?= $filterStatus === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                <option value="batal" <?= $filterStatus === 'batal' ? 'selected' : '' ?>>Batal</option>
            </select>
        </div>

        <!-- Buttons -->
        <div class="flex gap-2 shrink-0">
            <button type="submit" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium py-2.5 px-4 rounded-xl transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Filter
            </button>
            <?php if (!empty($searchKeyword) || !empty($filterProject) || !empty($filterStatus)): ?>
            <a href="<?= base_url('assignments') ?>" class="inline-flex items-center gap-2 bg-red-50 hover:bg-red-100 text-red-600 font-medium py-2.5 px-4 rounded-xl transition-colors text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                Reset
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Active Filter Badges -->
<?php if (!empty($searchKeyword) || !empty($filterProject) || !empty($filterStatus)): ?>
<div class="flex flex-wrap items-center gap-2 mb-4">
    <span class="text-xs text-slate-500 font-medium">Filter aktif:</span>
    <?php if (!empty($searchKeyword)): ?>
    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        "<?= esc($searchKeyword) ?>"
    </span>
    <?php endif; ?>
    <?php if (!empty($filterProject)):
        $selectedProject = array_filter($allProjects, fn($p) => $p['id_project'] == $filterProject);
        $selectedProjectName = !empty($selectedProject) ? esc(reset($selectedProject)['nama_project']) : 'Unknown';
    ?>
    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-purple-50 text-purple-700 border border-purple-200">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
        <?= $selectedProjectName ?>
    </span>
    <?php endif; ?>
    <?php if (!empty($filterStatus)): ?>
    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
        <?= ucfirst(esc($filterStatus)) ?>
    </span>
    <?php endif; ?>
    <span class="text-xs text-slate-400 ml-1">(<?= count($assignments) ?> hasil)</span>
</div>
<?php endif; ?>

<!-- Project Members Panel (shown when filtering by project) -->
<?php if (!empty($filterProject) && isset($projectMembers[$filterProject])): ?>
<div class="bg-purple-50/50 rounded-2xl border border-purple-100 p-4 mb-4">
    <div class="flex items-center gap-2 mb-3">
        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <h3 class="text-sm font-semibold text-purple-800">Tim yang Mengerjakan Proyek Ini</h3>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-purple-100 text-purple-700"><?= count($projectMembers[$filterProject]) ?> orang</span>
    </div>
    <div class="flex flex-wrap gap-2">
        <?php foreach ($projectMembers[$filterProject] as $member): ?>
        <div class="inline-flex items-center gap-2 bg-white rounded-lg px-3 py-2 border border-purple-100 shadow-sm">
            <div class="w-7 h-7 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center text-xs font-bold shrink-0">
                <?= strtoupper(substr($member['nama'], 0, 2)) ?>
            </div>
            <div>
                <p class="text-sm font-medium text-slate-700"><?= esc($member['nama']) ?></p>
                <?php if (!empty($member['keahlian'])): ?>
                <p class="text-[10px] text-slate-400"><?= esc($member['keahlian']) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Project Summary Cards (when no filter is active) -->
<?php if (empty($filterProject) && !empty($projectMembers)): ?>
<div class="mb-4">
    <button type="button" id="toggle-project-summary" class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-slate-800 transition-colors mb-3">
        <svg class="w-4 h-4 transition-transform duration-200" id="toggle-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        Lihat Ringkasan Tim per Proyek
    </button>
    <div id="project-summary-panel" class="hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3">
            <?php foreach ($allProjects as $proj):
                $members = $projectMembers[$proj['id_project']] ?? [];
                if (empty($members)) continue;
            ?>
            <div class="bg-white rounded-xl border border-slate-100 p-4 hover:shadow-sm transition-shadow">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-slate-800 truncate"><?= esc($proj['nama_project']) ?></h4>
                        <p class="text-[11px] text-slate-400"><?= esc($proj['client']) ?></p>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-blue-50 text-blue-700 border border-blue-200 shrink-0 ml-2">
                        <?= count($members) ?> orang
                    </span>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <?php foreach ($members as $member): ?>
                    <div class="inline-flex items-center gap-1 bg-slate-50 rounded-md px-2 py-1 text-[11px] text-slate-600">
                        <div class="w-5 h-5 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-[9px] font-bold shrink-0">
                            <?= strtoupper(substr($member['nama'], 0, 1)) ?>
                        </div>
                        <?= esc($member['nama']) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <a href="<?= base_url('assignments?project=' . $proj['id_project'] . '&status=aktif') ?>" class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:text-blue-800 font-medium mt-2 transition-colors">
                    Lihat detail
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-100">
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">#</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Proyek</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Beban</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Progress</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="py-3.5 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($assignments)): ?>
                    <tr>
                        <td colspan="8" class="py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                </div>
                                <?php if (!empty($searchKeyword) || !empty($filterProject) || !empty($filterStatus)): ?>
                                    <p class="text-slate-500 font-medium">Tidak ada data yang cocok</p>
                                    <p class="text-sm text-slate-400 mt-1">Coba ubah kata kunci pencarian atau filter.</p>
                                    <a href="<?= base_url('assignments') ?>" class="mt-3 inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-800 font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Reset semua filter
                                    </a>
                                <?php else: ?>
                                    <p class="text-slate-500 font-medium">Belum ada data alokasi</p>
                                    <p class="text-sm text-slate-400 mt-1">Klik tombol "Tambah Alokasi" untuk menugaskan pekerja.</p>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($assignments as $i => $asgn): ?>
                    <?php
                        $load = $employeeLoads[$asgn['employee_id']] ?? [
                            'active_projects' => 0,
                            'total_workload' => 0,
                            'status' => [
                                'label' => 'Aman',
                                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'bar' => 'bg-emerald-500',
                            ],
                        ];

                        // Calculate deadline proximity for visual indicator
                        $deadlineClass = '';
                        $deadlineLabel = '';
                        $sisaHari = null;
                        if (!empty($asgn['tanggal_deadline']) && $asgn['status_assignment'] === 'aktif') {
                            $today = new \DateTime(date('Y-m-d'));
                            $deadline = new \DateTime($asgn['tanggal_deadline']);
                            $diff = (int) $today->diff($deadline)->format('%r%a');
                            $sisaHari = $diff;

                            if ($diff <= 0) {
                                $deadlineClass = 'bg-red-50 text-red-700 border-red-200';
                                $deadlineLabel = 'Lewat';
                            } elseif ($diff <= 7) {
                                $deadlineClass = 'bg-red-50 text-red-600 border-red-200';
                                $deadlineLabel = $diff . ' hari lagi';
                            } elseif ($diff <= 14) {
                                $deadlineClass = 'bg-amber-50 text-amber-700 border-amber-200';
                                $deadlineLabel = $diff . ' hari lagi';
                            } else {
                                $deadlineClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                $deadlineLabel = $diff . ' hari lagi';
                            }
                        }

                        // Latest progress data
                        $progress = $latestProgress[$asgn['id_assignment']] ?? null;
                        $progressPct = $progress ? (int) $progress['persentase'] : null;
                        $progressStatus = $progress ? $progress['status_progress'] : null;
                        $isKendala = ($progressStatus === 'kendala');
                    ?>
                    <tr class="hover:bg-slate-50/70 transition-colors group <?= $isKendala ? 'bg-red-50/30' : '' ?>">
                        <td class="py-3.5 px-6 text-sm text-slate-400"><?= $i + 1 ?></td>
                        <td class="py-3.5 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-xs font-bold shrink-0">
                                    <?= strtoupper(substr($asgn['employee_name'], 0, 2)) ?>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-700"><?= esc($asgn['employee_name']) ?></p>
                                    <p class="text-xs text-slate-400"><?= $load['active_projects'] ?> project aktif</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-6">
                            <a href="<?= base_url('assignments?project=' . $asgn['project_id']) ?>" class="group/link">
                                <p class="text-sm text-slate-700 font-medium group-hover/link:text-blue-600 transition-colors"><?= esc($asgn['nama_project']) ?></p>
                                <p class="text-xs text-slate-400"><?= esc($asgn['client']) ?></p>
                            </a>
                        </td>
                        <td class="py-3.5 px-6">
                            <div class="space-y-1">
                                <p class="text-xs text-slate-500">
                                    <span class="text-slate-400">Mulai:</span> <?= $asgn['tanggal_assign'] ? date('d M Y', strtotime($asgn['tanggal_assign'])) : '-' ?>
                                </p>
                                <p class="text-xs text-slate-500">
                                    <span class="text-slate-400">Deadline:</span>
                                    <?php if (!empty($asgn['tanggal_deadline'])): ?>
                                        <?= date('d M Y', strtotime($asgn['tanggal_deadline'])) ?>
                                    <?php else: ?>
                                        <span class="text-slate-300">-</span>
                                    <?php endif; ?>
                                </p>
                                <?php if ($deadlineLabel): ?>
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium border <?= $deadlineClass ?>">
                                        <?= $deadlineLabel ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="py-3.5 px-6">
                            <div class="space-y-2 min-w-[150px]">
                                <div>
                                    <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                        <span>Project ini</span>
                                        <span class="font-medium"><?= $asgn['workload'] ?>%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full">
                                        <div class="h-full rounded-full <?= $asgn['workload'] >= 40 ? 'bg-red-500' : ($asgn['workload'] >= 30 ? 'bg-amber-500' : 'bg-emerald-500') ?>" style="width: <?= min($asgn['workload'], 100) ?>%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                        <span>Total pekerja</span>
                                        <span class="font-medium"><?= $load['total_workload'] ?>%</span>
                                    </div>
                                    <div class="h-2 bg-slate-100 rounded-full">
                                        <div class="h-full rounded-full <?= $load['status']['bar'] ?>" style="width: <?= $load['total_workload'] ?>%"></div>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium border <?= $load['status']['class'] ?>">
                                    <?= esc($load['status']['label']) ?>
                                </span>
                            </div>
                        </td>
                        <!-- Progress Column (from employee reports) -->
                        <td class="py-3.5 px-6">
                            <?php if ($progress): ?>
                                <div class="space-y-2 min-w-[120px]">
                                    <div>
                                        <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                            <span>Laporan</span>
                                            <span class="font-semibold"><?= $progressPct ?>%</span>
                                        </div>
                                        <div class="h-2 bg-slate-100 rounded-full">
                                            <div class="h-full rounded-full <?= $isKendala ? 'bg-red-500' : ($progressStatus === 'selesai' ? 'bg-emerald-500' : 'bg-blue-500') ?>" style="width: <?= min($progressPct, 100) ?>%"></div>
                                        </div>
                                    </div>
                                    <?php
                                        $statusCfg = [
                                            'proses'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'kendala' => 'bg-red-50 text-red-700 border-red-200',
                                        ];
                                        $statusLabel = ['proses' => 'Proses', 'selesai' => 'Selesai', 'kendala' => 'Kendala'];
                                    ?>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium border <?= $statusCfg[$progressStatus] ?? 'bg-slate-50 text-slate-600 border-slate-200' ?>">
                                        <?= $statusLabel[$progressStatus] ?? ucfirst($progressStatus) ?>
                                    </span>
                                    <?php if ($isKendala && !empty($progress['komentar_kendala'])): ?>
                                    <p class="text-[10px] text-red-600 leading-tight truncate max-w-[140px]" title="<?= esc($progress['komentar_kendala']) ?>"><?= esc($progress['komentar_kendala']) ?></p>
                                    <?php endif; ?>
                                    <p class="text-[10px] text-slate-400"><?= date('d M Y', strtotime($progress['tanggal_progress'])) ?></p>
                                </div>
                            <?php else: ?>
                                <span class="text-xs text-slate-300 italic">Belum ada</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3.5 px-6">
                            <?php if ($asgn['status_assignment'] == 'aktif'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            <?php elseif ($asgn['status_assignment'] == 'selesai'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">Selesai</span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-red-50 text-red-700 border border-red-200"><?= ucfirst(esc($asgn['status_assignment'])) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3.5 px-6 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <a href="<?= base_url('assignments/edit/' . $asgn['id_assignment']) ?>" class="inline-flex items-center gap-1.5 text-xs font-medium <?= $asgn['status_assignment'] === 'selesai' ? 'text-amber-700 hover:text-amber-800 bg-amber-50 hover:bg-amber-100' : 'text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100' ?> px-3 py-1.5 rounded-lg transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <?= $asgn['status_assignment'] === 'selesai' ? 'Buka Kembali' : 'Edit' ?>
                                </a>
                                <form action="<?= base_url('assignments/delete/' . $asgn['id_assignment']) ?>" method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus penugasan ini? Beban kerja pekerja akan dihitung ulang.');">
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

<script>
// Toggle project summary panel
const toggleBtn = document.getElementById('toggle-project-summary');
const panel = document.getElementById('project-summary-panel');
const toggleIcon = document.getElementById('toggle-icon');

if (toggleBtn && panel) {
    toggleBtn.addEventListener('click', () => {
        panel.classList.toggle('hidden');
        toggleIcon.style.transform = panel.classList.contains('hidden') ? '' : 'rotate(180deg)';
    });
}
</script>

<?= $this->endSection() ?>
