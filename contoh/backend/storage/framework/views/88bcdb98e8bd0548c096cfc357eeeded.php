

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('subtitle', 'Ringkasan aktivitas klinik'); ?>

<?php $__env->startSection('content'); ?>

    
    <?php
        $totalAppointments = \App\Models\Appointment::count();
        $pendingCount      = \App\Models\Appointment::where('status', 'pending')->count();
        $todayCount        = \App\Models\Appointment::whereHas('slot', fn($q) => $q->whereDate('date', today()))->count();
        $doctorCount       = \App\Models\Doctor::count();
        $chatCount         = \App\Models\ChatSession::count();
    ?>

    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-label">Total Appointment</div>
            <div class="stat-value"><?php echo e($totalAppointments); ?></div>
            <div class="stat-sub">Semua waktu</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Menunggu Konfirmasi</div>
            <div class="stat-value" style="color:#d97706;"><?php echo e($pendingCount); ?></div>
            <div class="stat-sub">Status pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Appointment Hari Ini</div>
            <div class="stat-value" style="color:#3b82f6;"><?php echo e($todayCount); ?></div>
            <div class="stat-sub"><?php echo e(today()->format('d M Y')); ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Dokter Terdaftar</div>
            <div class="stat-value" style="color:#10b981;"><?php echo e($doctorCount); ?></div>
            <div class="stat-sub">Aktif</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sesi Chat</div>
            <div class="stat-value" style="color:#8b5cf6;"><?php echo e($chatCount); ?></div>
            <div class="stat-sub">Dari pasien</div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        
        <div class="card">
            <div class="card-title">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M18 20V10M12 20V4M6 20v-6"/>
                </svg>
                Statistik Booking
            </div>
            <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('appointment-statistics');

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3870490381-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
        </div>

        
        <div class="card">
            <div class="card-title">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
                Appointment Terbaru
            </div>
            <?php
                $recent = \App\Models\Appointment::with(['patient','slot.doctor'])
                    ->orderByDesc('created_at')->limit(5)->get();
            ?>
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Pasien</th><th>Dokter</th><th>Tanggal</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr>
                            <td><?php echo e($a->patient->name ?? '-'); ?></td>
                            <td><?php echo e($a->slot->doctor->name ?? '-'); ?></td>
                            <td><?php echo e($a->slot->date?->format('d/m/Y') ?? '-'); ?></td>
                            <td><span class="badge badge-<?php echo e($a->status); ?>"><?php echo e(ucfirst($a->status)); ?></span></td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr><td colspan="4" style="text-align:center;color:#94a3b8;padding:20px;">Belum ada data</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
            <div style="margin-top:12px;">
                <a href="<?php echo e(route('admin.appointments')); ?>" class="btn btn-secondary btn-sm">Lihat semua →</a>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\BSI\Downloads\269022\269088\backend\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>