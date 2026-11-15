<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <a href="<?= base_url('progress') ?>" class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-700 font-medium mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar
        </a>
        <h2 class="text-2xl font-bold text-slate-800"><?= esc($project['nama_project'] ?? '-') ?></h2>
        <p class="text-slate-500 text-sm mt-1">Client: <?= esc($project['client'] ?? '-') ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Update Progress Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden sticky top-6">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-semibold text-slate-800">Laporkan Progress</h3>
                <p class="text-xs text-slate-400 mt-0.5">Isi form di bawah untuk update progress terbaru.</p>
            </div>
            <?php if ($isLocked): ?>
            <div class="m-6 mb-0 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                Tugas ini sudah selesai dan dikunci. Hubungi admin bila tugas perlu dibuka kembali.
            </div>
            <?php else: ?>
            <form action="<?= base_url('progress/store') ?>" method="post" class="p-6 space-y-4" id="progressForm">
                <?= csrf_field() ?>
                <input type="hidden" name="assignment_id" value="<?= $assignment['id_assignment'] ?>">

                <!-- Persentase -->
                <div id="persentaseSection">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Persentase Progress <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="persentase" min="0" max="100" required
                               value="<?= old('persentase', '') ?>"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm pr-10"
                               id="persentaseInput">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">%</span>
                    </div>
                    <!-- Mini progress preview -->
                    <div class="mt-2 h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full transition-all duration-300" id="previewBar" style="width: 0%"></div>
                    </div>
                </div>
                <div id="selesaiInfo" class="hidden rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-700">
                    Status selesai otomatis dicatat sebagai progres 100% dan tugas akan dikunci.
                </div>

                <!-- Status Progress -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-3 gap-2" id="statusGroup">
                        <label class="cursor-pointer">
                            <input type="radio" name="status_progress" value="proses" class="sr-only peer" <?= old('status_progress') === 'proses' ? 'checked' : '' ?>>
                            <div class="text-center px-2 py-2.5 rounded-xl border-2 border-slate-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all text-xs font-medium text-slate-600 peer-checked:text-blue-700 hover:border-slate-300">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                Proses
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status_progress" value="selesai" class="sr-only peer" <?= old('status_progress') === 'selesai' ? 'checked' : '' ?>>
                            <div class="text-center px-2 py-2.5 rounded-xl border-2 border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all text-xs font-medium text-slate-600 peer-checked:text-emerald-700 hover:border-slate-300">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Selesai
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="status_progress" value="kendala" class="sr-only peer" <?= old('status_progress') === 'kendala' ? 'checked' : '' ?>>
                            <div class="text-center px-2 py-2.5 rounded-xl border-2 border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50 transition-all text-xs font-medium text-slate-600 peer-checked:text-red-700 hover:border-slate-300">
                                <svg class="w-5 h-5 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                                Kendala
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Keterangan Pekerjaan <span class="text-red-500">*</span></label>
                    <textarea name="keterangan" rows="3" required placeholder="Jelaskan pekerjaan yang sudah Anda lakukan..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none transition-all text-sm resize-none"><?= old('keterangan', '') ?></textarea>
                </div>

                <!-- Komentar Kendala (conditional) -->
                <div id="kendalaSection" class="hidden">
                    <label class="block text-sm font-medium text-red-600 mb-1.5">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
                            Detail Kendala <span class="text-red-500">*</span>
                        </span>
                    </label>
                    <textarea name="komentar_kendala" rows="3" placeholder="Jelaskan kendala yang Anda alami secara detail..."
                              class="w-full px-4 py-2.5 rounded-xl border border-red-200 bg-red-50/30 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 outline-none transition-all text-sm resize-none"><?= old('komentar_kendala', '') ?></textarea>
                    <p class="text-[11px] text-red-400 mt-1">Admin akan mendapat notifikasi tentang kendala ini.</p>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-medium py-2.5 px-6 rounded-xl transition-all duration-200 shadow-sm shadow-blue-600/20 hover:shadow-blue-600/30 hover:-translate-y-0.5 active:translate-y-0 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Kirim Laporan Progress
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Progress Timeline -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="font-semibold text-slate-800">Riwayat Progress</h3>
                <p class="text-xs text-slate-400 mt-0.5">Timeline laporan progress pada tugas ini.</p>
            </div>

            <?php if (empty($history)): ?>
                <div class="p-10 text-center">
                    <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-slate-500 font-medium">Belum ada riwayat</p>
                    <p class="text-sm text-slate-400 mt-1">Kirim laporan pertama Anda melalui form di samping.</p>
                </div>
            <?php else: ?>
                <div class="p-6">
                    <div class="relative">
                        <!-- Timeline line -->
                        <div class="absolute left-[15px] top-0 bottom-0 w-0.5 bg-slate-200"></div>

                        <div class="space-y-6">
                            <?php foreach ($history as $i => $item): ?>
                            <?php
                                $isFirst = ($i === 0);
                                $statusConfig = [
                                    'belum_mulai' => ['label' => 'Belum Mulai', 'bg' => 'bg-slate-400', 'card' => 'border-slate-200', 'badge' => 'bg-slate-50 text-slate-600 border-slate-200'],
                                    'proses'      => ['label' => 'Dalam Proses', 'bg' => 'bg-blue-500', 'card' => 'border-blue-200', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                    'selesai'     => ['label' => 'Selesai', 'bg' => 'bg-emerald-500', 'card' => 'border-emerald-200', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                    'kendala'     => ['label' => 'Kendala', 'bg' => 'bg-red-500', 'card' => 'border-red-200', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
                                ];
                                $cfg = $statusConfig[$item['status_progress']] ?? $statusConfig['belum_mulai'];
                            ?>
                            <div class="relative pl-10 <?= $isFirst ? 'fade-in' : '' ?>">
                                <!-- Timeline dot -->
                                <div class="absolute left-0 top-1 w-[31px] h-[31px] rounded-full <?= $cfg['bg'] ?> flex items-center justify-center ring-4 ring-white z-10">
                                    <?php if ($item['status_progress'] === 'selesai'): ?>
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <?php elseif ($item['status_progress'] === 'kendala'): ?>
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"></path></svg>
                                    <?php elseif ($item['status_progress'] === 'proses'): ?>
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    <?php else: ?>
                                        <div class="w-2 h-2 rounded-full bg-white"></div>
                                    <?php endif; ?>
                                </div>

                                <!-- Card -->
                                <div class="bg-white rounded-xl border <?= $cfg['card'] ?> p-4 <?= $isFirst ? 'shadow-md' : 'shadow-sm' ?>">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium border <?= $cfg['badge'] ?>"><?= $cfg['label'] ?></span>
                                            <span class="text-sm font-bold text-slate-700"><?= $item['persentase'] ?>%</span>
                                        </div>
                                        <span class="text-xs text-slate-400"><?= date('d M Y', strtotime($item['tanggal_progress'])) ?></span>
                                    </div>

                                    <!-- Progress bar -->
                                    <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden mb-3">
                                        <div class="h-full <?= $cfg['bg'] ?> rounded-full transition-all" style="width: <?= min($item['persentase'], 100) ?>%"></div>
                                    </div>

                                    <p class="text-sm text-slate-600"><?= esc($item['keterangan']) ?></p>

                                    <?php if ($item['status_progress'] === 'kendala' && !empty($item['komentar_kendala'])): ?>
                                    <div class="mt-3 bg-red-50 rounded-lg px-3 py-2 border border-red-100">
                                        <p class="text-xs font-medium text-red-600 mb-0.5">Detail Kendala:</p>
                                        <p class="text-xs text-red-700"><?= esc($item['komentar_kendala']) ?></p>
                                        <?php if (($item['status_kendala'] ?? null) === 'selesai'): ?>
                                        <div class="mt-2 pt-2 border-t border-red-100 text-xs text-emerald-700">
                                            <span class="font-medium">Sudah ditangani:</span> <?= esc($item['catatan_penanganan'] ?? '-') ?>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // Progress bar preview
    const persentaseInput = document.getElementById('persentaseInput');
    const previewBar = document.getElementById('previewBar');
    if (persentaseInput && previewBar) {
        persentaseInput.addEventListener('input', function() {
            const val = Math.min(Math.max(parseInt(this.value) || 0, 0), 100);
            previewBar.style.width = val + '%';
        });
    }

    // Show/hide kendala section based on status selection
    const statusRadios = document.querySelectorAll('input[name="status_progress"]');
    const kendalaSection = document.getElementById('kendalaSection');
    const persentaseSection = document.getElementById('persentaseSection');
    const selesaiInfo = document.getElementById('selesaiInfo');
    const updateStatusFields = (status) => {
        if (status === 'kendala') {
            kendalaSection.classList.remove('hidden');
        } else {
            kendalaSection.classList.add('hidden');
        }

        const selesai = status === 'selesai';
        persentaseSection.classList.toggle('hidden', selesai);
        selesaiInfo.classList.toggle('hidden', !selesai);
        persentaseInput.required = !selesai;
        if (selesai) persentaseInput.value = '';
    };
    statusRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            updateStatusFields(this.value);
        });
    });

    // Initialize on page load (for old() values)
    const checkedRadio = document.querySelector('input[name="status_progress"]:checked');
    if (checkedRadio) updateStatusFields(checkedRadio.value);
</script>

<?= $this->endSection() ?>
