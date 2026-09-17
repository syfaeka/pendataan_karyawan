<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-slate-800">Progress Pekerjaan</h2>
    <p class="text-slate-500 text-sm mt-1">Kelola dan laporkan progress pekerjaan Anda pada setiap proyek.</p>
</div>

<!-- Assignment Cards -->
<?php if (empty($myAssignments)): ?>
    <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-3">
            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <p class="text-slate-500 font-medium">Belum ada tugas aktif</p>
        <p class="text-sm text-slate-400 mt-1">Anda belum ditugaskan ke proyek manapun saat ini.</p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <?php foreach ($myAssignments as $asgn): ?>
        <?php
            $assignId = $asgn['id_assignment'];
            $progress = $latestProgress[$assignId] ?? null;
            $progressPct = $progress ? (int) $progress['persentase'] : 0;
            $statusProgress = $progress ? $progress['status_progress'] : 'belum_mulai';

            // Status styling
            $statusConfig = [
                'belum_mulai' => ['label' => 'Belum Mulai', 'class' => 'bg-slate-50 text-slate-600 border-slate-200', 'dot' => 'bg-slate-400'],
                'proses'      => ['label' => 'Dalam Proses', 'class' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-500'],
                'selesai'     => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
                'kendala'     => ['label' => 'Kendala', 'class' => 'bg-red-50 text-red-700 border-red-200', 'dot' => 'bg-red-500'],
            ];
            $statusStyle = $statusConfig[$statusProgress] ?? $statusConfig['belum_mulai'];

            // Deadline calculation
            $deadlineWarning = '';
            $deadlineClass = '';
            if (!empty($asgn['tanggal_deadline'])) {
                $today = new \DateTime(date('Y-m-d'));
                $deadline = new \DateTime($asgn['tanggal_deadline']);
                $diff = (int) $today->diff($deadline)->format('%r%a');
                if ($diff <= 0) {
                    $deadlineWarning = 'Lewat deadline!';
                    $deadlineClass = 'text-red-600 font-semibold';
                } elseif ($diff <= 7) {
                    $deadlineWarning = $diff . ' hari lagi';
                    $deadlineClass = 'text-red-500 font-medium';
                } elseif ($diff <= 14) {
                    $deadlineWarning = $diff . ' hari lagi';
                    $deadlineClass = 'text-amber-600 font-medium';
                }
            }

            // Progress bar color
            $progressBarColor = 'bg-blue-500';
            if ($statusProgress === 'selesai') $progressBarColor = 'bg-emerald-500';
            elseif ($statusProgress === 'kendala') $progressBarColor = 'bg-red-500';
        ?>
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden hover:shadow-lg hover:shadow-slate-200/50 transition-all duration-300 group <?= $statusProgress === 'kendala' ? 'border-red-200 ring-1 ring-red-100' : '' ?>">
            <div class="p-5">
                <!-- Project Header -->
                <div class="flex items-start justify-between mb-4">
                    <div class="min-w-0 flex-1">
                        <h3 class="font-semibold text-slate-800 truncate"><?= esc($asgn['nama_project']) ?></h3>
                        <p class="text-xs text-slate-400 mt-0.5"><?= esc($asgn['client'] ?? '-') ?></p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border <?= $statusStyle['class'] ?> shrink-0 ml-2">
                        <span class="w-1.5 h-1.5 rounded-full <?= $statusStyle['dot'] ?>"></span>
                        <?= $statusStyle['label'] ?>
                    </span>
                </div>

                <!-- Progress Bar -->
                <div class="mb-4">
                    <div class="flex items-center justify-between text-xs text-slate-500 mb-1.5">
                        <span>Progress</span>
                        <span class="font-semibold text-slate-700"><?= $progressPct ?>%</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full <?= $progressBarColor ?> rounded-full transition-all duration-500" style="width: <?= min($progressPct, 100) ?>%"></div>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="bg-slate-50 rounded-lg px-3 py-2">
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Beban</p>
                        <p class="text-sm font-semibold text-slate-700"><?= $asgn['workload'] ?>%</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg px-3 py-2">
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Deadline</p>
                        <p class="text-sm font-medium <?= $deadlineClass ?: 'text-slate-700' ?>">
                            <?= !empty($asgn['tanggal_deadline']) ? date('d M Y', strtotime($asgn['tanggal_deadline'])) : '-' ?>
                        </p>
                        <?php if ($deadlineWarning): ?>
                            <p class="text-[10px] <?= $deadlineClass ?>"><?= $deadlineWarning ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Kendala Alert -->
                <?php if ($statusProgress === 'kendala' && !empty($progress['komentar_kendala'])): ?>
                <div class="bg-red-50 rounded-xl px-3 py-2.5 mb-4 border border-red-100">
                    <div class="flex items-center gap-1.5 text-xs text-red-600 font-medium mb-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                        Kendala Terakhir
                    </div>
                    <p class="text-xs text-red-700"><?= esc($progress['komentar_kendala']) ?></p>
                </div>
                <?php endif; ?>

                <!-- Last Update -->
                <?php if ($progress): ?>
                <div class="text-xs text-slate-400 mb-4">
                    Update terakhir: <?= date('d M Y', strtotime($progress['tanggal_progress'])) ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Actions -->
            <div class="px-5 py-3 bg-slate-50/70 border-t border-slate-100 flex items-center gap-2">
                <a href="<?= base_url('progress/history/' . $assignId) ?>" class="flex-1 inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2 px-4 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    Update Progress
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
