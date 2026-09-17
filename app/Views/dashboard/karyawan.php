<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Welcome -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Selamat Datang, <?= esc($employee['nama'] ?? session()->get('username')) ?></h2>
    <p class="text-slate-500 mt-1">Berikut ringkasan pekerjaan dan tugas Anda saat ini.</p>
</div>

<!-- Stat Cards -->
<?php $loadStatus = $myLoad['status'] ?? ['label' => 'Aman', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'bar' => 'bg-emerald-500']; ?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Beban Kerja -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-blue-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between mb-3">
            <div>
                <p class="text-sm font-medium text-slate-500">Beban Kerja</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $myLoad['total_workload'] ?? 0 ?>%</h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path></svg>
            </div>
        </div>
        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium border <?= $loadStatus['class'] ?>">
            <?= esc($loadStatus['label']) ?>
        </span>
        <div class="mt-2 h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full <?= $loadStatus['bar'] ?> rounded-full" style="width: <?= min($myLoad['total_workload'] ?? 0, 100) ?>%"></div>
        </div>
    </div>

    <!-- Project Aktif -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-emerald-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between mb-3">
            <div>
                <p class="text-sm font-medium text-slate-500">Project Aktif</p>
                <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $myLoad['active_projects'] ?? 0 ?></h3>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:bg-emerald-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
        </div>
        <p class="text-xs text-slate-400">Proyek yang sedang ditangani</p>
    </div>

    <!-- Deadline Terdekat -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-amber-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between mb-3">
            <div>
                <p class="text-sm font-medium text-slate-500">Deadline Terdekat</p>
                <?php if ($nearestDeadline): ?>
                    <?php
                        $today = new \DateTime(date('Y-m-d'));
                        $dlDate = new \DateTime($nearestDeadline['tanggal_deadline']);
                        $daysLeft = (int) $today->diff($dlDate)->format('%r%a');
                    ?>
                    <h3 class="text-3xl font-bold <?= $daysLeft <= 7 ? 'text-red-600' : ($daysLeft <= 14 ? 'text-amber-600' : 'text-slate-800') ?> mt-1"><?= $daysLeft ?></h3>
                    <p class="text-xs text-slate-400 mt-0.5">hari lagi</p>
                <?php else: ?>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1">-</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Tidak ada deadline</p>
                <?php endif; ?>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 group-hover:bg-amber-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <?php if ($nearestDeadline): ?>
            <p class="text-xs text-slate-400 truncate"><?= esc($nearestDeadline['nama_project']) ?> • <?= date('d M Y', strtotime($nearestDeadline['tanggal_deadline'])) ?></p>
        <?php endif; ?>
    </div>

    <!-- Progress Terakhir -->
    <div class="bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:shadow-indigo-500/5 transition-all duration-300 group">
        <div class="flex items-start justify-between mb-3">
            <div>
                <p class="text-sm font-medium text-slate-500">Progress Terakhir</p>
                <?php if ($lastProgress): ?>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $lastProgress['persentase'] ?>%</h3>
                <?php else: ?>
                    <h3 class="text-3xl font-bold text-slate-800 mt-1">-</h3>
                <?php endif; ?>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
        </div>
        <?php if ($lastProgress): ?>
            <p class="text-xs text-slate-400">Update: <?= date('d M Y', strtotime($lastProgress['tanggal_progress'])) ?></p>
        <?php else: ?>
            <p class="text-xs text-slate-400">Belum ada laporan</p>
        <?php endif; ?>
    </div>
</div>

<!-- Kendala Alert -->
<?php if (!empty($activeKendala)): ?>
<div class="mb-6 bg-red-50 rounded-2xl border border-red-200 p-5">
    <div class="flex items-center gap-2 mb-3">
        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
        <h3 class="font-semibold text-red-800">Kendala Aktif (<?= count($activeKendala) ?>)</h3>
    </div>
    <div class="space-y-2">
        <?php foreach ($activeKendala as $kendala): ?>
        <div class="bg-white rounded-xl px-4 py-3 border border-red-100">
            <p class="text-sm text-red-700"><?= esc($kendala['komentar_kendala'] ?? 'Kendala tanpa keterangan') ?></p>
            <p class="text-xs text-red-400 mt-1">Dilaporkan: <?= date('d M Y', strtotime($kendala['tanggal_progress'])) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Active Assignments -->
<div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h3 class="font-semibold text-slate-800">Tugas Aktif</h3>
            <p class="text-xs text-slate-400 mt-0.5">Proyek yang sedang Anda tangani</p>
        </div>
        <a href="<?= base_url('progress') ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Kelola Progress</a>
    </div>

    <?php if (empty($myAssignments)): ?>
        <div class="p-10 text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-3">
                <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <p class="text-slate-500 font-medium">Belum ada tugas aktif</p>
            <p class="text-sm text-slate-400 mt-1">Anda belum ditugaskan ke proyek manapun.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-6">
            <?php foreach ($myAssignments as $asgn): ?>
            <div class="bg-slate-50 rounded-xl p-5 border border-slate-100 hover:border-blue-200 hover:shadow-md transition-all duration-300">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h4 class="font-semibold text-slate-700"><?= esc($asgn['nama_project']) ?></h4>
                        <p class="text-xs text-slate-400 mt-0.5"><?= esc($asgn['client'] ?? '-') ?></p>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                </div>
                <div class="mb-3">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                        <span>Progres Proyek</span>
                        <span class="font-medium"><?= $asgn['project_progress'] ?? 0 ?>%</span>
                    </div>
                    <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full transition-all duration-500" style="width: <?= min($asgn['project_progress'] ?? 0, 100) ?>%"></div>
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-400">
                    <span>Beban Project: <strong class="text-slate-600"><?= $asgn['workload'] ?>%</strong></span>
                    <span>Deadline: <?= !empty($asgn['tanggal_deadline']) ? date('d M Y', strtotime($asgn['tanggal_deadline'])) : '-' ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
    <a href="<?= base_url('profile') ?>" class="group bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:border-blue-200 transition-all duration-300 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Profil Saya</p>
            <p class="text-xs text-slate-400">Lihat dan perbarui data profil</p>
        </div>
    </a>
    <a href="<?= base_url('progress') ?>" class="group bg-white rounded-2xl border border-slate-100 p-5 hover:shadow-lg hover:border-emerald-200 transition-all duration-300 flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-100 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Kelola Progress</p>
            <p class="text-xs text-slate-400">Update progress pekerjaan Anda</p>
        </div>
    </a>
</div>

<?= $this->endSection() ?>
